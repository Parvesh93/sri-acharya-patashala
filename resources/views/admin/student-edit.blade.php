@extends('layouts.dashboard')
@section('title','Manage Student')
@section('content')
<a class="mini-link" href="{{ route('admin.students') }}">← Student directory</a>
<h1 class="dash-title">Manage student</h1>
<p>SAP-{{ str_pad($student->id,5,'0',STR_PAD_LEFT) }}</p>
<form class="form-card student-edit" method="post" action="{{ route('admin.students.update',$student) }}">
    @csrf
    @method('PUT')
    <label>Full name<input name="name" required value="{{ old('name',$student->name) }}"></label>
    <label>Email<input name="email" type="email" required value="{{ old('email',$student->email) }}"></label>
    <label>Programme<select name="programme_id" required>
        <option value="">Select programme</option>
        @foreach($programmes as $programme)
            <option value="{{ $programme->id }}" @selected(old('programme_id',$student->programme_id) == $programme->id)>{{ $programme->title }}</option>
        @endforeach
    </select></label>
    <label>Account status<select name="is_active" required>
        <option value="1" @selected((string)old('is_active',(int)$student->is_active)==='1')>Active</option>
        <option value="0" @selected((string)old('is_active',(int)$student->is_active)==='0')>Inactive</option>
    </select></label>
    <h3>Reset password (optional)</h3>
    <label>New password<input name="password" type="password" minlength="12" maxlength="72" autocomplete="new-password"></label>
    <label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password"></label>
    <button class="btn btn-maroon">Save changes</button>
</form>
@endsection
