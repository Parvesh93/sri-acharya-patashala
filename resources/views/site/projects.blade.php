@extends('layouts.site')
@section('title','Projects & Activities')
@section('content')
<section class="inner-hero"><div class="container"><div class="eyebrow light">OUR WORK IN ACTION</div><h1>Projects &amp; <em>activities.</em></h1><p>Explore the initiatives, programmes and events shared by Sri Acharya Patashala.</p></div></section>
<section class="section"><div class="container"><nav class="project-filters" aria-label="Filter projects">
<a class="btn btn-outline {{ !request('category')?'project-filter-active':'' }}" href="{{ route('projects') }}">All</a><a class="btn btn-outline {{ request('category')==='project'?'project-filter-active':'' }}" href="{{ route('projects',['category'=>'project']) }}">Projects</a><a class="btn btn-outline {{ request('category')==='activity'?'project-filter-active':'' }}" href="{{ route('projects',['category'=>'activity']) }}">Activities &amp; events</a></nav><div class="project-grid">
@forelse($projects as $project)
@include('site.partials.project-card',['project'=>$project])
@empty
<div class="panel"><h3>Updates coming soon</h3><p>Published projects and activities will appear here.</p></div>
@endforelse
</div><div class="student-pagination">
@if($projects->previousPageUrl())
<a href="{{ $projects->previousPageUrl() }}">← Previous</a>
@endif
<span>Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}</span>
@if($projects->nextPageUrl())
<a href="{{ $projects->nextPageUrl() }}">Next →</a>
@endif
</div></div></section>
@endsection
