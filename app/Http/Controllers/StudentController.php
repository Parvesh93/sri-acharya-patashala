<?php
namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\CourseMaterial;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller {
    public function index() { return view('student.index',['courses'=>Course::where('is_active',true)->with('materials')->orderBy('sort_order')->get()]); }
    public function download(CourseMaterial $material) {
        abort_unless($material->course->is_active,404);
        abort_unless(Storage::disk('local')->exists($material->file_path),404);
        return Storage::disk('local')->download($material->file_path,$material->original_filename);
    }
}
