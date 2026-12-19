@extends('layouts.dashboard')
@section('title','Courses')
@section('content')<div class="eyebrow">ACADEMIC CONTENT</div><h1 class="dash-title">Courses</h1>@if(request()->routeIs('admin.courses.create'))
<a class="mini-link" href="{{ route('admin.courses') }}">← Back to courses</a><div class="admin-create-form">@include('admin.partials.courses-form')</div>
@else
<div class="dash-panels"><div class="panel"><h3>Add course</h3><a class="btn btn-maroon" href="{{ route('admin.courses.create') }}">Add course ↗</a></div><div class="panel"><h3>Existing courses</h3>@forelse($courses as $course)<div class="resource-line"><div><strong>{{ $course->title }}</strong><small>{{ $course->summary }}</small></div><form method="post" action="{{ route('admin.courses.delete',$course) }}" onsubmit="return confirm('Delete this course and all its materials?')">@csrf @method('DELETE')<button class="subtle-button">Delete</button></form></div>@empty<p>No courses yet. Run the course seeder or add one here.</p>@endforelse</div></div>
@endif
@endsection
