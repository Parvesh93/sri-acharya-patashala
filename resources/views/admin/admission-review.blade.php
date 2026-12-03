@extends('layouts.dashboard')
@section('title','Review Application')
@section('content')
<a class="mini-link" href="{{ route('admin.admission-enquiries') }}">← Admission applications</a>
<h1 class="dash-title">{{ $admission->student_name }}</h1>
<p>ADM-{{ str_pad($admission->id,5,'0',STR_PAD_LEFT) }} · <span class="admission-status {{ $admission->status }}">{{ ucfirst($admission->status) }}</span></p>
<div class="panel admission-details">
    <h3>Application details</h3>
    <dl>
        <dt>Guardian</dt><dd>{{ $admission->guardian_name }}</dd>
        <dt>Age</dt><dd>{{ $admission->age }}</dd>
        <dt>Phone</dt><dd>{{ $admission->phone }}</dd>
        <dt>Contact email</dt><dd>{{ $admission->email ?? 'Not provided' }}</dd>
        <dt>Location</dt><dd>{{ $admission->location }}</dd>
        <dt>Preferred programme</dt><dd>{{ $admission->requestedProgramme?->title ?? 'Not specified' }}</dd>
        <dt>Message</dt><dd>{{ $admission->message ?? 'None' }}</dd>
        <dt>Submitted</dt><dd>{{ $admission->created_at->format('d M Y, H:i') }}</dd>
    </dl>
</div>
@if($admission->status==='pending')
    <p class="muted" style="margin-top:24px">Verify eligibility, guardian consent and the institution's selection requirements before approving.</p>
    <div class="programme-grid">
        <form class="form-card" method="post" action="{{ route('admin.admissions.approve',$admission) }}">
            @csrf
            <h3>Approve &amp; create account</h3>
            <label>Student login email<input type="email" name="email" required value="{{ old('email',$admission->email) }}"></label>
            <p class="muted">Each student needs a unique login email. Confirm it with the student or guardian.</p>
            <label>Assigned programme<select name="programme_id" required>
                <option value="">Choose programme</option>
                @foreach($programmes as $programme)
                    <option value="{{ $programme->id }}" @selected(old('programme_id',$admission->requested_programme_id)==$programme->id)>{{ $programme->title }}</option>
                @endforeach
            </select></label>
            <label>Initial password (minimum 12 characters)<input type="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required></label>
            <label>Confirm password<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
            <label>Internal notes<textarea name="review_notes" rows="3" maxlength="2000">{{ old('review_notes') }}</textarea></label>
            <button class="btn btn-maroon" type="submit">Approve &amp; create student</button>
        </form>
        <form class="form-card" method="post" action="{{ route('admin.admissions.reject',$admission) }}">
            @csrf
            <h3>Reject application</h3>
            <label>Reason for rejection (internal)<textarea name="review_notes" rows="4" required maxlength="2000"></textarea></label>
            <p class="muted">This closes the application without creating a login.</p>
            <button class="btn btn-outline" type="submit">Reject application</button>
        </form>
    </div>
@else
    <div class="panel" style="margin-top:24px">
        <h3>Review outcome</h3>
        <p>{{ ucfirst($admission->status) }} by {{ $admission->reviewer?->name ?? 'Administrator' }} on {{ $admission->reviewed_at?->format('d M Y, H:i') }}</p>
        <p>{{ $admission->review_notes ?? 'No internal notes.' }}</p>
        @if($admission->student)
            <p>Student ID: SAP-{{ str_pad($admission->student->id,5,'0',STR_PAD_LEFT) }}</p>
            <p>Login email: {{ $admission->student->email }}</p>
            <p>Programme: {{ $admission->student->programme?->title ?? 'Not assigned' }}</p>
            <a class="mini-link" href="{{ route('admin.students.edit',$admission->student) }}">Manage student account ↗</a>
        @endif
    </div>
@endif
@endsection
