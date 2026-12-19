@extends('layouts.dashboard')
@section('title',$material->title)
@section('content')
<a class="mini-link" href="{{ route('student.library') }}">← Study library</a><h1 class="dash-title">{{ $material->title }}</h1><article class="panel library-card"><div class="resource-icon" aria-hidden="true">▤</div><div class="eyebrow">{{ $material->course?->title }}</div><p>{{ $material->description ?: 'Study resource shared by your institution.' }}</p><p class="muted">{{ $material->original_filename }} · {{ $material->created_at->format('d M Y') }}</p><a class="btn btn-maroon" href="{{ route('student.download',$material) }}">Download resource ↗</a></article>
@endsection