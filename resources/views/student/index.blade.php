@extends('layouts.dashboard')
@section('title','Student Materials')
@section('content')
<div class="eyebrow">STUDENT PORTAL</div>
<h1 class="dash-title">Your learning library</h1>
<p>Student ID: SAP-{{ str_pad(auth()->id(),5,'0',STR_PAD_LEFT) }}</p>
@if($programme)
    <p>Programme: <strong>{{ $programme->title }}</strong></p>
@else
    <div class="notice">Your programme has not yet been assigned. Please contact the Patashala administrator.</div>
@endif
<div class="student-courses">
    @forelse($courses as $course)
        <section class="panel">
            <h2>{{ $course->title }}</h2>
            <p>{{ $course->summary }}</p>
            @forelse($course->materials as $material)
                <div class="resource-line">
                    <div><strong>{{ $material->title }}</strong><small>{{ $material->description }}</small></div>
                    <a class="mini-link" href="{{ route('student.download',$material) }}">Download ↗</a>
                </div>
            @empty
                <p class="muted">No materials have been shared for this subject yet.</p>
            @endforelse
        </section>
    @empty
        <p>No assigned subjects are available yet.</p>
    @endforelse
</div>
@endsection
