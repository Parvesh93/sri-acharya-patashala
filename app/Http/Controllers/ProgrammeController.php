<?php
namespace App\Http\Controllers;
use App\Models\Programme;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ProgrammeController extends Controller {
    public function index() {
        return view('admin.programmes',['programmes'=>Programme::with('courses')->orderBy('duration_years')->get(),'courses'=>Course::orderBy('sort_order')->get()]);
    }
    public function update(Request $request, Programme $programme) {
        $data=$request->validate(['title'=>'required|string|max:150','course_ids'=>'nullable|array','course_ids.*'=>'integer|distinct|exists:courses,id']);
        DB::transaction(function() use ($programme,$data) {
            $programme->update(['title'=>$data['title']]);
            $programme->courses()->sync($data['course_ids']??[]);
        });
        return back()->with('success','Programme updated.');
    }
}
