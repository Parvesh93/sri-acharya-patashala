@extends('layouts.site')
@section('title',__('site.management'))
@section('content')
@php
 $groups = [
  ['title'=>'management_trustees','members'=>[
   ['name'=>'Sri Sri Sri Satakopa Ramanuja Jeeyar','role'=>'management_chairman','image'=>'Board%20of%20Trustees/jeeyar.jpg'],
   ['name'=>'Sri Vinod','role'=>'management_vice','image'=>'Board%20of%20Trustees/vinod.jpg'],
  ]],
  ['title'=>'management_committee','members'=>[
   ['name'=>'Sri Anantha Narasimhan','role'=>'management_member','image'=>'Board%20of%20Trustees/anantha.jpg'],
   ['name'=>'Sri A S Sridharan','role'=>'management_member','image'=>'Board%20of%20Trustees/sridharan.jpg'],
  ]],
  ['title'=>'management_patrons','members'=>[
   ['name'=>'Sri S Srinivasan','role'=>'management_engineer','image'=>'Patrons/srinivasan.jpg'],
   ['name'=>'Sri Veda Vyasan T V','role'=>'management_bank','image'=>'Patrons/vyasan.jpg'],
   ['name'=>'Sri Sunkar Muralidharan','role'=>'management_business','image'=>'Patrons/sunkar.jpg'],
  ]],
 ];
@endphp
<section class="inner-hero management-hero phase3-hero">
 <div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a><span aria-hidden="true">/</span><span aria-current="page">@yield('title')</span></nav>
  <div class="eyebrow light">{{ __('site.management') }}</div>
  <h1>{{ __('site.management_heading') }}</h1>
  <p>{{ __('site.management_intro') }}</p>
 </div>
</section>
<section class="section management-section">
 <div class="container">
  @foreach($groups as $group)
   <section class="management-group" aria-labelledby="group-{{ $loop->index }}">
    <div class="management-group-heading" data-reveal>
     <span class="management-group-index">{{ sprintf('%02d',$loop->iteration) }}</span>
     <h2 id="group-{{ $loop->index }}">{{ __('site.'.$group['title']) }}</h2>
    </div>
    <div class="management-grid {{ count($group['members'])===2?'management-grid-pair':'' }}">
     @foreach($group['members'] as $member)
      <article class="management-card" data-reveal style="--reveal-delay:{{ $loop->index*90 }}ms">
       <figure class="management-portrait">
        <img src="{{ asset('images/'.$member['image']) }}" alt="" loading="lazy" decoding="async">
       </figure>
       <div class="management-card-copy">
        <div class="eyebrow">{{ __('site.'.$member['role']) }}</div>
        <h3>{{ $member['name'] }}</h3>
        <span class="management-rule" aria-hidden="true"></span>
       </div>
      </article>
     @endforeach
    </div>
   </section>
  @endforeach
 </div>
</section>
@endsection
