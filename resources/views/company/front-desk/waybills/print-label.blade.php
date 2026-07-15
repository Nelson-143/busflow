<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('frontend/assets/img/favicon.png') }}" />
    <title>Label {{ $waybill->tracking_number }}</title>
    @php
        $barcodeHtml = (new \Picqer\Barcode\BarcodeGeneratorHTML())->getBarcode($waybill->barcode, 'C128', 2, 64);
        $companyName = $waybill->tenant?->name ?? auth()->user()?->tenant?->name ?? 'Transport Company';
    @endphp
    <style>
        body{font-family:Arial,sans-serif;margin:0;background:#f5f5f5;color:#111}.label{width:100mm;min-height:70mm;margin:0 auto;background:#fff;padding:10px;border:1px solid #111}.top{display:flex;justify-content:space-between;gap:8px}.h1{font-size:24px;font-weight:800}.route{font-size:18px;font-weight:700}.barcode-box{text-align:center;border:2px solid #111;padding:8px;margin:10px 0}.barcode-bars{display:inline-block;max-width:100%;overflow:hidden}.barcode-text{font-family:monospace;font-size:16px;letter-spacing:2px;margin-top:6px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}.small{font-size:12px}.bold{font-weight:700}.fragile{border:2px solid #111;padding:4px;text-align:center;font-weight:800}@media print{body{background:#fff}.label{border:0;width:auto}.no-print{display:none}}
    </style>
</head>
<body>
<div class="label">
    <div class="top">
        <div><div class="small">PACKAGE LABEL</div><div class="h1">{{ $companyName }}</div><div class="small">Ref: {{ $waybill->tracking_number }}</div></div>
        <div class="fragile">{{ $waybill->is_fragile ? 'FRAGILE' : 'STANDARD' }}</div>
    </div>
    <div class="barcode-box">
        <div class="barcode-bars">{!! $barcodeHtml !!}</div>
        <div class="barcode-text">{{ $waybill->barcode }}</div>
    </div>
    <div class="route">{{ $waybill->origin_location }} to {{ $waybill->destination_location }}</div>
    <div class="grid" style="margin-top:10px">
        <div><div class="small">Receiver</div><div class="bold">{{ $waybill->consignee_name }}</div><div>{{ $waybill->consignee_phone }}</div></div>
        <div><div class="small">Sender</div><div class="bold">{{ $waybill->shipper_name }}</div><div>{{ $waybill->shipper_phone }}</div></div>
        <div><div class="small">Weight</div><div>{{ number_format((float) $waybill->weight_kg, 2) }} kg · {{ $waybill->pieces }} pcs</div></div>
        <div><div class="small">Dimensions</div><div>{{ $waybill->length_cm ?: '-' }} x {{ $waybill->width_cm ?: '-' }} x {{ $waybill->height_cm ?: '-' }} cm</div></div>
    </div>
    <div class="bold" style="margin-top:8px">{{ $waybill->package_name ?: 'Package' }}</div>
    <div class="small">{{ $waybill->package_description ?: 'No package details' }}</div>
    <div class="small" style="margin-top:8px;text-align:center">Powered by TruckFlow</div>
</div>
<div class="no-print" style="text-align:center;margin-top:12px"><button onclick="window.print()">Print</button></div>
</body>
</html>
