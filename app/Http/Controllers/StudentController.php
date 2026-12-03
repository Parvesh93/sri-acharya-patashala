<?php
namespace App\Http\Controllers;
use App\Models\CourseMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class StudentController extends Controller {
    public function index(Request $request) {
        $programme=$request->user()->programme;
        $courses=$programme ? $programme->courses()->where('is_active',true)->with('materials')->orderBy('sort_order')->get() : collect();
        return view('student.index',compact('programme','courses'));
    }
    public function download(Request $request, CourseMaterial $material) {
        $programme=$request->user()->programme;
        abort_unless($programme && $programme->courses()->where('courses.id',$material->course_id)->where('is_active',true)->exists(),404);
        abort_unless(Storage::disk('local')->exists($material->file_path),404);
        return Storage::disk('local')->download($material->file_path,$material->original_filename);
    }
}
