@extends('layouts.dashboard')
@section('title','Course Materials')
@section('content')<div class="eyebrow">LEARNING RESOURCES</div><h1 class="dash-title">Course materials</h1>@if(request()->routeIs('admin.materials.create'))
<a class="mini-link" href="{{ route('admin.materials') }}">← Back to materials</a><div class="admin-create-form">@include('admin.partials.materials-form')</div>
@else
<div class="dash-panels"><div class="panel"><h3>Upload material</h3><a class="btn btn-maroon" href="{{ route('admin.materials.create') }}">Upload material ↗</a></div><div class="panel"><h3>Uploaded materials</h3>@forelse($materials as $material)<div class="resource-line"><div><strong>{{ $material->title }}</strong><small>{{ $material->course->title }} · {{ $material->original_filename }}</small></div><form method="post" action="{{route('admin.materials.delete',$material)}}" onsubmit="return confirm('Remove this material?')">@csrf @method('DELETE')<button class="subtle-button">Delete</button></form></div>@empty<p>There are no materials uploaded yet.</p>@endforelse</div></div>
@endif
@endsection
