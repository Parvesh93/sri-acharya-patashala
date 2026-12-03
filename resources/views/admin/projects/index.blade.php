@extends('layouts.dashboard')
@section('title','Projects & Activities')
@section('content')
<div class="eyebrow">WEBSITE CONTENT</div><h1 class="dash-title">Projects &amp; activities</h1>
<p class="muted">Manage institutional initiatives, events and galleries without changing academic programmes.</p>
<a class="btn btn-maroon" href="{{ route('admin.projects.create') }}">+ Add project or activity</a>
<section class="panel" style="margin-top:24px">
<form class="student-filters" method="get"><input name="q" value="{{ request('q') }}" placeholder="Search title"><select name="status"><option value="">All statuses</option>
@foreach(['draft','published','archived'] as $status)
<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>
@endforeach
</select><button class="btn btn-maroon">Filter</button></form>
@forelse($projects as $project)
<div class="resource-line"><div><strong>{{ $project->title }}</strong><small>{{ ucfirst($project->category) }} · {{ ucfirst($project->status) }} · {{ $project->images_count }} images{{ $project->featured?' · Featured':'' }}</small></div><a class="mini-link" href="{{ route('admin.projects.edit',$project) }}">Manage ↗</a></div>
@empty
<p>No projects or activities yet. Add your first initiative.</p>
@endforelse
<div class="student-pagination">
@if($projects->previousPageUrl())
<a href="{{ $projects->previousPageUrl() }}">← Previous</a>
@endif
<span>Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}</span>
@if($projects->nextPageUrl())
<a href="{{ $projects->nextPageUrl() }}">Next →</a>
@endif
</div></section>
@endsection
