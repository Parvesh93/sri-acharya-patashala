@extends('layouts.dashboard')
@section('title','Admin Overview')
@section('content')<div class="eyebrow">ADMINISTRATOR</div><h1 class="dash-title">Dashboard overview</h1><p>Manage courses, student materials and incoming enquiries.</p><div class="stat-grid">@foreach($stats as $label=>$count)<article class="stat-card"><strong>{{ $count }}</strong><span>{{ ucfirst($label) }}</span></article>@endforeach</div><div class="notice"><p>New courses can be added under Courses. Learning files can be uploaded under Materials and are shown to signed-in students.</p></div>@endsection
