@extends('layouts.site')
@section('title',__('site.mission_vision'))
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a> / <a href="{{ route('about') }}">{{ __('site.ui_1') }}</a></nav><h1>{{ __('site.mission_vision') }}</h1></div></section>
<section class="section alt"><div class="container two-cards"><article class="info-card mission-photo-card" data-reveal><div class="eyebrow">{{ __('site.ui_76') }}</div><h2>{{ __('site.ui_77') }}<br><em>{{ __('site.ui_78') }}</em></h2><p>{{ __('site.ui_79') }}</p></article><article class="info-card vision-photo-card" data-reveal><div class="eyebrow">{{ __('site.ui_80') }}</div><h2>{{ __('site.ui_81') }}<br><em>{{ __('site.ui_82') }}</em></h2><p>{{ __('site.ui_83') }}</p></article></div></section>
@endsection
