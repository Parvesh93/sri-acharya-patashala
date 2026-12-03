@extends('layouts.dashboard')
@section('title','Payment Gateway Settings')
@section('content')
<div class="eyebrow">ADMINISTRATION</div>
<h1 class="dash-title">Payment gateway settings</h1>
<p class="muted">Configure Razorpay securely. This release accepts test keys only.</p>
<div class="dash-panels">
 <form class="form-card" method="post" action="{{ route('admin.settings.payments.update') }}" autocomplete="off">
  @csrf
  @method('PUT')
  <h3>Razorpay</h3>
  <p class="muted">Mode: Test · {{ $enabled ? 'Enabled' : 'Disabled' }}</p>
  <label>Checkout status<select name="enabled">
   <option value="0" @selected(!old('enabled',$enabled))>Disabled</option>
   <option value="1" @selected(old('enabled',$enabled))>Enabled (test)</option>
  </select></label>
  <label>Test Key ID<input name="key_id" value="{{ old('key_id',$key) }}" placeholder="rzp_test_..." maxlength="100"></label>
  <label>API Key Secret<input name="gateway_secret" type="password" autocomplete="new-password" maxlength="255" placeholder="{{ $hasSecret ? 'Stored securely — leave blank to retain' : 'Enter test secret' }}"></label>
  <label>Confirm your administrator password<input name="current_password" type="password" autocomplete="current-password" required></label>
  <button class="btn btn-maroon">Verify and save settings</button>
 </form>
 <section class="panel">
  <h3>Connection and security</h3>
  <p>API secret: {{ $hasSecret ? 'Configured (hidden)' : 'Not configured' }}</p>
  <p>Live payments are disabled. Test payments must use dedicated test students and fee demands.</p>
  @if($pendingOrders)
   <p>Outstanding gateway orders exist. Reconcile these before changing credentials. Disabling checkout does not prevent reconciliation.</p>
  @endif
  <p>Get test credentials from the Razorpay dashboard under API Keys. The connection is verified before enabling checkout.</p>
  <a class="mini-link" href="{{ route('admin.fees') }}">Return to fee management ↗</a>
 </section>
</div>
@endsection
