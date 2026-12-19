@extends('layouts.dashboard')
@section('title','Student Overview')
@section('content')
<section class="student-welcome">
 <div><div class="eyebrow light">YOUR LEARNING JOURNEY</div>
 <h1>Welcome, {{ auth()->user()->preferred_name ?: auth()->user()->name }}</h1>
 <p>Knowledge, devotion and service — one step at a time.</p>
 <span class="student-id">SAP-{{ str_pad(auth()->id(),5,'0',STR_PAD_LEFT) }}</span>
 </div><span class="welcome-symbol" aria-hidden="true">ॐ</span>
</section>
@if(!$programme)
 <div class="notice">Your programme has not been assigned. Please contact the administration.</div>
@endif
<div class="student-section-heading"><h2>Learning at a glance</h2><span>Live account summary</span></div><div class="stat-grid student-metrics">
 <article class="stat-card"><span class="metric-symbol" aria-hidden="true">▤</span><strong>{{ $courses->count() }}</strong><span>Assigned subjects</span></article>
 <article class="stat-card"><span class="metric-symbol" aria-hidden="true">▱</span><strong>{{ $courses->sum('materials_count') }}</strong><span>Learning resources</span></article>
 <article class="stat-card"><span class="metric-symbol" aria-hidden="true">₹</span><strong>₹{{ number_format($outstanding/100,2) }}</strong><span>Outstanding fees</span></article>
 <article class="stat-card"><span class="metric-symbol" aria-hidden="true">✓</span><strong>₹{{ number_format($paid/100,2) }}</strong><span>Recorded real payments</span></article>
</div>
<div class="student-overview-grid">
 <section class="panel"><div class="eyebrow">ACADEMICS</div><h3>{{ $programme?->title ?? 'Programme pending' }}</h3>
 <p class="muted">Your assigned subjects and learning resources.</p>
 @forelse($courses as $course)
  <a class="resource-line" href="{{ route('student.library',['subject'=>$course->id]) }}"><div><strong>{{ $course->title }}</strong><small>{{ $course->materials_count }} resources</small></div><span class="mini-link">Explore ↗</span></a>
 @empty
  <p>No subjects assigned yet.</p>
 @endforelse
 </section>
 <section class="panel"><div class="eyebrow">RECENTLY ADDED</div><h3>Latest study materials</h3>
 @forelse($recent as $material)
  <div class="resource-line"><div><strong>{{ $material->title }}</strong><small>{{ $material->course?->title }} · {{ $material->created_at->format('d M Y') }}</small></div><a class="mini-link" href="{{ route('student.download',$material) }}">Download ↗</a></div>
 @empty
  <p class="muted">New materials will appear here.</p>
 @endforelse
 <a class="mini-link" href="{{ route('student.library') }}">Open study library ↗</a>
 </section>
</div>
<div class="student-section-heading"><h2>Quick access</h2></div><div class="student-quick-grid">
 <a class="panel" href="{{ route('student.certificates') }}"><h3>My certificates ↗</h3><p>View issued completion certificates.</p></a>
 <a class="panel" href="{{ route('student.library') }}"><h3>Study library ↗</h3><p>Browse your programme resources.</p></a>
 <a class="panel" href="{{ route('student.fees') }}"><h3>My fees ↗</h3><p>View dues and payment receipts.</p></a>
 <a class="panel" href="{{ route('student.profile') }}"><h3>My profile ↗</h3><p>View your details and change password.</p></a>
</div>
@endsection
