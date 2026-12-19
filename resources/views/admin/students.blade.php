@extends('layouts.dashboard')
@section('title','Students')
@section('content')
<div class="eyebrow">STUDENT MANAGEMENT</div>
<h1 class="dash-title">Students</h1>
<p class="muted">Create accounts, assign programmes and manage access.</p>
@if(request()->routeIs('admin.students.create'))
<a class="mini-link" href="{{ route('admin.students') }}">← Back to students</a><div class="admin-create-form">@include('admin.partials.students-form')</div>
@else
<div class="dash-panels">
    <div class="panel"><h3>Add student</h3><a class="btn btn-maroon" href="{{ route('admin.students.create') }}">Add student ↗</a></div>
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

@endif
@endsection
