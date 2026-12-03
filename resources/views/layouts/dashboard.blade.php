<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') | Sri Acharya Patashala</title>
    <link rel="stylesheet" href="{{ asset('css/patashala.css').'?v=projects1' }}">
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-symbol">श्री</span>
                <span><strong>SRI ACHARYA</strong><small>ADMIN &amp; STUDENT PORTAL</small></span>
            </a>
            <p class="sidebar-label">PORTAL</p>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.index') }}">Overview</a>
                <a href="{{ route('admin.students') }}">Students</a>
                <a href="{{ route('admin.programmes') }}">Programmes</a>
                <a href="{{ route('admin.certificates') }}">Certificates</a>
                <a href="{{ route('admin.fees') }}">Fee Management</a>
                <a href="{{ route('admin.donations') }}">Donations</a>
                <a href="{{ route('admin.projects') }}" class="{{ request()->routeIs('admin.projects*') ? 'portal-active' : '' }}">Projects &amp; Activities</a>
                <a href="{{ route('admin.settings.payments') }}">Payment Settings</a>
                <a href="{{ route('admin.courses') }}">Subjects</a>
                <a href="{{ route('admin.materials') }}">Materials</a>
                <a href="{{ route('admin.enquiries') }}">Messages</a>
                <a href="{{ route('admin.admission-enquiries') }}">Admissions</a>
            @else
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
