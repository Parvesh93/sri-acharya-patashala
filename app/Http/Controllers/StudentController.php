<?php
namespace App\Http\Controllers;
use App\Models\{CourseMaterial,StudentFee,AdmissionEnquiry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Storage,Hash};
use Illuminate\Validation\ValidationException;
class StudentController extends Controller {
    private function subjects(Request $request) {
        $programme=$request->user()->programme;
        return $programme ? $programme->courses()->where('courses.is_active',true) : null;
    }
    public function index(Request $request) {
        $programme=$request->user()->programme;
        $subjects=$this->subjects($request);
        $courses=$subjects ? $subjects->withCount('materials')->orderBy('sort_order')->get() : collect();
        $recent=CourseMaterial::whereIn('course_id',$courses->pluck('id'))->with('course')->latest()->limit(5)->get();
        $fees=StudentFee::where('student_id',$request->user()->id);
        $outstanding=(clone $fees)->where('status','due')->sum('amount_paise');
        $paid=(clone $fees)->where('status','paid')->where('is_test',false)->sum('amount_paise');
        return view('student.index',compact('programme','courses','recent','outstanding','paid'));
    }
    public function library(Request $request) {
        $filters=$request->validate(['q'=>'nullable|string|max:100','subject'=>'nullable|integer']);
        $subjects=$this->subjects($request);
        $courses=$subjects ? $subjects->orderBy('sort_order')->get() : collect();
        $query=CourseMaterial::whereIn('course_id',$courses->pluck('id'))->with('course');
        if (!empty($filters['subject'])) $query->where('course_id',$filters['subject']);
        if (!empty($filters['q'])) {
            $q=$filters['q'];
            $query->where(fn($s)=>$s->where('title','like','%'.$q.'%')->orWhere('description','like','%'.$q.'%'));
        }
        $materials=$query->latest()->paginate(12)->withQueryString();
        return view('student.library',compact('courses','materials'));
    }
    public function profile(Request $request) {
        $student=$request->user()->load('programme');
        $admission=AdmissionEnquiry::where('student_id',$student->id)->first();
        return response()->view('student.profile',compact('student','admission'))->header('Cache-Control','private, no-store');
    }
    public function updateProfile(Request $request) {
        $data=$request->validate(['preferred_name'=>'nullable|string|max:80']);
        $request->user()->forceFill(['preferred_name'=>$data['preferred_name']??null])->save();
        return back()->with('success','Profile preferences saved.');
    }
    public function password(Request $request) {
        $data=$request->validate(['current_password'=>'required|string','password'=>'required|string|min:12|max:72|confirmed|different:current_password']);
        $student=$request->user();
        if (!Hash::check($data['current_password'],$student->password)) throw ValidationException::withMessages(['current_password'=>'Current password is incorrect.']);
        $student->password=$data['password'];
        $student->setRememberToken(null);
        $student->save();
        $request->session()->regenerate();
        return back()->with('success','Password changed successfully.');
    }
    public function material(Request $request, CourseMaterial $material) {
        $subjects=$this->subjects($request);
        abort_unless($subjects && $subjects->where('courses.id',$material->course_id)->exists(),404);
        $material->load('course');
        return response()->view('student.material',compact('material'))->header('Cache-Control','private, no-store');
    }
    public function download(Request $request, CourseMaterial $material) {
        $subjects=$this->subjects($request);
        abort_unless($subjects && $subjects->where('courses.id',$material->course_id)->exists(),404);
        abort_unless(Storage::disk('local')->exists($material->file_path),404);
        return Storage::disk('local')->download($material->file_path,$material->original_filename,['Cache-Control'=>'private, no-store']);
    }
}
