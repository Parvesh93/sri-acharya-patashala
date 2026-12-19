@extends('layouts.site')
@section('title',$programme->title)
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a> / <span>@yield('title')</span></nav><h1>{{ $programme->title }}</h1></div></section><section class="section"><div class="container"><div class="section-heading"><div><div class="eyebrow">{{ $programme->duration_years }} years</div><h2>{{ __('site.ui_2') }}</h2></div><a class="btn btn-maroon" href="{{ route('admissions',['programme'=>$programme->id]) }}#application">{{ __('site.ui_3') }} ↗</a></div><div class="course-grid">@forelse($courses as $i=>$course) @include('site.partials.curriculum-card',['course'=>$course,'i'=>$i]) @empty <p>Contact the institution for programme details.</p> @endforelse</div></div></section>
@endsection
