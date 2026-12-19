@extends('layouts.dashboard')
@section('title','My Profile')
@section('content')
<div class="eyebrow">MY ACCOUNT</div><h1 class="dash-title">My profile</h1>
<div class="panel admission-details">
 <div class="profile-heading"><span class="portal-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($student->name,0,1)) }}</span><div><h3>{{ $student->name }}</h3><p class="muted">Student information</p></div></div>
 <dl>
  <dt>Student ID</dt><dd>SAP-{{ str_pad($student->id,5,'0',STR_PAD_LEFT) }}</dd>
  <dt>Registered name</dt><dd>{{ $student->name }}</dd>
  <dt>Login email</dt><dd>{{ $student->email }}</dd>
  <dt>Programme</dt><dd>{{ $student->programme?->title ?? 'Not assigned' }}</dd>
  <dt>Account created</dt><dd>{{ $student->created_at->format('d M Y') }}</dd>
  @if($admission)
   <dt>Guardian</dt><dd>{{ $admission->guardian_name }}</dd>
   <dt>Registered contact</dt><dd>{{ $admission->phone }}</dd>
  @endif
 </dl>
 <p class="muted">Contact the administrator to correct official student records or change your login email.</p>
</div>
<div class="programme-grid">
 <form class="form-card" method="post" action="{{ route('student.profile.update') }}">
  @csrf
  @method('PUT')
  <h3>Personal preferences</h3>
  <label>Preferred display name<input name="preferred_name" maxlength="80" value="{{ old('preferred_name',$student->preferred_name) }}"></label>
  <p class="muted">This changes your greeting only, not official records or receipts.</p>
  <button class="btn btn-maroon">Save preferences</button>
 </form>
 <form class="form-card" method="post" action="{{ route('student.password.update') }}">
  @csrf
  @method('PUT')
  <h3>Change password</h3>
  <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
  <label>New password (minimum 12 characters)<input type="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required></label>
  <label>Confirm new password<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
  <button class="btn btn-maroon">Change password</button>
 </form>
</div>
@endsection
