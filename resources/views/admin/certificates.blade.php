@extends('layouts.dashboard')
@section('title','Certificates')
@section('content')
<div class="eyebrow">ACADEMIC RECORDS</div><h1 class="dash-title">Certificate management</h1>
<p class="muted">Issue a completion certificate only after confirming the student's academic requirements have been met.</p>
<div class="stat-grid"><article class="stat-card"><strong>{{ $issued }}</strong><span>Active certificates</span></article><article class="stat-card"><strong>{{ $revoked }}</strong><span>Revoked certificates</span></article></div>
<div class="dash-panels">
 <form class="form-card" method="post" action="{{ route('admin.certificates.issue') }}">
  @csrf
  <h3>Issue certificate</h3>
  <label>Student<select name="student_id" required><option value="">Choose student</option>
   @foreach($students as $student)
    <option value="{{ $student->id }}" @selected(old('student_id')==$student->id)>{{ $student->name }} · SAP-{{ str_pad($student->id,5,'0',STR_PAD_LEFT) }} · {{ $student->programme?->title }}</option>
   @endforeach
  </select></label>
  <label>Completion date<input type="date" name="completed_on" max="{{ now()->toDateString() }}" required value="{{ old('completed_on') }}"></label>
  <label>Authorized signatory name<input name="signatory_name" required maxlength="150" value="{{ old('signatory_name') }}"></label>
  <label>Signatory designation<input name="signatory_designation" required maxlength="120" value="{{ old('signatory_designation') }}"></label>
  <label class="subject-choice"><input type="checkbox" name="confirmed" value="1" required> I confirm successful completion and authorization to issue this certificate.</label>
  <button class="btn btn-maroon">Issue completion certificate</button>
 </form>
 <section class="panel"><h3>Certificate register</h3>
  <form class="student-filters" method="get"><input name="q" placeholder="Student or programme" value="{{ request('q') }}"><select name="status"><option value="">All statuses</option><option value="issued" @selected(request('status')==='issued')>Issued</option><option value="revoked" @selected(request('status')==='revoked')>Revoked</option></select><button class="btn btn-maroon">Filter</button></form>
  @forelse($certificates as $certificate)
   <div class="fee-entry"><strong>{{ $certificate->student_name }}</strong><p>{{ $certificate->number() }} · {{ $certificate->programme_title }} · {{ $certificate->issued_on->format('d M Y') }}</p>
   @if($certificate->revoked_at)
    <span class="admission-status rejected">Revoked</span><p>{{ $certificate->revocation_reason }}</p>
   @else
    <span class="admission-status approved">Issued</span> <a class="mini-link" href="{{ route('admin.certificates.print',$certificate) }}">View / print ↗</a>
    <details><summary>Revoke certificate</summary><form class="form-card" method="post" action="{{ route('admin.certificates.revoke',$certificate) }}" onsubmit="return confirm('Revoke this certificate permanently?')">
     @csrf
     <label>Reason<textarea name="reason" required maxlength="2000"></textarea></label><button class="btn btn-outline">Revoke</button></form></details>
   @endif
   </div>
  @empty
   <p>No certificates found.</p>
  @endforelse
  <div class="student-pagination">
   @if($certificates->previousPageUrl())
    <a href="{{ $certificates->previousPageUrl() }}">← Previous</a>
   @endif
   <span>Page {{ $certificates->currentPage() }} of {{ $certificates->lastPage() }}</span>
   @if($certificates->nextPageUrl())
    <a href="{{ $certificates->nextPageUrl() }}">Next →</a>
   @endif
  </div>
 </section>
</div>
@endsection
