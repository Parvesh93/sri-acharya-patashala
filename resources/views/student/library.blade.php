@extends('layouts.dashboard')
@section('title','Study Library')
@section('content')
<div class="eyebrow">LEARNING RESOURCES</div><h1 class="dash-title">Study library</h1>
<p class="muted">Browse materials available to your assigned programme.</p>
<form class="panel student-filters" method="get" action="{{ route('student.library') }}">
 <input name="q" value="{{ request('q') }}" placeholder="Search study materials" aria-label="Search resources">
 <select name="subject" aria-label="Subject"><option value="">All subjects</option>
 @foreach($courses as $course)
  <option value="{{ $course->id }}" @selected(request('subject')==$course->id)>{{ $course->title }}</option>
 @endforeach
 </select>
 <button class="btn btn-maroon">Search</button><a class="mini-link" href="{{ route('student.library') }}">Reset</a>
</form>
<p class="muted">{{ $materials->total() }} resources found</p>
<div class="student-library-grid">
 @forelse($materials as $material)
  <article class="panel library-card"><div class="resource-icon" aria-hidden="true">▤</div>
   <div class="eyebrow">{{ strtoupper(pathinfo($material->original_filename,PATHINFO_EXTENSION)) }} · {{ $material->course?->title }}</div>
   <h3><a href="{{ route('student.material',$material) }}">{{ $material->title }} ↗</a></h3>
   <p>{{ $material->description ?: 'Study resource shared by your institution.' }}</p>
   <small class="muted">Added {{ $material->created_at->format('d M Y') }}</small>
   <a class="btn btn-outline" href="{{ route('student.download',$material) }}">Download resource ↗</a>
  </article>
 @empty
  <div class="panel"><h3>No resources found</h3><p>Try another search or contact your administrator if no subjects have been assigned.</p></div>
 @endforelse
</div>
<div class="student-pagination">
 @if($materials->previousPageUrl())
  <a href="{{ $materials->previousPageUrl() }}">← Previous</a>
 @endif
 <span>Page {{ $materials->currentPage() }} of {{ $materials->lastPage() }}</span>
 @if($materials->nextPageUrl())
  <a href="{{ $materials->nextPageUrl() }}">Next →</a>
 @endif
</div>
@endsection
