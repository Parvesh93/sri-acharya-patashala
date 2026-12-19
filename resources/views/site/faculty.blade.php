@extends('layouts.site')
@section('title',__('site.faculty'))
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a> / <a href="{{ route('about') }}">{{ __('site.ui_1') }}</a></nav><h1>{{ __('site.faculty') }}</h1></div></section>
<section class="section management-section"><div class="container"><div class="management-grid people-grid">@foreach(['Veda-Vadyar-Sri-Varadhan.jpg','lakshminarasraja.jpg','narasraja.jpg','narayana.jpg','smt-padmaja.jpg','smt-sushma.jpg','thiruvengadachari.jpg'] as $photo)<figure class="management-card"><div class="management-portrait"><img src="{{ asset('images/Faculty/'.rawurlencode($photo)) }}" alt="{{ __('site.faculty') }} {{ $loop->iteration }}" loading="lazy"></div></figure>@endforeach</div><p class="muted people-note">{{ __('site.people_note') }}</p><a class="btn btn-maroon" href="{{ route('contact') }}">{{ __('site.ui_5') }} ↗</a></div></section>
@endsection
