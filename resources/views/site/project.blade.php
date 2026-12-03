@extends('layouts.site')
@section('title',$project->title)
@section('content')
<section class="inner-hero"><div class="container"><div class="eyebrow light">{{ ucfirst($project->category) }}</div><h1>{{ $project->title }}</h1><p>{{ $project->summary }}</p></div></section>
<section class="section"><div class="container"><a class="text-link" href="{{ route('projects') }}">← All projects &amp; activities</a>
@if($project->cover)
<img class="project-detail-cover" src="{{ route('projects.image',['project'=>$project->slug,'image'=>$project->cover]) }}" alt="{{ $project->cover->alt_text ?? '' }}">
@endif
<div class="project-detail-copy"><div class="eyebrow">{{ $project->event_date?->format('d F Y') ?? '' }} {{ $project->location ? ' · '.$project->location : '' }}</div><p class="project-description">{{ $project->description }}</p></div>
@if($project->images->isNotEmpty())
<h2>Photo <em>gallery.</em></h2><div class="project-gallery">
@foreach($project->images as $image)
<figure><a href="{{ route('projects.image',['project'=>$project->slug,'image'=>$image]) }}" target="_blank" rel="noopener"><img src="{{ route('projects.image',['project'=>$project->slug,'image'=>$image]) }}" alt="{{ $image->alt_text ?? '' }}" loading="lazy"></a>
@if($image->alt_text)
<figcaption>{{ $image->alt_text }}</figcaption>
@endif
</figure>
@endforeach
</div>
@endif
</div></section><section class="cta"><div class="container cta-content"><h2>Support our <em>mission.</em></h2><a class="btn btn-gold" href="{{ route('donate') }}">Support us ↗</a></div></section>
@endsection
