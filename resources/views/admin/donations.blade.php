@extends('layouts.dashboard')
@section('title','Donations')
@section('content')
<div class="eyebrow">DONOR MANAGEMENT</div><h1 class="dash-title">Donations</h1>
<div class="stat-grid"><article class="stat-card"><strong>₹{{ number_format($total/100,2) }}</strong><span>Actual recorded donations</span></article><article class="stat-card"><strong>₹{{ number_format($test/100,2) }}</strong><span>Test donations</span></article><article class="stat-card"><strong>{{ $pending }}</strong><span>Pending orders</span></article></div>
<div class="dash-panels">
 <form class="form-card" method="post" action="{{ route('admin.donations.offline') }}">
  @csrf
  <h3>Record received donation</h3>
  <label>Donor name<input name="donor_name" required maxlength="150"></label><label>Email<input name="email" type="email"></label><label>Phone<input name="phone" maxlength="30"></label>
  <label>Purpose<select name="donation_purpose_id" required>
   @foreach($purposes->where('is_active',true) as $purpose)
    <option value="{{ $purpose->id }}">{{ $purpose->title }}</option>
   @endforeach
  </select></label>
  <label>Amount (₹)<input name="amount" type="number" min="1" max="999999.99" step=".01" required></label>
  <label>Method<select name="method"><option value="cash">Cash</option><option value="bank_transfer">Bank transfer</option><option value="upi">UPI</option><option value="cheque">Cleared cheque</option></select></label>
  <label>Payment reference / voucher<input name="reference" required maxlength="150"></label>
  <button class="btn btn-maroon">Confirm funds received</button>
 </form>
 <section class="panel"><h3>Donation ledger</h3>
  <form class="student-filters" method="get"><input name="q" value="{{ request('q') }}" placeholder="Search donor or email"><select name="status"><option value="">All statuses</option><option value="pending" @selected(request('status')==='pending')>Pending</option><option value="paid" @selected(request('status')==='paid')>Paid</option></select><button class="btn btn-maroon">Filter</button></form>
  @forelse($donations as $donation)
   <div class="fee-entry"><strong>{{ $donation->donor_name }} · ₹{{ $donation->amount() }}</strong><p>{{ $donation->number() }} · {{ $donation->purpose_title }} · {{ ucfirst($donation->status) }}{{ $donation->is_test?' · TEST':'' }}</p><p class="muted">{{ $donation->email }} {{ $donation->phone }}</p>
   @if($donation->status==='paid')
    <a class="mini-link" href="{{ route('admin.donations.receipt',$donation) }}">View acknowledgement ↗</a>
   @else
    <form method="post" action="{{ route('admin.donations.reconcile',$donation) }}">
     @csrf
     <button class="btn btn-outline">Check payment</button>
    </form>
   @endif
   </div>
  @empty
   <p>No donations recorded yet.</p>
  @endforelse
  <div class="student-pagination">
   @if($donations->previousPageUrl())
    <a href="{{ $donations->previousPageUrl() }}">← Previous</a>
   @endif
   <span>Page {{ $donations->currentPage() }} of {{ $donations->lastPage() }}</span>
   @if($donations->nextPageUrl())
    <a href="{{ $donations->nextPageUrl() }}">Next →</a>
   @endif
  </div>
 </section>
</div>
<h2 style="margin-top:30px">Donation purposes</h2>
<div class="programme-grid">
 <form class="form-card" method="post" action="{{ route('admin.donations.purposes') }}">
  @csrf
  <h3>Add purpose</h3><label>Title<input name="title" required maxlength="150"></label><label>Description<textarea name="description" maxlength="1000"></textarea></label><button class="btn btn-maroon">Add purpose</button>
 </form>
 @foreach($purposes as $purpose)
  <form class="form-card" method="post" action="{{ route('admin.donations.purposes.update',$purpose) }}">
   @csrf
   @method('PUT')
   <label>Title<input name="title" value="{{ $purpose->title }}" required maxlength="150"></label><label>Description<textarea name="description" maxlength="1000">{{ $purpose->description }}</textarea></label><label>Status<select name="is_active"><option value="1" @selected($purpose->is_active)>Active</option><option value="0" @selected(!$purpose->is_active)>Inactive</option></select></label><button class="btn btn-maroon">Save purpose</button>
  </form>
 @endforeach
</div>
@endsection
