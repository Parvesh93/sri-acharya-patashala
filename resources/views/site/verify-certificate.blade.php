@extends('layouts.site')
@section('title','Verify Certificate')
@section('content')
<section class="inner-hero"><div class="container"><div class="eyebrow light">ACADEMIC RECORDS</div><h1>Verify a <em>certificate.</em></h1><p>Check the current status of a certificate issued by Sri Acharya Patashala.</p></div></section>
<section class="section"><div class="container form-grid"><div><h2>Certificate verification</h2><p>Enter the unique verification code printed on the certificate. For privacy, this page does not disclose student names or contact details.</p></div><div class="form-card"><form method="get" action="{{ route('certificates.verify') }}"><label>Verification code<input name="code" required minlength="48" maxlength="48" value="{{ request('code') }}" autocomplete="off"></label><button class="btn btn-maroon">Verify certificate</button></form>
@if($searched)
 <div class="verification-result">
 @if(!$certificate)
  <h3>Certificate not found</h3><p>Check the code and try again.</p>
 @elseif($certificate->revoked_at)
  <h3>Certificate revoked</h3><p>{{ $certificate->number() }} is no longer valid.</p>
 @else
  <h3>Valid issued certificate</h3><p>{{ $certificate->number() }}</p><p>Programme: {{ $certificate->programme_title }}</p><p>Issued: {{ $certificate->issued_on->format('d M Y') }}</p><p>Contact the institution to confirm the recipient's identity.</p>
 @endif
 </div>
@endif
</div></div></section>
@endsection
