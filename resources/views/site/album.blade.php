@extends('layouts.site')
@section('title',$album['title'])
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a> / <span>@yield('title')</span></nav><h1>{{ $album['title'] }}</h1></div></section><section class="section"><div class="container"><a class="text-link" href="{{ route('gallery') }}">← All albums</a><div class="project-gallery">@foreach($album['images'] as $image)<figure><a href="{{ asset($image) }}" target="_blank" rel="noopener"><img src="{{ asset($image) }}" alt="{{ $album['title'] }} photograph {{ $loop->iteration }}" loading="lazy"></a></figure>@endforeach</div></div></section>
@endsection
