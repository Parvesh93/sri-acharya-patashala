@extends('layouts.site')
@section('title','Support Us')
@section('content')
<section class="inner-hero"><div class="container"><div class="eyebrow light">SUPPORT OUR MISSION</div><h1>Give the gift of <em>knowledge.</em></h1><p>Help sustain traditional education, student care and the spirit of service.</p></div></section>
<section class="section"><div class="container form-grid">
 <div><div class="eyebrow">KAINKARYAM · SERVICE</div><h2>Every contribution <em>matters.</em></h2><p>Support the institution and its educational mission. Contact the administration for verified donation arrangements.</p><p>Only domestic INR donations are supported by this portal. No tax exemption is promised.</p><a class="text-link" href="{{ route('contact') }}">Contact the institution ↗</a></div>
 <div class="form-card">
 @if($recent)
  <h3>Your latest test donation</h3><p>{{ $recent->number() }} · ₹{{ $recent->amount() }} · {{ ucfirst($recent->status) }}</p>
  @if($recent->status==='paid')
   <a class="btn btn-outline" href="{{ route('donate.receipt',$recent) }}">View test acknowledgement ↗</a>
  @else
   <form method="post" action="{{ route('donate.reconcile',$recent) }}">
    @csrf
    <button class="btn btn-outline">Check payment status</button>
   </form>
  @endif
 @endif
 @if($enabled && (!$recent || $recent->status==='paid'))
  <h3>Make a test donation</h3><p class="muted">Test mode only. No real money is collected.</p>
  <form id="donation-form">
   <label>Donation purpose<select name="donation_purpose_id" required><option value="">Select purpose</option>
    @foreach($purposes as $purpose)
     <option value="{{ $purpose->id }}">{{ $purpose->title }}</option>
    @endforeach
   </select></label>
   <label>Amount (₹)<input name="amount" type="number" min="1" max="999999.99" step=".01" required></label>
   <label>Donor name<input name="donor_name" required maxlength="150"></label>
   <label>Email<input name="email" type="email" required></label>
   <label>Phone (optional)<input name="phone" maxlength="30"></label>
   <label class="subject-choice"><input type="checkbox" name="consent" value="1" required> I agree to the institution recording these details to process and acknowledge this test donation.</label>
   <button class="btn btn-maroon">Continue to test checkout ↗</button>
  </form>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
  const form=document.getElementById('donation-form'),token=@json(csrf_token()),orderUrl=@json(route('donate.order'));
  async function donationPost(url,data){const res=await fetch(url,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':token},body:JSON.stringify(data)});const result=await res.json();if(!res.ok)throw new Error(result.message||'Unable to proceed');return result;}
  form.addEventListener('submit',async e=>{e.preventDefault();const button=form.querySelector('button');button.disabled=true;try{if(typeof Razorpay==='undefined')throw new Error('Checkout unavailable');const order=await donationPost(orderUrl,Object.fromEntries(new FormData(form)));const checkout=new Razorpay({key:order.key,amount:order.amount,currency:'INR',name:'Sri Acharya Patashala',description:'TEST donation',order_id:order.order_id,handler:async result=>{try{await donationPost(order.verify,result)}catch(e){alert('Confirmation pending. Check payment status.')}location.reload()},modal:{ondismiss:()=>location.reload()},theme:{color:'#651e25'}});checkout.open()}catch(e){alert(e.message);button.disabled=false}});
  </script>
 @elseif(!$enabled)
  <h3>Support the Patashala</h3><p>Online donations are not available yet. Please contact the institution directly for assistance.</p><a class="btn btn-maroon" href="{{ route('contact') }}">Contact us ↗</a>
 @endif
 </div>
</div></section>
@endsection
