@extends('layouts.dashboard')
@section('title','My Certificates')
@section('content')
<div class="eyebrow">ACADEMIC ACHIEVEMENTS</div><h1 class="dash-title">My certificates</h1>
<p class="muted">Completion certificates issued by the institution appear here.</p>
<div class="student-library-grid">
 @forelse($certificates as $certificate)
  <article class="panel library-card certificate-card"><div class="resource-icon" aria-hidden="true">◇</div><div class="eyebrow">{{ $certificate->number() }}</div><h3>{{ $certificate->programme_title }}</h3><p>Completed on {{ $certificate->completed_on->format('d M Y') }}<br>Issued on {{ $certificate->issued_on->format('d M Y') }}</p>
   @if($certificate->revoked_at)
    <span class="admission-status rejected">Revoked — contact administration</span>
   @else
    <a class="btn btn-outline" href="{{ route('student.certificates.print',$certificate) }}">View / save certificate ↗</a>
   @endif
  </article>
 @empty
  <div class="panel"><h3>No certificates issued yet</h3><p>Contact the administration after completing your programme.</p></div>
 @endforelse
</div>
<div class="student-pagination">
 @if($certificates->previousPageUrl())
  <a href="{{ $certificates->previousPageUrl() }}">← Previous</a>
 @endif
 <span>Page {{ $certificates->currentPage() }} of {{ $certificates->lastPage() }}</span>
 @if($certificates->nextPageUrl())
  <a href="{{ $certificates->nextPageUrl() }}">Next →</a>
 @endif
</div>
@endsection
