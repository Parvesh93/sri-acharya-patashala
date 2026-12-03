@extends('layouts.dashboard')
@section('title','Students')
@section('content')
<div class="eyebrow">STUDENT MANAGEMENT</div>
<h1 class="dash-title">Students</h1>
<p class="muted">Create accounts, assign programmes and manage access.</p>
<div class="dash-panels">
    <div class="form-card">
        <h3>Add student</h3>
        <form method="post" action="{{ route('admin.students.store') }}">
            @csrf
            <label>Full name<input name="name" value="{{ old('name') }}" required maxlength="120"></label>
            <label>Email<input name="email" type="email" value="{{ old('email') }}" required></label>
            <label>Programme<select name="programme_id" required>
                <option value="">Select programme</option>
                @foreach($programmes as $programme)
                    <option value="{{ $programme->id }}" @selected(old('programme_id') == $programme->id)>{{ $programme->title }}</option>
                @endforeach
            </select></label>
            <label>Initial password (minimum 12 characters)<input name="password" type="password" minlength="12" maxlength="72" autocomplete="new-password" required></label>
            <label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password" required></label>
            <button class="btn btn-maroon" type="submit">Create student account</button>
        </form>
    </div>
    <div class="panel">
        <h3>Student directory</h3>
        <form class="student-filters" method="get" action="{{ route('admin.students') }}">
            <input name="q" placeholder="Search name or email" value="{{ request('q') }}" aria-label="Search students">
            <select name="status" aria-label="Account status">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status')==='active')>Active</option>
                <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
            </select>
            <select name="programme_id" aria-label="Programme">
                <option value="">All programmes</option>
                @foreach($programmes as $programme)
                    <option value="{{ $programme->id }}" @selected(request('programme_id') == $programme->id)>{{ $programme->title }}</option>
                @endforeach
            </select>
            <button class="btn btn-maroon">Filter</button>
        </form>
        @forelse($students as $student)
            <div class="resource-line student-row">
                <div>
                    <strong>{{ $student->name }}</strong>
                    <small>{{ $student->email }} · SAP-{{ str_pad($student->id,5,'0',STR_PAD_LEFT) }}</small>
                    <small>{{ $student->programme?->title ?? 'Not assigned' }} · {{ $student->is_active ? 'Active' : 'Inactive' }}</small>
                </div>
                <a class="mini-link" href="{{ route('admin.students.edit',$student) }}">Manage ↗</a>
            </div>
        @empty
            <p class="muted">No matching students.</p>
        @endforelse
        <div class="student-pagination">
            @if($students->previousPageUrl())
                <a href="{{ $students->previousPageUrl() }}">← Previous</a>
            @endif
            <span>Page {{ $students->currentPage() }} of {{ $students->lastPage() }}</span>
            @if($students->nextPageUrl())
                <a href="{{ $students->nextPageUrl() }}">Next →</a>
            @endif
        </div>
    </div>
</div>
@endsection
