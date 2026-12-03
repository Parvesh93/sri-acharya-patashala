@extends('layouts.dashboard')
@section('title','Fee Management')
@section('content')
<div class="eyebrow">FINANCE</div><h1 class="dash-title">Fee management</h1>
<p class="muted">Configure default fees and issue individual fee demands. No charges are created automatically.</p>
<div class="stat-grid">
 <article class="stat-card"><strong>₹{{ number_format($due/100,2) }}</strong><span>Outstanding</span></article>
 <article class="stat-card"><strong>₹{{ number_format($paid/100,2) }}</strong><span>Actual recorded collections</span></article>
 <article class="stat-card"><strong>₹{{ number_format($testPaid/100,2) }}</strong><span>Test payments (not revenue)</span></article>
</div>
<div class="programme-grid">
 @foreach($programmes as $programme)
 <form class="form-card" method="post" action="{{ route('admin.fees.configure',$programme) }}">
  @csrf
  @method('PUT')
  <h3>{{ $programme->title }}</h3>
  <label>Default fee (₹)<input name="amount" type="number" min="0" max="9999999.99" step=".01" required value="{{ number_format($programme->fee_paise/100,2,'.','') }}"></label>
  <button class="btn btn-maroon">Save default</button>
 </form>
 @endforeach
</div>
<div class="dash-panels">
 <form class="form-card" method="post" action="{{ route('admin.fees.issue') }}">
  @csrf
  <h3>Issue fee demand</h3>
  <label>Student<select name="student_id" required><option value="">Select student</option>
   @foreach($students as $student)
    <option value="{{ $student->id }}" @selected(old('student_id')==$student->id)>{{ $student->name }} · {{ $student->programme->title }} (SAP-{{ $student->id }})</option>
   @endforeach
  </select></label>
  <label>Fee description / period<input name="label" required maxlength="150" placeholder="e.g. Academic year 2027–28" value="{{ old('label') }}"></label>
  <label>Override amount (₹, optional)<input type="number" min="1" step=".01" name="amount" value="{{ old('amount') }}"></label>
  <label>Due date<input type="date" name="due_date" value="{{ old('due_date') }}"></label>
  <button class="btn btn-maroon">Issue demand</button>
 </form>
 <div class="panel"><h3>Fee ledger</h3>
  <form class="student-filters" method="get"><input name="q" placeholder="Search student or fee" value="{{ request('q') }}"><select name="status"><option value="">All statuses</option><option value="due" @selected(request('status')==='due')>Due</option><option value="paid" @selected(request('status')==='paid')>Paid</option></select><button class="btn btn-maroon">Filter</button></form>
  @forelse($fees as $fee)
   <div class="fee-entry">
    <strong>{{ $fee->student_name }} · ₹{{ $fee->amount() }}</strong>
    <p class="muted">{{ $fee->number() }} · {{ $fee->label }} · {{ $fee->programme_title }} · {{ ucfirst($fee->status) }}{{ $fee->is_test?' · TEST':'' }}</p>
    @if($fee->status==='paid')
     <a class="mini-link" href="{{ route('admin.fees.receipt',$fee) }}">View receipt ↗</a>
    @elseif($fee->gateway_order_id)
     <form method="post" action="{{ route('admin.fees.reconcile',$fee) }}">
      @csrf
      <button class="btn btn-outline">Check online payment</button>
     </form>
    @else
     <details><summary>Record offline payment</summary>
      <form class="form-card" method="post" action="{{ route('admin.fees.offline',$fee) }}">
       @csrf
       <label>Method<select name="method"><option value="cash">Cash</option><option value="bank_transfer">Bank transfer</option><option value="upi">UPI</option><option value="cheque">Cleared cheque</option></select></label>
       <label>Reference / cash voucher<input name="reference" required maxlength="150"></label>
       <button class="btn btn-maroon">Confirm full payment received</button>
      </form>
     </details>
    @endif
   </div>
  @empty
   <p>No fee demands yet.</p>
  @endforelse
  <div class="student-pagination">
   @if($fees->previousPageUrl())
    <a href="{{ $fees->previousPageUrl() }}">← Previous</a>
   @endif
   <span>Page {{ $fees->currentPage() }} of {{ $fees->lastPage() }}</span>
   @if($fees->nextPageUrl())
    <a href="{{ $fees->nextPageUrl() }}">Next →</a>
   @endif
  </div>
 </div>
</div>
@endsection
