<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('frontend/assets/img/favicon.png') }}" />
    <title>Expense {{ $expense->receipt_number ?: $expense->id }}</title>
    <style>
        body{font-family:"Courier New",monospace;margin:0;background:#eee;color:#000;font-size:12px}.receipt{width:{{ (int)$print['thermal_width'] }}mm;margin:12px auto;background:#fff;padding:10px}.center{text-align:center}.row{display:flex;justify-content:space-between;gap:8px}.line{border-top:1px dashed #000;margin:8px 0}.no-print{text-align:center;margin:10px}@media print{body{background:#fff}.receipt{margin:0;padding:0;width:{{ (int)$print['thermal_width'] }}mm}.no-print{display:none}@page{size:{{ (int)$print['thermal_width'] }}mm auto;margin:2mm}}
    </style>
</head>
<body>
<div class="no-print"><button onclick="window.print()">Print thermal</button></div>
<div class="receipt">
    <div class="center"><strong>{{ $print['brand_name'] }}</strong><br>EXPENSE SLIP</div>
    <div class="line"></div>
    Date: {{ $expense->expense_date->format('Y-m-d') }}<br>
    Driver: {{ $expense->driver?->name }}<br>
    Trip: {{ $expense->trip?->trip_number }}<br>
    Vehicle: {{ $expense->trip?->vehicle?->registration_number }}<br>
    Category: {{ ucfirst($expense->category) }}<br>
    Receipt: {{ $expense->receipt_number ?: 'N/A' }}
    <div class="line"></div>
    <div>{{ $expense->description }}</div>
    <div class="line"></div>
    <div class="row"><strong>Amount</strong><strong>{{ $expense->currency }} {{ number_format((float)$expense->amount,2) }}</strong></div>
    <div class="row"><span>Status</span><span>{{ strtoupper($expense->status) }}</span></div>
    <div class="row"><span>Approved by</span><span>{{ $expense->approvedBy?->name ?: 'Pending' }}</span></div>
    <div class="line"></div>
    <div class="center">{{ $print['footer_note'] }}</div>
</div>
</body>
</html>
