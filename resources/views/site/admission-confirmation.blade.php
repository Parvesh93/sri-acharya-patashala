@extends('layouts.site')
@section('title',__('site.admission_confirmation'))
@section('content')
<section class="section"><div class="container"><article class="form-card admission-confirmation">
@if(session('admission_submitted'))
<div class="confirmation-mark" aria-hidden="true">✓</div><h1>{{ __('site.admission_confirmation') }}</h1><p>{{ __('site.admission_received') }}</p>
@else
<h1>{{ __('site.ui_3') }}</h1><p>{{ __('site.ui_123') }}</p>
@endif
<a class="btn btn-maroon" href="{{ route('home') }}">{{ __('site.ui_0') }}</a> <a class="btn btn-outline" href="{{ route('contact') }}">{{ __('site.ui_5') }}</a>
</article></div></section>
@endsection
