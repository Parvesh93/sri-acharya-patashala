@extends('layouts.site')
@section('title',__('site.ui_14'))
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a><span aria-hidden="true">/</span><span aria-current="page">@yield('title')</span></nav><div class="eyebrow light">{{ __('site.ui_159') }}</div><h1>{{ __('site.ui_160') }} <em>{{ __('site.ui_161') }}</em></h1><p>{{ __('site.ui_162') }}</p></div></section>
<section class="section"><div class="container form-grid">
 <div><div class="eyebrow">{{ __('site.ui_163') }}</div><h2>{{ __('site.ui_164') }} <em>{{ __('site.ui_165') }}</em></h2><p>{{ __('site.ui_166') }}</p><p>{{ __('site.ui_167') }}</p><a class="text-link" href="{{ route('contact') }}">{{ __('site.ui_168') }}</a></div>
 <div class="form-card donation-panel">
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
  <h3>{{ __('site.ui_169') }}</h3><p class="muted">{{ __('site.ui_170') }}</p>
  <form id="donation-form">
   <label>{{ __('site.ui_171') }}<select name="donation_purpose_id" required><option value="">{{ __('site.ui_172') }}</option>
    @foreach($purposes as $purpose)
     <option value="{{ $purpose->id }}">{{ $purpose->title }}</option>
    @endforeach
   </select></label>
   <label>{{ __('site.ui_173') }}<input name="amount" type="number" min="1" max="999999.99" step=".01" required></label>
   <label>{{ __('site.ui_174') }}<input name="donor_name" required maxlength="150"></label>
   <label>{{ __('site.ui_142') }}<input name="email" type="email" required></label>
   <label>{{ __('site.ui_175') }}<input name="phone" maxlength="30"></label>
   <label class="subject-choice"><input type="checkbox" name="consent" value="1" required> {{ __('site.ui_176') }}</label>
   <button class="btn btn-maroon">{{ __('site.ui_177') }}</button>
  </form>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
  const form=document.getElementById('donation-form'),token=@json(csrf_token()),orderUrl=@json(route('donate.order'));
  async function donationPost(url,data){const res=await fetch(url,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':token},body:JSON.stringify(data)});const result=await res.json();if(!res.ok)throw new Error(result.message||'Unable to proceed');return result;}
  form.addEventListener('submit',async e=>{e.preventDefault();const button=form.querySelector('button');button.disabled=true;try{if(typeof Razorpay==='undefined')throw new Error('Checkout unavailable');const order=await donationPost(orderUrl,Object.fromEntries(new FormData(form)));const checkout=new Razorpay({key:order.key,amount:order.amount,currency:'INR',name:'Sri Acharya Patashala',description:'TEST donation',order_id:order.order_id,handler:async result=>{try{await donationPost(order.verify,result)}catch(e){alert('Confirmation pending. Check payment status.')}location.reload()},modal:{ondismiss:()=>location.reload()},theme:{color:'#651e25'}});checkout.open()}catch(e){alert(e.message);button.disabled=false}});
  </script>
 @elseif(!$enabled)
  <h3>{{ __('site.ui_178') }}</h3><p>{{ __('site.ui_179') }}</p><a class="btn btn-maroon" href="{{ route('contact') }}">{{ __('site.ui_180') }}</a>
 @endif
 </div>
</div></section>
@endsection
