<?php
namespace App\Http\Controllers;

use App\Models\{Course,CourseMaterial,ContactEnquiry,AdmissionEnquiry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index() { return view('admin.index', ['stats'=>[
        'students'=>\App\Models\User::where('role','student')->count(),'active students'=>\App\Models\User::where('role','student')->where('is_active',true)->count(),'courses'=>Course::count(),'materials'=>CourseMaterial::count(),
        'messages'=>ContactEnquiry::count(),'pending admissions'=>AdmissionEnquiry::where('status','pending')->count(),'approved admissions'=>AdmissionEnquiry::where('status','approved')->count()]]); }
    public function courses() { return view('admin.courses', ['courses'=>Course::orderBy('sort_order')->get()]); }
    public function storeCourse(Request $request) {
        $data=$request->validate(['title'=>'required|string|max:150','summary'=>'nullable|string|max:1000','sort_order'=>'nullable|integer|min:0|max:9999']);
        $data['slug']=\Illuminate\Support\Str::slug($data['title']).'-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5));
        $data['is_active']=true;
        $data['sort_order']=$data['sort_order']??0;
        Course::create($data);
        return redirect()->route('admin.courses')->with('success','Course added.');
    }
    public function deleteCourse(Course $course) {
        foreach ($course->materials as $material) Storage::disk('local')->delete($material->file_path);
        $course->delete(); return back()->with('success','Course deleted.');
    }
    public function materials() { return view('admin.materials', ['courses'=>Course::orderBy('title')->get(),'materials'=>CourseMaterial::with('course')->latest()->get()]); }
    public function storeMaterial(Request $request) {
        $data=$request->validate(['course_id'=>'required|exists:courses,id','title'=>'required|string|max:180','description'=>'nullable|string|max:2000','file'=>'required|file|mimes:pdf,doc,docx,ppt,pptx,txt,zip|max:20480']);
        $file=$request->file('file'); $path=$file->store('course-materials','local');
        CourseMaterial::create(['course_id'=>$data['course_id'],'title'=>$data['title'],'description'=>$data['description']??null,'file_path'=>$path,'original_filename'=>$file->getClientOriginalName()]);
        return redirect()->route('admin.materials')->with('success','Material uploaded.');
    }
    public function deleteMaterial(CourseMaterial $material) { Storage::disk('local')->delete($material->file_path); $material->delete(); return back()->with('success','Material removed.'); }
    public function enquiries() { return view('admin.enquiries',['items'=>ContactEnquiry::latest()->paginate(20),'kind'=>'Contact enquiries']); }
    public function admissionEnquiries() { return view('admin.enquiries',['items'=>AdmissionEnquiry::latest()->paginate(20),'kind'=>'Admission enquiries']); }
}
