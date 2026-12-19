@extends('layouts.site')
@section('title',__('site.ui_15'))
@section('content')
<section class="inner-hero phase3-hero"><div class="container"><nav class="page-crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">{{ __('site.ui_0') }}</a><span aria-hidden="true">/</span><span aria-current="page">@yield('title')</span></nav><div class="eyebrow light">{{ __('site.ui_181') }}</div><h1>{{ __('site.ui_182') }} <em>{{ __('site.ui_183') }}</em></h1><p>{{ __('site.ui_184') }}</p></div></section>
<section class="section"><div class="container form-grid"><div><h2>{{ __('site.ui_185') }}</h2><p>{{ __('site.ui_186') }}</p></div><div class="form-card certificate-panel"><form method="get" action="{{ route('certificates.verify') }}"><label>{{ __('site.ui_187') }}<input name="code" required minlength="48" maxlength="48" value="{{ request('code') }}" autocomplete="off"></label><button class="btn btn-maroon">{{ __('site.ui_188') }}</button></form>
@if($searched)
 <div class="verification-result">
 @if(!$certificate)
  <h3>{{ __('site.ui_189') }}</h3><p>{{ __('site.ui_190') }}</p>
 @elseif($certificate->revoked_at)
  <h3>{{ __('site.ui_191') }}</h3><p>{{ $certificate->number() }} is no longer valid.</p>
 @else
  <h3>{{ __('site.ui_192') }}</h3><p>{{ $certificate->number() }}</p><p>Programme: {{ $certificate->programme_title }}</p><p>Issued: {{ $certificate->issued_on->format('d M Y') }}</p><p>{{ __('site.ui_193') }}</p>
 @endif
 </div>
@endif
</div></div></section>
@endsection
