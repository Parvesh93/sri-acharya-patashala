@extends('layouts.dashboard')
@section('title','My Fees')
@section('content')
<div class="eyebrow">STUDENT FINANCE</div><h1 class="dash-title">My fees</h1>
@if($gatewayEnabled)
 <div class="notice">Online checkout is in test mode only. No real money is collected.</div>
@else
 <p class="muted">Online payment is not available yet. Contact the administration for payment instructions.</p>
@endif
<div class="panel">
 @forelse($fees as $fee)
  <div class="fee-entry"><span class="fee-state {{ $fee->status === 'paid' ? 'fee-paid' : '' }}">{{ ucfirst($fee->status) }}</span>
   <h3>{{ $fee->label }} · ₹{{ $fee->amount() }}</h3>
   <p>{{ $fee->number() }} · {{ $fee->programme_title }} · {{ ucfirst($fee->status) }}{{ $fee->is_test?' · TEST':'' }}</p>
   <p class="muted">Due: {{ $fee->due_date?->format('d M Y') ?? 'Not specified' }}</p>
   @if($fee->status==='paid')
    <a class="mini-link" href="{{ route('student.fees.receipt',$fee) }}">View / save receipt ↗</a>
   @elseif($gatewayEnabled)
    <button type="button" class="btn btn-maroon fee-pay" data-order="{{ route('student.fees.order',$fee) }}" data-verify="{{ route('student.fees.verify',$fee) }}">Test payment</button>
    @if($fee->gateway_order_id)
     <form method="post" action="{{ route('student.fees.reconcile',$fee) }}" style="margin-top:10px">
      @csrf
      <button class="btn btn-outline">Check payment status</button>
     </form>
    @endif
   @endif
  </div>
 @empty
  <p>No fee demands have been issued.</p>
 @endforelse
 <div class="student-pagination">
  @if($fees->previousPageUrl())
   <a href="{{ $fees->previousPageUrl() }}">← Previous</a>
  @endif
  <span>Page {{ $fees->currentPage() }} of {{ $fees->lastPage() }}</span>
  @if($fees->nextPageUrl())
   <a href="{{ $fees->nextPageUrl() }}">Next →</a>
  @endif
 </div>
</div>
@if($gatewayEnabled)
 <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
 <script>
 const feeToken = @json(csrf_token());
 async function feePost(url,data={}) {
   const response=await fetch(url,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':feeToken},body:JSON.stringify(data)});
   const result=await response.json();
   if(!response.ok) throw new Error(result.message||'Payment request failed.');
   return result;
 }
 document.querySelectorAll('.fee-pay').forEach(button=>button.addEventListener('click',async()=>{
   button.disabled=true;
   try {
     const order=await feePost(button.dataset.order);
     if(typeof Razorpay==='undefined') throw new Error('Checkout unavailable.');
     const checkout=new Razorpay({key:order.key,amount:order.amount,currency:'INR',name:'Sri Acharya Patashala',description:'TEST fee payment',order_id:order.order_id,theme:{color:'#581d29'},handler:async result=>{
       try {await feePost(button.dataset.verify,result);location.reload();}
       catch(e){alert('Payment confirmation pending. Use Check payment status before retrying.');location.reload();}
     },modal:{ondismiss:()=>{location.reload();}}});
     checkout.open();
   } catch(e){alert(e.message);button.disabled=false;}
 }));
 </script>
@endif
@endsection
