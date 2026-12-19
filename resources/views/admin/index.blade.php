@extends('layouts.dashboard')
@section('title','Admin Overview')
@section('content')
<section class="admin-welcome"><div><div class="eyebrow">ADMINISTRATION</div><h1>Dashboard overview</h1><p>Welcome, {{ auth()->user()->name }}. Manage the institution from your workspace.</p></div><a class="btn btn-outline" href="{{ route('home') }}">View website ↗</a></section>
<div class="student-section-heading"><h2>Institution at a glance</h2><span>Live records</span></div>
<div class="stat-grid admin-metrics">@foreach($stats as $label=>$count)<article class="stat-card"><span class="metric-symbol" aria-hidden="true">▤</span><strong>{{ $count }}</strong><span>{{ ucfirst($label) }}</span></article>@endforeach</div>
<div class="student-section-heading"><h2>Manage your workspace</h2></div>
<div class="admin-action-grid">
@foreach([['admin.admission-enquiries','Admissions','Review incoming applications'],['admin.students','Students','Manage accounts and programme assignments'],['admin.programmes','Programmes','Configure academic pathways'],['admin.courses','Subjects','Manage curriculum content'],['admin.materials','Study materials','Upload learning resources'],['admin.fees','Fees','Manage demands and collections'],['admin.donations','Donations','Manage donor records'],['admin.certificates','Certificates','Issue and manage certificates'],['admin.projects','Projects & activities','Manage website initiatives'],['admin.enquiries','Enquiries','Review incoming messages'],['admin.settings.payments','Payment settings','Configure test checkout']] as [$route,$label,$description])
<a class="panel admin-action" href="{{ route($route) }}"><div><h3>{{ $label }}</h3><p>{{ $description }}</p></div><span aria-hidden="true">↗</span></a>
@endforeach
</div>
@endsection
