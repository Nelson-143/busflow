<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('frontend/assets/img/favicon.png') }}" />
    <title>{{ $invoice->invoice_number }} thermal</title>
    <style>
        body{font-family:"Courier New",monospace;margin:0;background:#eee;color:#000;font-size:12px}.receipt{width:{{ (int)$print['thermal_width'] }}mm;margin:12px auto;background:#fff;padding:10px}.center{text-align:center}.row{display:flex;justify-content:space-between;gap:8px}.line{border-top:1px dashed #000;margin:8px 0}.logo{max-width:44mm;max-height:22mm}.no-print{text-align:center;margin:10px}@media print{body{background:#fff}.receipt{margin:0;padding:0;width:{{ (int)$print['thermal_width'] }}mm}.no-print{display:none}@page{size:{{ (int)$print['thermal_width'] }}mm auto;margin:2mm}}
    </style>
</head>
<body>
<div class="no-print"><button onclick="window.print()">Print thermal</button></div>
<div class="receipt">
    <div class="center">
        @if($print['show_logo'] && !empty($print['logo_url']))<img class="logo" src="{{ asset('storage/'.$print['logo_url']) }}" alt="Logo"><br>@endif
        <strong>{{ $print['brand_name'] }}</strong><br>
        {{ $print['phone'] }}<br>{{ $print['address'] }}
    </div>
    <div class="line"></div>
    <div class="center"><strong>INVOICE</strong><br>{{ $invoice->invoice_number }}</div>
    <div class="line"></div>
    Date: {{ $invoice->issue_date->format('Y-m-d') }}<br>
    Customer: {{ $invoice->customer?->name }}<br>
    Ref: {{ $invoice->shipmentOrder?->order_number }}<br>
    Route: {{ Str::limit($invoice->shipmentOrder?->destination_location, 28) }}
    <div class="line"></div>
    <div class="row"><span>Subtotal</span><span>{{ number_format((float)$invoice->subtotal,2) }}</span></div>
    <div class="row"><span>Tax</span><span>{{ number_format((float)$invoice->tax_amount,2) }}</span></div>
    <div class="row"><strong>Total</strong><strong>{{ $invoice->currency }} {{ number_format((float)$invoice->total_amount,2) }}</strong></div>
    <div class="row"><strong>Due</strong><strong>{{ number_format($invoice->balance_due,2) }}</strong></div>
    <div class="line"></div>
    <div class="center">{{ $print['footer_note'] }}</div>
</div>
</body>
</html>
