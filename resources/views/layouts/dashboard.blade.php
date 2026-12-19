<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') | Sri Acharya Patashala</title>
    <link rel="stylesheet" href="{{ asset('css/patashala.css').'?v=projects1' }}">
<link rel="stylesheet" href="{{ asset('css/redesign.css').'?v=emblem1' }}"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Noto+Sans+Devanagari:wght@400;600;700&amp;family=Noto+Sans+Kannada:wght@400;600;700&amp;display=swap" rel="stylesheet"><link rel="icon" type="image/png" href="{{ asset('images/Sri%20Acharya%20Patashala%20Emblem.png') }}"></head>
<body class="dashboard-body {{ auth()->user()->role === 'student' ? 'student-workspace' : 'admin-workspace' }}">
    <div class="dashboard-shell">
        <aside class="sidebar" id="portal-navigation">
            <a class="brand" href="{{ route('home') }}">
                <img class="brand-emblem" src="{{ asset('images/Sri%20Acharya%20Patashala%20Emblem.png') }}" alt="" width="60" height="60">
                <span><strong>SRI ACHARYA</strong><small>{{ auth()->user()->role === 'student' ? 'STUDENT PORTAL' : 'ADMIN PORTAL' }}</small></span>
            </a>
            @if(auth()->user()->role === 'admin')
                @foreach(['Workspace'=>['admin.index'=>'Overview','admin.admission-enquiries'=>'Admissions','admin.students'=>'Students'],'Academics'=>['admin.programmes'=>'Programmes','admin.courses'=>'Subjects','admin.materials'=>'Study materials'],'Records'=>['admin.fees'=>'Fees','admin.donations'=>'Donations','admin.certificates'=>'Certificates'],'Institution'=>['admin.projects'=>'Projects & activities','admin.enquiries'=>'Enquiries','admin.settings.payments'=>'Payment settings']] as $group=>$links)
                    <p class="sidebar-label">{{ $group }}</p>
                    @foreach($links as $route=>$label)
                        <a href="{{ route($route) }}" class="{{ request()->routeIs($route,$route.'.*') || ($route === 'admin.admission-enquiries' && request()->routeIs('admin.admissions.*')) ? 'portal-active' : '' }}">{{ $label }}</a>
                    @endforeach
                @endforeach
            @else
                <p class="sidebar-label">Learning</p>
                <a href="{{ route('student.index') }}" class="{{ request()->routeIs('student.index') ? 'portal-active' : '' }}">Overview</a>
                <a href="{{ route('student.library') }}" class="{{ request()->routeIs('student.library','student.download','student.material') ? 'portal-active' : '' }}">Study Library</a>
                <p class="sidebar-label">My records</p><a href="{{ route('student.certificates') }}" class="{{ request()->routeIs('student.certificates*') ? 'portal-active' : '' }}">My Certificates</a>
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
            <div class="dashboard-top portal-top"><div><button class="portal-menu" type="button" aria-controls="portal-navigation" aria-expanded="false" onclick="this.setAttribute('aria-expanded',document.body.classList.toggle('portal-open'))">☰ Menu</button><span class="portal-breadcrumb">{{ ucfirst(auth()->user()->role) }} portal / @yield('title')</span></div><div class="portal-user"><span class="portal-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }} account</small></span></div></div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="flash error">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </div>
    </div>
<script defer src="{{ asset('js/interface-icons.js').'?v=1' }}"></script></body>
</html>
