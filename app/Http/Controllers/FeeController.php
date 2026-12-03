<?php
namespace App\Http\Controllers;
use App\Models\{Programme,User,StudentFee};
use Illuminate\Http\Request;
use App\Models\GatewaySetting;
use Illuminate\Support\Facades\{DB,Http};
use Illuminate\Validation\ValidationException;
class FeeController extends Controller {
 private ?array $gateway = null;
 private function gateway():array { return $this->gateway ??= GatewaySetting::credentials(); }
 private function enabled():bool {
    $g=$this->gateway(); return $g['enabled'] && $this->configured();
 }
 private function configured():bool {
    $g=$this->gateway(); return str_starts_with((string)$g['key'],'rzp_test_') && filled($g['secret']);
 }
 private function api(string $method,string $path,array $data=[]):array {
    if (!$this->configured()) throw ValidationException::withMessages(['payment'=>'Test payment gateway is not configured.']);
    try {
        $client=Http::withBasicAuth($this->gateway()['key'],$this->gateway()['secret'])->acceptJson()->timeout(12);
        $response=$method==='post'?$client->post('https://api.razorpay.com/v1/'.$path,$data):$client->get('https://api.razorpay.com/v1/'.$path,$data);
        if (!$response->successful() || !is_array($response->json())) throw new \RuntimeException('Gateway response invalid');
        return $response->json();
    } catch (\Exception $e) {
        throw ValidationException::withMessages(['payment'=>'Gateway unavailable. Check payment status before retrying.']);
    }
 }
 private function authorizeFee(Request $request,StudentFee $fee,bool $adminAllowed=false):void {
    abort_unless(($adminAllowed && $request->user()->role==='admin') || ($request->user()->role==='student' && $request->user()->id===$fee->student_id),404);
 }
 private function paise(string $amount):int {
    $parts=explode('.',$amount,2);
    return ((int)$parts[0])*100+(int)str_pad($parts[1]??'',2,'0');
 }
 public function admin(Request $request) {
    $filters=$request->validate(['status'=>'nullable|in:due,paid','q'=>'nullable|string|max:100']);
    $query=StudentFee::query();
    if (!empty($filters['status'])) $query->where('status',$filters['status']);
    if (!empty($filters['q'])) {$q=$filters['q'];$query->where(fn($s)=>$s->where('student_name','like','%'.$q.'%')->orWhere('label','like','%'.$q.'%'));}
    return view('admin.fees',['fees'=>$query->latest()->paginate(20)->withQueryString(),'programmes'=>Programme::orderBy('duration_years')->get(),'students'=>User::where('role','student')->where('is_active',true)->whereNotNull('programme_id')->with('programme')->orderBy('name')->get(),'due'=>StudentFee::where('status','due')->sum('amount_paise'),'paid'=>StudentFee::where('status','paid')->where('is_test',false)->sum('amount_paise'),'testPaid'=>StudentFee::where('status','paid')->where('is_test',true)->sum('amount_paise'),'gatewayEnabled'=>$this->enabled()]);
 }
 public function configure(Request $request,Programme $programme) {
    $data=$request->validate(['amount'=>['required','regex:/^\d{1,7}(\.\d{1,2})?$/']]);
    $programme->forceFill(['fee_paise'=>$this->paise($data['amount'])])->save();
    return back()->with('success','Default fee updated. Existing dues are unchanged.');
 }
 public function issue(Request $request) {
    $data=$request->validate(['student_id'=>'required|integer|exists:users,id','label'=>'required|string|max:150','due_date'=>'nullable|date','amount'=>['nullable','regex:/^\d{1,7}(\.\d{1,2})?$/']]);
    DB::transaction(function()use($data){
        $student=User::where('role','student')->where('is_active',true)->lockForUpdate()->findOrFail($data['student_id']);
        $programme=$student->programme;
        if (!$programme) throw ValidationException::withMessages(['student_id'=>'Assign a programme first.']);
        $amount=isset($data['amount'])?$this->paise($data['amount']):(int)$programme->fee_paise;
        if ($amount<100) throw ValidationException::withMessages(['amount'=>'A payable fee must be at least ₹1. Leave free programmes without a fee demand.']);
        if (StudentFee::where('student_id',$student->id)->where('label',$data['label'])->exists()) throw ValidationException::withMessages(['label'=>'A fee with this label already exists for this student.']);
        StudentFee::create(['student_id'=>$student->id,'programme_id'=>$programme->id,'student_name'=>$student->name,'programme_title'=>$programme->title,'label'=>$data['label'],'amount_paise'=>$amount,'due_date'=>$data['due_date']??null]);
    });
    return back()->with('success','Fee demand issued.');
 }
 public function student(Request $request) {
    return view('student.fees',['fees'=>StudentFee::where('student_id',$request->user()->id)->latest()->paginate(20),'gatewayEnabled'=>$this->enabled(),'gatewayKey'=>$this->enabled()?$this->gateway()['key']:null]);
 }
 public function offline(Request $request,StudentFee $fee) {
    $data=$request->validate(['method'=>'required|in:cash,bank_transfer,upi,cheque','reference'=>'required|string|max:150']);
    DB::transaction(function()use($fee,$request,$data){
        $row=StudentFee::lockForUpdate()->findOrFail($fee->id);
        if ($row->status!=='due' || $row->gateway_order_id) throw ValidationException::withMessages(['payment'=>'Already paid or an online order exists. Reconcile it first.']);
        $row->forceFill(['status'=>'paid','payment_method'=>$data['method'],'payment_reference'=>$data['reference'],'recorded_by'=>$request->user()->id,'paid_at'=>now()])->save();
    });
    return back()->with('success','Offline payment recorded.');
 }
 public function order(Request $request,StudentFee $fee) {
    $this->authorizeFee($request,$fee);
    if (!$this->enabled()) throw ValidationException::withMessages(['payment'=>'Online payments are disabled.']);
    $row=DB::transaction(function()use($fee){
        $row=StudentFee::lockForUpdate()->findOrFail($fee->id);
        if ($row->status!=='due') throw ValidationException::withMessages(['payment'=>'This fee is already paid.']);
        $settings=GatewaySetting::query()->lockForUpdate()->findOrFail(1);
        $this->gateway=GatewaySetting::fromRow($settings);
        if (!$this->enabled()) throw ValidationException::withMessages(['payment'=>'Online payments are disabled.']);
        if (!$row->gateway_order_id) {
            $order=$this->api('post','orders',['amount'=>$row->amount_paise,'currency'=>'INR','receipt'=>$row->number(),'partial_payment'=>false]);
            if (!preg_match('/^order_[A-Za-z0-9]+$/',(string)($order['id']??'')) || (int)($order['amount']??0)!==$row->amount_paise || ($order['currency']??'')!=='INR') throw ValidationException::withMessages(['payment'=>'Unexpected order response.']);
            $row->forceFill(['gateway_order_id'=>$order['id'],'is_test'=>true])->save();
        }
        return $row;
    });
    return response()->json(['order_id'=>$row->gateway_order_id,'amount'=>$row->amount_paise,'key'=>$this->gateway()['key']]);
 }
 private function settle(StudentFee $fee,array $payment):void {
    DB::transaction(function()use($fee,$payment){
        $row=StudentFee::lockForUpdate()->findOrFail($fee->id);
        if (!$row->gateway_order_id || ($payment['order_id']??null)!==$row->gateway_order_id || ($payment['currency']??null)!=='INR' || (int)($payment['amount']??0)!==$row->amount_paise || ($payment['status']??null)!=='captured' || !preg_match('/^pay_[A-Za-z0-9]+$/',(string)($payment['id']??'')) || (int)($payment['amount_refunded']??0)>0) throw ValidationException::withMessages(['payment'=>'Payment is not confirmed as captured for this fee.']);
        if ($row->status==='paid') {
            if ($row->gateway_payment_id===$payment['id']) return;
            throw ValidationException::withMessages(['payment'=>'Fee already settled with another payment. Contact administration.']);
        }
        $row->forceFill(['status'=>'paid','gateway_payment_id'=>$payment['id'],'payment_method'=>'razorpay','payment_reference'=>$payment['id'],'paid_at'=>now(),'is_test'=>true])->save();
    });
 }
 public function verify(Request $request,StudentFee $fee) {
    $this->authorizeFee($request,$fee);
    $data=$request->validate(['razorpay_order_id'=>'required|string|max:100','razorpay_payment_id'=>'required|regex:/^pay_[A-Za-z0-9]+$/','razorpay_signature'=>'required|regex:/^[a-f0-9]{64}$/']);
    if (!$this->configured() || !$fee->gateway_order_id || $data['razorpay_order_id']!==$fee->gateway_order_id || !hash_equals(hash_hmac('sha256',$fee->gateway_order_id.'|'.$data['razorpay_payment_id'],$this->gateway()['secret']),$data['razorpay_signature'])) throw ValidationException::withMessages(['payment'=>'Payment signature could not be verified.']);
    $payment=$this->api('get','payments/'.$data['razorpay_payment_id']);
    $this->settle($fee,$payment);
    return response()->json(['message'=>'Test payment verified.']);
 }
 public function reconcile(Request $request,StudentFee $fee) {
    $this->authorizeFee($request,$fee,true);
    if (!$fee->gateway_order_id) return back()->withErrors(['payment'=>'No gateway order exists.']);
    $result=$this->api('get','orders/'.$fee->gateway_order_id.'/payments');
    foreach ($result['items']??[] as $payment) {
        if (($payment['status']??null)==='captured') {$this->settle($fee,$payment);return back()->with('success','Test payment reconciled.');}
    }
    return back()->withErrors(['payment'=>'No captured payment found yet.']);
 }
 public function receipt(Request $request,StudentFee $fee) {
    $this->authorizeFee($request,$fee,true);
    abort_unless($fee->status==='paid',404);
    return response()->view('fees.receipt',compact('fee'))->header('Cache-Control','private, no-store');
 }
}
