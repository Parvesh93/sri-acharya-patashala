@extends('layouts.site')
@section('title',__('site.ui_2'))
@section('content')
<section class="inner-hero photo-inner-hero phase3-hero"><div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a><span aria-hidden="true">/</span><span aria-current="page">@yield('title')</span></nav><div class="inner-hero-copy"><div class="eyebrow light">{{ __('site.ui_92') }}</div><h1>{{ __('site.ui_93') }}<br><em>{{ __('site.ui_94') }}</em></h1><p>{{ __('site.ui_95') }}</p><a class="btn btn-maroon" href="{{ route('admissions') }}">{{ __('site.ui_3') }} ↗</a></div><figure class="stock-figure institution-photo"><img class="section-photo" src="{{ asset('images/Home/b-1.webp') }}" alt="Sri Acharya Patashala" loading="lazy" decoding="async" width="900" height="600"></figure></div></section>
<section class="section"><div class="container text-layout"><div><div class="eyebrow">{{ __('site.ui_96') }}</div><h2>{{ __('site.ui_97') }}<br><em>{{ __('site.ui_98') }}</em></h2></div><div class="reading"><p>{{ __('site.ui_99') }}</p><p>{{ __('site.ui_100') }}</p></div></div></section>
<section class="section alt editorial-curriculum" id="curriculum"><div class="container"><div class="eyebrow">{{ __('site.ui_101') }}</div><h2>{{ __('site.ui_102') }} <em>{{ __('site.ui_103') }}</em></h2><div class="course-grid">@foreach($courses as $i=>$course)@include('site.partials.curriculum-card',['course'=>$course,'i'=>$i])
@endforeach</div></div></section>
<section class="section"><div class="container notice"><div><h2>{{ __('site.ui_104') }}</h2><p>{{ __('site.ui_105') }}</p></div><a class="btn btn-maroon" href="{{ route('login') }}">{{ __('site.ui_106') }}</a></div></section>
@endsection
