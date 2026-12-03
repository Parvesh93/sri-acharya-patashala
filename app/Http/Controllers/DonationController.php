<?php
namespace App\Http\Controllers;
use App\Models\{Donation,DonationPurpose,GatewaySetting};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Http};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};
class DonationController extends Controller {
 private function configured(array $g):bool{return str_starts_with((string)$g['key'],'rzp_test_') && filled($g['secret']);}
 private function enabled(array $g):bool{return $g['enabled'] && $this->configured($g);}
 private function api(array $g,string $method,string $path,array $data=[]):array {
  if (!$this->configured($g)) throw ValidationException::withMessages(['payment'=>'Test gateway not configured.']);
  try{
   $client=Http::withBasicAuth($g['key'],$g['secret'])->acceptJson()->timeout(12);
   $response=$method==='post'?$client->post('https://api.razorpay.com/v1/'.$path,$data):$client->get('https://api.razorpay.com/v1/'.$path,$data);
   if(!$response->successful() || !is_array($response->json())) throw new \RuntimeException('Invalid gateway response');
   return $response->json();
  }catch(\Exception $e){throw ValidationException::withMessages(['payment'=>'Gateway unavailable. Check payment status before retrying.']);}
 }
 private function validated(Request $r,bool $offline=false):array{
  $rules=['donor_name'=>'required|string|max:150','email'=>$offline?'nullable|email|max:255':'required|email|max:255','phone'=>'nullable|string|max:30','donation_purpose_id'=>'required|integer|exists:donation_purposes,id','amount'=>['required','regex:/^\\d{1,6}(\\.\\d{1,2})?$/'],'consent'=>$offline?'nullable':'accepted'];
  if($offline){$rules['method']='required|in:cash,bank_transfer,upi,cheque';$rules['reference']='required|string|max:150';}
  $data=$r->validate($rules);
  $parts=explode('.',$data['amount'],2);$amount=(int)$parts[0]*100+(int)str_pad($parts[1]??'',2,'0');
  if($amount<100)throw ValidationException::withMessages(['amount'=>'Minimum donation is ₹1.']);
  $data['amount_paise']=$amount;return $data;
 }
 private function createDonation(array $data):Donation{
  $purpose=DonationPurpose::where('is_active',true)->findOrFail($data['donation_purpose_id']);
  return Donation::create(['public_id'=>(string)Str::uuid(),'donation_purpose_id'=>$purpose->id,'purpose_title'=>$purpose->title,'donor_name'=>$data['donor_name'],'email'=>$data['email']??null,'phone'=>$data['phone']??null,'amount_paise'=>$data['amount_paise']]);
 }
 private function authorizeDonation(Request $r,Donation $donation):void{
  abort_unless(($r->user()?->role==='admin' && $r->user()?->is_active) || $r->session()->get('donation_access.'.$donation->public_id)===true,404);
 }
 public function show(Request $r){
  $g=GatewaySetting::credentials();$recent=null;
  if($id=$r->session()->get('last_donation'))$recent=Donation::where('public_id',$id)->first();
  return response()->view('site.donate',['purposes'=>DonationPurpose::where('is_active',true)->orderBy('id')->get(),'enabled'=>$this->enabled($g),'recent'=>$recent])->header('Cache-Control','private, no-store');
 }
 public function order(Request $r){
  $data=$this->validated($r);
  $existing=$r->session()->get('last_donation');
  if($existing && Donation::where('public_id',$existing)->where('status','pending')->exists())throw ValidationException::withMessages(['payment'=>'Check your existing donation before starting another.']);
  $result=DB::transaction(function()use($data){
   $g=GatewaySetting::fromRow(GatewaySetting::lockForUpdate()->findOrFail(1));
   if(!$this->enabled($g))throw ValidationException::withMessages(['payment'=>'Online donations are disabled.']);
   $d=$this->createDonation($data);
   $order=$this->api($g,'post','orders',['amount'=>$d->amount_paise,'currency'=>'INR','receipt'=>$d->number(),'partial_payment'=>false]);
   if(!preg_match('/^order_[A-Za-z0-9]+$/',(string)($order['id']??'')) || (int)($order['amount']??0)!==$d->amount_paise || ($order['currency']??'')!=='INR')throw ValidationException::withMessages(['payment'=>'Unexpected order response.']);
   $d->forceFill(['gateway_order_id'=>$order['id'],'is_test'=>true])->save();
   return [$d,$g['key']];
  });
  [$d,$key]=$result;$r->session()->put('donation_access.'.$d->public_id,true);$r->session()->put('last_donation',$d->public_id);
  return response()->json(['key'=>$key,'order_id'=>$d->gateway_order_id,'amount'=>$d->amount_paise,'verify'=>route('donate.verify',$d)]);
 }
 private function settle(Donation $d,array $p):void{
  DB::transaction(function()use($d,$p){
   $row=Donation::lockForUpdate()->findOrFail($d->id);
   if(!$row->gateway_order_id || ($p['order_id']??null)!==$row->gateway_order_id || ($p['currency']??null)!=='INR' || (int)($p['amount']??0)!==$row->amount_paise || ($p['status']??null)!=='captured' || (int)($p['amount_refunded']??0)>0 || !preg_match('/^pay_[A-Za-z0-9]+$/',(string)($p['id']??'')))throw ValidationException::withMessages(['payment'=>'Payment has not been verified as captured.']);
   if($row->status==='paid'){if($row->gateway_payment_id===$p['id'])return;throw ValidationException::withMessages(['payment'=>'Donation already settled.']);}
   $row->forceFill(['status'=>'paid','gateway_payment_id'=>$p['id'],'payment_method'=>'razorpay','payment_reference'=>$p['id'],'paid_at'=>now(),'is_test'=>true])->save();
  });
 }
 public function verify(Request $r,Donation $donation){
  $this->authorizeDonation($r,$donation);$g=GatewaySetting::credentials();
  $data=$r->validate(['razorpay_order_id'=>'required|string|max:100','razorpay_payment_id'=>'required|regex:/^pay_[A-Za-z0-9]+$/','razorpay_signature'=>'required|regex:/^[a-f0-9]{64}$/']);
  if(!$this->configured($g)||!$donation->gateway_order_id||$data['razorpay_order_id']!==$donation->gateway_order_id||!hash_equals(hash_hmac('sha256',$donation->gateway_order_id.'|'.$data['razorpay_payment_id'],$g['secret']),$data['razorpay_signature']))throw ValidationException::withMessages(['payment'=>'Invalid signature.']);
  $this->settle($donation,$this->api($g,'get','payments/'.$data['razorpay_payment_id']));
  return response()->json(['message'=>'Test payment confirmed.']);
 }
 public function reconcile(Request $r,Donation $donation){
  $this->authorizeDonation($r,$donation);
  if(!$donation->gateway_order_id)return back()->withErrors(['payment'=>'No online order.']);
  $result=$this->api(GatewaySetting::credentials(),'get','orders/'.$donation->gateway_order_id.'/payments');
  foreach($result['items']??[] as $p)if(($p['status']??null)==='captured'){$this->settle($donation,$p);return back()->with('success','Test donation reconciled.');}
  return back()->withErrors(['payment'=>'No captured payment found. Contact administration before making another payment.']);
 }
 public function receipt(Request $r,Donation $donation){
  $this->authorizeDonation($r,$donation);abort_unless($donation->status==='paid',404);
  return response()->view('donations.receipt',compact('donation'))->header('Cache-Control','private, no-store');
 }
 public function admin(Request $r){
  $filters=$r->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:pending,paid']);
  $query=Donation::query();
  if(!empty($filters['status']))$query->where('status',$filters['status']);
  if(!empty($filters['q'])){$q=$filters['q'];$query->where(fn($s)=>$s->where('donor_name','like','%'.$q.'%')->orWhere('email','like','%'.$q.'%'));}
  return view('admin.donations',['donations'=>$query->latest()->paginate(20)->withQueryString(),'purposes'=>DonationPurpose::orderBy('id')->get(),'total'=>Donation::where('status','paid')->where('is_test',false)->sum('amount_paise'),'test'=>Donation::where('status','paid')->where('is_test',true)->sum('amount_paise'),'pending'=>Donation::where('status','pending')->count()]);
 }
 public function purpose(Request $r){
  DonationPurpose::create($r->validate(['title'=>'required|string|max:150|unique:donation_purposes,title','description'=>'nullable|string|max:1000'])+['is_active'=>true]);return back()->with('success','Purpose created.');
 }
 public function updatePurpose(Request $r,DonationPurpose $purpose){
  $purpose->update($r->validate(['title'=>['required','string','max:150',Rule::unique('donation_purposes','title')->ignore($purpose->id)],'description'=>'nullable|string|max:1000','is_active'=>'required|boolean']));return back()->with('success','Purpose updated.');
 }
 public function offline(Request $r){
  $data=$this->validated($r,true);
  DB::transaction(function()use($data,$r){$d=$this->createDonation($data);$d->forceFill(['status'=>'paid','payment_method'=>$data['method'],'payment_reference'=>$data['reference'],'recorded_by'=>$r->user()->id,'paid_at'=>now()])->save();});
  return back()->with('success','Offline donation recorded.');
 }
}
