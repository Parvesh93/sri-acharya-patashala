@extends('layouts.site')
@section('title',$project->title)
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a><span aria-hidden="true">/</span><span aria-current="page">@yield('title')</span></nav><div class="eyebrow light">{{ ucfirst($project->category) }}</div><h1>{{ $project->title }}</h1><p>{{ $project->summary }}</p></div></section>
<section class="section"><div class="container"><a class="text-link" href="{{ route('projects') }}">{{ __('site.ui_154') }}</a>
@if($project->cover)
<img class="project-detail-cover" src="{{ route('projects.image',['project'=>$project->slug,'image'=>$project->cover]) }}" alt="{{ $project->cover->alt_text ?? '' }}">
@endif
<div class="project-detail-copy"><div class="eyebrow">{{ $project->event_date?->format('d F Y') ?? '' }} {{ $project->location ? ' · '.$project->location : '' }}</div><p class="project-description">{{ $project->description }}</p></div>
@if($project->images->isNotEmpty())
<h2>{{ __('site.ui_155') }} <em>{{ __('site.ui_156') }}</em></h2><div class="project-gallery">
@foreach($project->images as $image)
<figure><a href="{{ route('projects.image',['project'=>$project->slug,'image'=>$image]) }}" target="_blank" rel="noopener"><img src="{{ route('projects.image',['project'=>$project->slug,'image'=>$image]) }}" alt="{{ $image->alt_text ?? '' }}" loading="lazy"></a>
@if($image->alt_text)
<figcaption>{{ $image->alt_text }}</figcaption>
@endif
</figure>
@endforeach
</div>
@endif
</div></section><section class="cta"><div class="container cta-content"><h2>{{ __('site.ui_157') }} <em>{{ __('site.ui_72') }}</em></h2><a class="btn btn-gold" href="{{ route('donate') }}">{{ __('site.ui_158') }}</a></div></section>
@endsection
