<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') | Sri Acharya Patashala</title>
    <link rel="stylesheet" href="{{ asset('css/patashala.css').'?v=projects1' }}">
<link rel="stylesheet" href="{{ asset('css/redesign.css').'?v=1' }}"></head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-symbol">श्री</span>
                <span><strong>SRI ACHARYA</strong><small>ADMIN &amp; STUDENT PORTAL</small></span>
            </a>
            @if(auth()->user()->role === 'admin')
                @foreach(['Workspace'=>['admin.index'=>'Overview','admin.admission-enquiries'=>'Admissions','admin.students'=>'Students'],'Academics'=>['admin.programmes'=>'Programmes','admin.courses'=>'Subjects','admin.materials'=>'Study materials'],'Records'=>['admin.fees'=>'Fees','admin.donations'=>'Donations','admin.certificates'=>'Certificates'],'Institution'=>['admin.projects'=>'Projects & activities','admin.enquiries'=>'Enquiries','admin.settings.payments'=>'Payment settings']] as $group=>$links)
                    <p class="sidebar-label">{{ $group }}</p>
                    @foreach($links as $route=>$label)
                        <a href="{{ route($route) }}" class="{{ request()->routeIs($route,$route.'.*') ? 'portal-active' : '' }}">{{ $label }}</a>
                    @endforeach
                @endforeach
            @else
                <p class="sidebar-label">Student portal</p>
                <a href="{{ route('student.index') }}" class="{{ request()->routeIs('student.index') ? 'portal-active' : '' }}">Overview</a>
                <a href="{{ route('student.library') }}" class="{{ request()->routeIs('student.library','student.download') ? 'portal-active' : '' }}">Study Library</a>
                <a href="{{ route('student.certificates') }}" class="{{ request()->routeIs('student.certificates*') ? 'portal-active' : '' }}">My Certificates</a>
                <a href="{{ route('student.profile') }}" class="{{ request()->routeIs('student.profile*') ? 'portal-active' : '' }}">My Profile</a>
                <a href="{{ route('student.fees') }}" class="{{ request()->routeIs('student.fees*') ? 'portal-active' : '' }}">My Fees</a>
            @endif
            <a href="{{ route('home') }}">View Website ↗</a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-signout">Sign out</button>
            </form>
        </aside>
        <div class="dashboard-main">
            <div class="dashboard-top">
                Welcome, {{ auth()->user()->name }}
                <span>{{ ucfirst(auth()->user()->role) }} account</span>
            </div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="flash error">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
