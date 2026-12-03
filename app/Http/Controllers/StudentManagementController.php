<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Programme;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class StudentManagementController extends Controller {
    public function index(Request $request) {
        $filters=$request->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:active,inactive','programme_id'=>'nullable|integer|exists:programmes,id']);
        $query=User::where('role','student')->with('programme');
        if (!empty($filters['q'])) {
            $q=$filters['q'];
            $query->where(fn($s)=>$s->where('name','like','%'.$q.'%')->orWhere('email','like','%'.$q.'%'));
        }
        if (!empty($filters['status'])) $query->where('is_active',$filters['status']==='active');
        if (!empty($filters['programme_id'])) $query->where('programme_id',$filters['programme_id']);
        return view('admin.students',['students'=>$query->latest()->paginate(20)->withQueryString(),'programmes'=>Programme::orderBy('duration_years')->get()]);
    }
    public function store(Request $request) {
        $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:12|max:72|confirmed','programme_id'=>'required|exists:programmes,id']);
        User::create($data+['role'=>'student','is_active'=>true]);
        return redirect()->route('admin.students')->with('success','Student account created. Share the login details privately.');
    }
    public function edit(User $student) {
        abort_unless($student->role==='student',404);
        return view('admin.student-edit',['student'=>$student,'programmes'=>Programme::orderBy('duration_years')->get()]);
    }
    public function update(Request $request, User $student) {
        abort_unless($student->role==='student',404);
        $data=$request->validate(['name'=>'required|string|max:120','email'=>['required','email','max:255',Rule::unique('users','email')->ignore($student->id)],'programme_id'=>'required|exists:programmes,id','is_active'=>'required|boolean','password'=>'nullable|string|min:12|max:72|confirmed']);
        if (empty($data['password'])) unset($data['password']);
        else $data['remember_token']=null;
        $student->fill($data);
        if (array_key_exists('password',$data)) $student->setRememberToken(null);
        $student->save();
        return redirect()->route('admin.students')->with('success','Student account updated.');
    }
}
