<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $fee->receiptNumber() }}</title>
<style>body{font:15px Arial,sans-serif;color:#30252a;margin:30px}main{max-width:680px;margin:auto;border:1px solid #d8cec4;padding:36px}h1{color:#581d29;font-size:28px}h2{font-size:18px}dl{display:grid;grid-template-columns:1fr 2fr;gap:14px}dd{margin:0;overflow-wrap:anywhere}dt{font-weight:bold}button{padding:10px 18px;background:#581d29;color:white;border:0;cursor:pointer}.test{border:2px solid #aa2828;padding:10px;color:#aa2828;font-weight:bold}@media print{button{display:none}body{margin:0}main{border:0}}</style></head><body><main>
@if($fee->is_test)
 <p class="test">TEST RECEIPT — NOT A REAL PAYMENT</p>
@endif
<h1>Sri Acharya Patashala</h1><p>Melukote, Karnataka, India</p><hr><h2>Fee payment acknowledgement</h2>
<dl><dt>Receipt number</dt><dd>{{ $fee->receiptNumber() }}</dd><dt>Fee reference</dt><dd>{{ $fee->number() }}</dd><dt>Student</dt><dd>{{ $fee->student_name }}</dd><dt>Student ID</dt><dd>SAP-{{ str_pad($fee->student_id,5,'0',STR_PAD_LEFT) }}</dd><dt>Programme</dt><dd>{{ $fee->programme_title }}</dd><dt>Description</dt><dd>{{ $fee->label }}</dd><dt>Amount received</dt><dd>₹{{ $fee->amount() }}</dd><dt>Paid on</dt><dd>{{ $fee->paid_at?->format('d M Y') }}</dd><dt>Method</dt><dd>{{ ucfirst(str_replace('_',' ',$fee->payment_method)) }}</dd><dt>Reference</dt><dd>{{ $fee->payment_reference }}</dd></dl>
<p>Computer-generated payment acknowledgement. Not a tax invoice or donation receipt.</p><button onclick="window.print()">Print / Save as PDF</button></main></body></html>
