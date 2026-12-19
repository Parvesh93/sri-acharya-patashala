@extends('layouts.site')
@section('title','Photo gallery')
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a> / <span>@yield('title')</span></nav><h1>Photo gallery</h1></div></section><section class="section"><div class="container programme-showcase-grid">@foreach($albums as $slug=>$album) @if($album['images']->isNotEmpty())<a class="campus-card" href="{{ route('gallery.album',$slug) }}"><img src="{{ asset($album['images']->first()) }}" alt="" loading="lazy"><h3>{{ $album['title'] }}</h3><p>{{ $album['images']->count() }} photographs ↗</p></a>@endif @endforeach</div></section>
@endsection
