@extends('layouts.site')
@section('title','Projects & Activities')
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a><span aria-hidden="true">/</span><span aria-current="page">@yield('title')</span></nav><div class="eyebrow light">{{ __('site.ui_56') }}</div><h1>{{ __('site.ui_57') }} <em>{{ __('site.ui_58') }}</em></h1><p>{{ __('site.ui_149') }}</p></div></section>
<section class="section"><div class="container"><nav class="project-filters" aria-label="Filter projects">
<a class="btn btn-outline {{ !request('category')?'project-filter-active':'' }}" href="{{ route('projects') }}">{{ __('site.ui_150') }}</a><a class="btn btn-outline {{ request('category')==='project'?'project-filter-active':'' }}" href="{{ route('projects',['category'=>'project']) }}">{{ __('site.ui_4') }}</a><a class="btn btn-outline {{ request('category')==='activity'?'project-filter-active':'' }}" href="{{ route('projects',['category'=>'activity']) }}">{{ __('site.ui_151') }}</a></nav><div class="project-grid">
@forelse($projects as $project)
@include('site.partials.project-card',['project'=>$project])
@empty
<div class="panel"><h3>{{ __('site.ui_152') }}</h3><p>{{ __('site.ui_153') }}</p></div>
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
