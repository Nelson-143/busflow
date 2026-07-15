<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('frontend/assets/img/favicon.png') }}" />
    <title>Receipt {{ $waybill->tracking_number }}</title>
    <style>
        body{font-family:Arial,sans-serif;color:#111;margin:0;background:#f5f5f5}.sheet{width:80mm;margin:0 auto;background:#fff;padding:12px}.center{text-align:center}.line{border-top:1px dashed #999;margin:10px 0}.row{display:flex;justify-content:space-between;gap:8px;margin:4px 0}.small{font-size:11px}.bold{font-weight:700}.barcode{font-family:monospace;font-size:18px;letter-spacing:2px;border:1px solid #111;padding:8px;margin:8px 0}@media print{body{background:#fff}.sheet{width:auto;margin:0}.no-print{display:none}}
    </style>
</head>
<body>
@php
    $companyName = $waybill->tenant?->name ?? auth()->user()?->tenant?->name ?? 'Transport Company';
@endphp
<div class="sheet">
    <div class="center bold">{{ strtoupper($companyName) }}</div>
    <div class="center small">Cargo receipt</div>
    <div class="center small">{{ $waybill->created_at->format('M d, Y H:i') }}</div>
    <div class="line"></div>
    <div class="center barcode">{{ $waybill->barcode }}</div>
    <div class="center bold">{{ $waybill->tracking_number }}</div>
    <div class="line"></div>
    <div class="row"><span>From</span><span class="bold">{{ $waybill->shipper_name }}</span></div>
    <div class="row small"><span>Phone</span><span>{{ $waybill->shipper_phone }}</span></div>
    <div class="row"><span>To</span><span class="bold">{{ $waybill->consignee_name }}</span></div>
    <div class="row small"><span>Phone</span><span>{{ $waybill->consignee_phone }}</span></div>
    <div class="line"></div>
    <div class="row"><span>Route</span><span>{{ $waybill->origin_location }} to {{ $waybill->destination_location }}</span></div>
    <div class="row"><span>Service</span><span>{{ ucwords(str_replace('_', ' ', $waybill->service_type)) }}</span></div>
    <div class="row"><span>Weight</span><span>{{ number_format((float) $waybill->weight_kg, 2) }} kg</span></div>
    <div class="row"><span>Pieces</span><span>{{ $waybill->pieces }}</span></div>
    <div class="row"><span>Package</span><span class="bold">{{ $waybill->package_name ?: 'Package' }}</span></div>
    <div class="row"><span>Package value</span><span>{{ $waybill->currency }} {{ number_format((float) $waybill->declared_value) }}</span></div>
    <div class="row"><span>Fragile</span><span>{{ $waybill->is_fragile ? 'Yes' : 'No' }}</span></div>
    <div class="row"><span>Transport fee</span><span class="bold">{{ $waybill->currency }} {{ number_format((float) $waybill->amount) }}</span></div>
    <div class="row"><span>Paid via</span><span>{{ str_replace('_', ' ', $waybill->payment_method) }}</span></div>
    <div class="line"></div>
    <div class="small center">Track: {{ route('tracking.form', ['identifier' => $waybill->tracking_number]) }}</div>
    <div class="small center">Keep this receipt until delivery is confirmed.</div>
    <div class="small center">Powered by TruckFlow</div>
</div>
<div class="center no-print" style="margin-top:12px"><button onclick="window.print()">Print</button></div>
</body>
</html>
