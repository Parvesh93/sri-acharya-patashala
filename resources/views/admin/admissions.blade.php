@extends('layouts.dashboard')
@section('title','Admissions')
@section('content')
<div class="eyebrow">ADMISSION MANAGEMENT</div>
<h1 class="dash-title">Admission applications</h1>
<div class="stat-grid">
    @foreach(['pending','approved','rejected'] as $status)
        <a class="stat-card" href="{{ route('admin.admission-enquiries',['status'=>$status]) }}"><strong>{{ $counts[$status] ?? 0 }}</strong><span>{{ ucfirst($status) }}</span></a>
    @endforeach
</div>
<div class="panel">
    <form method="get" class="student-filters" action="{{ route('admin.admission-enquiries') }}">
        <input name="q" value="{{ request('q') }}" placeholder="Search name, phone or email" aria-label="Search applications">
        <select name="status" aria-label="Application status">
            <option value="">All statuses</option>
            @foreach(['pending','approved','rejected'] as $status)
                <option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button class="btn btn-maroon">Filter</button>
    </form>
    @forelse($items as $item)
        <div class="resource-line student-row">
            <div><strong>{{ $item->student_name }}</strong>
                <small>ADM-{{ str_pad($item->id,5,'0',STR_PAD_LEFT) }} · {{ $item->created_at->format('d M Y') }}</small>
                <small>{{ $item->requestedProgramme?->title ?? 'Programme not specified' }} · {{ $item->phone }}</small>
            </div>
            <div class="admission-actions"><span class="admission-status {{ $item->status }}">{{ ucfirst($item->status) }}</span><a class="mini-link" href="{{ route('admin.admissions.show',$item) }}">Review ↗</a></div>
        </div>
    @empty
        <p class="muted">No applications match your search.</p>
    @endforelse
    <div class="student-pagination">
        @if($items->previousPageUrl())
            <a href="{{ $items->previousPageUrl() }}">← Previous</a>
        @endif
        <span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
        @if($items->nextPageUrl())
            <a href="{{ $items->nextPageUrl() }}">Next →</a>
        @endif
    </div>
</div>
@endsection
