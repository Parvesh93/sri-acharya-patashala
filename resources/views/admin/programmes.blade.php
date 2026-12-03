@extends('layouts.dashboard')
@section('title','Programmes')
@section('content')
<div class="eyebrow">ACADEMIC MANAGEMENT</div>
<h1 class="dash-title">Programmes</h1>
<p class="muted">Choose which subjects and their materials each programme can access. No subjects are assigned by default.</p>
<div class="programme-grid">
    @foreach($programmes as $programme)
        <form class="form-card" method="post" action="{{ route('admin.programmes.update',$programme) }}">
            @csrf
            @method('PUT')
            <h3>{{ $programme->duration_years }}-Year Programme</h3>
            <label>Programme title<input name="title" value="{{ $programme->title }}" required maxlength="150"></label>
            <strong>Assigned subjects</strong>
            @forelse($courses as $course)
                <label class="subject-choice"><input type="checkbox" name="course_ids[]" value="{{ $course->id }}" @checked($programme->courses->contains($course->id))> {{ $course->title }}</label>
            @empty
                <p class="muted">Add subjects in the Subjects section first.</p>
            @endforelse
            <button class="btn btn-maroon">Save programme</button>
        </form>
    @endforeach
</div>
@endsection
