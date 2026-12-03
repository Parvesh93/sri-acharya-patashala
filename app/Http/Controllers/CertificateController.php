<?php
namespace App\Http\Controllers;
use App\Models\{Certificate,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class CertificateController extends Controller {
 public function admin(Request $r){
  $data=$r->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:issued,revoked']);
  $query=Certificate::query();
  if(!empty($data['q'])){$q=$data['q'];$query->where(fn($s)=>$s->where('student_name','like','%'.$q.'%')->orWhere('programme_title','like','%'.$q.'%'));}
  if(($data['status']??null)==='issued')$query->whereNull('revoked_at');
  if(($data['status']??null)==='revoked')$query->whereNotNull('revoked_at');
  return view('admin.certificates',['certificates'=>$query->latest()->paginate(20)->withQueryString(),'students'=>User::where('role','student')->whereNotNull('programme_id')->with('programme')->orderBy('name')->get(),'issued'=>Certificate::whereNull('revoked_at')->count(),'revoked'=>Certificate::whereNotNull('revoked_at')->count()]);
 }
 public function issue(Request $r){
  $data=$r->validate(['student_id'=>'required|integer|exists:users,id','completed_on'=>'required|date_format:Y-m-d|before_or_equal:today','signatory_name'=>'required|string|max:150','signatory_designation'=>'required|string|max:120','confirmed'=>'accepted']);
  $certificate=DB::transaction(function()use($r,$data){
   $student=User::where('role','student')->lockForUpdate()->findOrFail($data['student_id']);
   $programme=$student->programme;
   if(!$programme)throw ValidationException::withMessages(['student_id'=>'Assign a programme before issuing a certificate.']);
   if(Certificate::where('student_id',$student->id)->where('programme_id',$programme->id)->whereNull('revoked_at')->exists())throw ValidationException::withMessages(['student_id'=>'An active completion certificate already exists for this programme.']);
   return Certificate::create(['public_id'=>(string)Str::uuid(),'verification_code'=>bin2hex(random_bytes(24)),'student_id'=>$student->id,'programme_id'=>$programme->id,'student_name'=>$student->name,'programme_title'=>$programme->title,'duration_years'=>$programme->duration_years,'completed_on'=>$data['completed_on'],'issued_on'=>now()->toDateString(),'signatory_name'=>$data['signatory_name'],'signatory_designation'=>$data['signatory_designation'],'issued_by'=>$r->user()->id]);
  });
  return redirect()->route('admin.certificates')->with('success','Certificate '.$certificate->number().' issued.');
 }
 public function revoke(Request $r,Certificate $certificate){
  $data=$r->validate(['reason'=>'required|string|max:2000']);
  DB::transaction(function()use($r,$certificate,$data){
   $row=Certificate::lockForUpdate()->findOrFail($certificate->id);
   if($row->revoked_at)throw ValidationException::withMessages(['reason'=>'This certificate is already revoked.']);
   $row->update(['revoked_at'=>now(),'revoked_by'=>$r->user()->id,'revocation_reason'=>$data['reason']]);
  });
  return back()->with('success','Certificate revoked. A replacement can now be issued.');
 }
 public function student(Request $r){
  $certificates=Certificate::where('student_id',$r->user()->id)->latest()->paginate(20);
  return response()->view('student.certificates',compact('certificates'))->header('Cache-Control','private, no-store');
 }
 public function print(Request $r,Certificate $certificate){
  abort_unless($r->user()->role==='admin'||($r->user()->role==='student'&&(int)$certificate->student_id===(int)$r->user()->id),404);
  abort_if($certificate->revoked_at,410);
  return response()->view('certificates.print',compact('certificate'))->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex, nofollow');
 }
 public function verify(Request $r){
  $data=$r->validate(['code'=>'nullable|string|size:48|regex:/^[a-f0-9]+$/']);
  $searched=filled($data['code']??null);
  $certificate=$searched?Certificate::where('verification_code',$data['code'])->first():null;
  return response()->view('site.verify-certificate',compact('certificate','searched'))->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex, nofollow')->header('Referrer-Policy','no-referrer');
 }
}
