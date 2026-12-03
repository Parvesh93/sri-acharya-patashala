<?php
namespace App\Http\Controllers;
use App\Models\{GatewaySetting,StudentFee,Donation};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Http,Hash};
use Illuminate\Validation\ValidationException;
class GatewaySettingsController extends Controller {
 public function index() {
    $settings=GatewaySetting::findOrFail(1);
    $g=GatewaySetting::fromRow($settings);
    return response()->view('admin.payment-settings',['enabled'=>$g['enabled'],'key'=>$g['key'],'hasSecret'=>filled($g['secret']),'pendingOrders'=>(StudentFee::where('status','due')->whereNotNull('gateway_order_id')->exists() || Donation::where('status','pending')->whereNotNull('gateway_order_id')->exists())])->header('Cache-Control','private, no-store');
 }
 public function update(Request $request) {
    $data=$request->validate(['enabled'=>'required|boolean','key_id'=>'nullable|regex:/^rzp_test_[A-Za-z0-9]+$/|max:100','gateway_secret'=>'nullable|string|max:255','current_password'=>'required|string']);
    if (!Hash::check($data['current_password'],$request->user()->password)) throw ValidationException::withMessages(['current_password'=>'Incorrect administrator password.']);
    DB::transaction(function()use($data,$request){
        $row=GatewaySetting::lockForUpdate()->findOrFail(1);
        $old=GatewaySetting::fromRow($row);
        $key=$data['key_id']??$old['key'];
        $secret=$data['gateway_secret']??$old['secret'];
        $changed=$key!==$old['key'] || $secret!==$old['secret'];
        if ($key!==$old['key'] && empty($data['gateway_secret'])) throw ValidationException::withMessages(['key_id'=>'Enter the matching new secret when changing the key.']);
        if ($changed && (StudentFee::where('status','due')->whereNotNull('gateway_order_id')->exists() || Donation::where('status','pending')->whereNotNull('gateway_order_id')->exists())) throw ValidationException::withMessages(['key_id'=>'Reconcile outstanding online orders before changing credentials.']);
        if ($changed || $data['enabled']) {
            if (!str_starts_with((string)$key,'rzp_test_') || !$secret) throw ValidationException::withMessages(['key_id'=>'Valid test credentials are required.']);
            try {
                $result=Http::withBasicAuth($key,$secret)->acceptJson()->timeout(10)->get('https://api.razorpay.com/v1/orders',['count'=>1]);
                $valid=$result->successful() && is_array($result->json('items'));
            } catch (\Exception $e) {$valid=false;}
            if (!$valid) throw ValidationException::withMessages(['key_id'=>'Credential verification failed. Check the test keys or gateway connectivity.']);
        }
        $row->forceFill(['enabled'=>(bool)$data['enabled'],'key_id'=>$key,'secret'=>$secret,'updated_by'=>$request->user()->id])->save();
    });
    return back()->with('success','Payment settings saved.');
 }
}
