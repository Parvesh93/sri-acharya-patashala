@extends('layouts.site')
@section('title',__('site.satsangam'))
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a> / <a href="{{ route('about') }}">{{ __('site.ui_1') }}</a></nav><h1>{{ __('site.satsangam') }}</h1></div></section>
<section class="section"><div class="container text-layout"><figure class="stock-figure institution-photo"><img class="section-photo" src="{{ asset('images/Home/b-5.webp') }}" alt="{{ __('site.satsangam') }}" loading="lazy"></figure><div class="reading"><h2>{{ __('site.satsangam') }}</h2><p>{{ __('site.satsangam_intro') }}</p><a class="btn btn-maroon" href="{{ route('education') }}">{{ __('site.ui_2') }} ↗</a></div></div></section>
@endsection
