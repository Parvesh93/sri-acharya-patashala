@extends('layouts.site')
@section('title','Sign in')
@section('content')
<section class="section alt"><div class="container login-area"><div class="eyebrow">SECURE ACCESS</div><h1>Welcome <em>back.</em></h1><p>Sign in to access your Patashala dashboard.</p><form method="post" action="{{ route('login.submit') }}" class="form-card">@csrf<label>Email address<input name="email" type="email" required value="{{ old('email') }}" autocomplete="username"></label><label>Password<input name="password" type="password" required autocomplete="current-password"></label><button type="submit" class="btn btn-maroon">Sign in ↗</button></form><p class="muted small">Access is created by the institution. Please contact the Patashala team if you need an account.</p></div></section>
@endsection
