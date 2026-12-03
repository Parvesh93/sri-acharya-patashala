<?php
namespace App\Http\Controllers;
use App\Models\AdmissionEnquiry;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AdmissionController extends Controller {
    public function index(Request $request) {
        $data=$request->validate(['status'=>'nullable|in:pending,approved,rejected','q'=>'nullable|string|max:100']);
        $query=AdmissionEnquiry::with(['requestedProgramme','student']);
        if (!empty($data['status'])) $query->where('status',$data['status']);
        if (!empty($data['q'])) {
            $q=$data['q'];
            $query->where(fn($s)=>$s->where('student_name','like','%'.$q.'%')->orWhere('phone','like','%'.$q.'%')->orWhere('email','like','%'.$q.'%'));
        }
        $counts=AdmissionEnquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        return view('admin.admissions',['items'=>$query->latest()->paginate(20)->withQueryString(),'counts'=>$counts]);
    }
    public function show(AdmissionEnquiry $admission) {
        $admission->load(['requestedProgramme','student.programme','reviewer']);
        return view('admin.admission-review',['admission'=>$admission,'programmes'=>Programme::orderBy('duration_years')->get()]);
    }
    public function approve(Request $request, AdmissionEnquiry $admission) {
        $data=$request->validate([
            'email'=>'required|email|max:255|unique:users,email',
            'programme_id'=>'required|exists:programmes,id',
            'password'=>'required|string|min:12|max:72|confirmed',
            'review_notes'=>'nullable|string|max:2000',
        ]);
        DB::transaction(function() use ($admission,$request,$data){
            $record=AdmissionEnquiry::lockForUpdate()->findOrFail($admission->id);
            if ($record->status!=='pending') throw ValidationException::withMessages(['status'=>'This application has already been reviewed.']);
            if (User::where('email',$data['email'])->exists()) throw ValidationException::withMessages(['email'=>'This email is already used. Choose a separate login email for this student.']);
            $student=User::create(['name'=>$record->student_name,'email'=>$data['email'],'password'=>$data['password'],'role'=>'student','programme_id'=>$data['programme_id'],'is_active'=>true]);
            $record->forceFill(['status'=>'approved','student_id'=>$student->id,'reviewed_by'=>$request->user()->id,'reviewed_at'=>now(),'review_notes'=>$data['review_notes']??null])->save();
        });
        return redirect()->route('admin.admissions.show',$admission)->with('success','Admission approved and student account created. Share the login details privately with the guardian or student.');
    }
    public function reject(Request $request, AdmissionEnquiry $admission) {
        $data=$request->validate(['review_notes'=>'required|string|max:2000']);
        DB::transaction(function() use ($admission,$request,$data){
            $record=AdmissionEnquiry::lockForUpdate()->findOrFail($admission->id);
            if ($record->status!=='pending') throw ValidationException::withMessages(['status'=>'This application has already been reviewed.']);
            $record->forceFill(['status'=>'rejected','reviewed_by'=>$request->user()->id,'reviewed_at'=>now(),'review_notes'=>$data['review_notes']])->save();
        });
        return redirect()->route('admin.admissions.show',$admission)->with('success','Application rejected. No student account was created.');
    }
}
