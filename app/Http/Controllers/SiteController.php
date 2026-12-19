<?php
namespace App\Http\Controllers;

use App\Models\AdmissionEnquiry;
use App\Models\ContactEnquiry;
use App\Models\Course;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home() { return view('site.home', ['programmes' => \App\Models\Programme::orderBy('duration_years')->get(), 'courses' => Course::where('is_active',true)->orderBy('sort_order')->take(6)->get(), 'projects' => \App\Models\Project::published()->where('featured',true)->with('cover')->orderByDesc('published_at')->take(3)->get()]); }
    private function albums() {
        if (!is_dir(public_path('images/Gallery'))) return collect();
        return collect(\Illuminate\Support\Facades\File::directories(public_path('images/Gallery')))->mapWithKeys(function($directory) {
            $name=basename($directory);
            return [\Illuminate\Support\Str::slug($name)=>['title'=>$name,'images'=>collect(\Illuminate\Support\Facades\File::files($directory))->filter(fn($file)=>in_array(strtolower($file->getExtension()),['jpg','jpeg','png','webp']))->map(fn($file)=>'images/Gallery/'.rawurlencode($name).'/'.rawurlencode($file->getFilename()))->values()]];
        });
    }
    public function gallery() { return view('site.gallery',['albums'=>$this->albums()]); }
    public function album(string $album) {
        $record=$this->albums()->get($album);
        abort_unless($record,404);
        return view('site.album',['album'=>$record]);
    }
    public function programme(\App\Models\Programme $programme) {
        $courses=$programme->courses()->where('courses.is_active',true)->orderBy('sort_order')->get();
        return view('site.programme',compact('programme','courses'));
    }
    public function about() { return view('site.about'); }
    public function education() { return view('site.education', ['courses' => Course::where('is_active',true)->orderBy('sort_order')->get()]); }
    public function admissions() { return view('site.admissions',['programmes'=>\App\Models\Programme::orderBy('duration_years')->get()]); }
    public function contact() { return view('site.contact'); }
    public function submitContact(Request $request) {
        $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:255','phone'=>'nullable|string|max:30','message'=>'required|string|max:3000']);
        ContactEnquiry::create($data);
        return back()->with('success','Thank you. Your message has been received.');
    }
    public function submitAdmission(Request $request) {
        $data=$request->validate(['requested_programme_id'=>'required|exists:programmes,id','student_name'=>'required|string|max:120','guardian_name'=>'required|string|max:120','age'=>'required|integer|min:1|max:30','phone'=>'required|string|max:30','email'=>'nullable|email|max:255','location'=>'required|string|max:255','message'=>'nullable|string|max:2000']);
        AdmissionEnquiry::create($data);
        return redirect()->route('admissions.confirmation')->with('admission_submitted',true);
    }
}
