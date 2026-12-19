@extends('layouts.site')
@section('title',__('site.team'))
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a> / <a href="{{ route('about') }}">{{ __('site.ui_1') }}</a></nav><h1>{{ __('site.team') }}</h1></div></section>
<section class="section management-section"><div class="container"><div class="management-grid people-grid">@foreach(['Veda-Vadyar-Sri-Varadhan.jpg','alwa.jpg','lakshminarasraja.jpg','narasraja.jpg','narayana (1).jpg','smt-padmaja.jpg','smt-sushma.jpg','thiruvengadachari.jpg','venkatesh.jpg','vijaya.jpg'] as $photo)<figure class="management-card"><div class="management-portrait"><img src="{{ asset('images/Team/'.rawurlencode($photo)) }}" alt="{{ __('site.team') }} {{ $loop->iteration }}" loading="lazy"></div></figure>@endforeach</div><p class="muted people-note">{{ __('site.people_note') }}</p><a class="btn btn-maroon" href="{{ route('contact') }}">{{ __('site.ui_5') }} ↗</a></div></section>
@endsection
