<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <title>Receipt <?php echo e($waybill->tracking_number); ?></title>
    <style>
        body{font-family:Arial,sans-serif;color:#111;margin:0;background:#f5f5f5}.sheet{width:80mm;margin:0 auto;background:#fff;padding:12px}.center{text-align:center}.line{border-top:1px dashed #999;margin:10px 0}.row{display:flex;justify-content:space-between;gap:8px;margin:4px 0}.small{font-size:11px}.bold{font-weight:700}.barcode{font-family:monospace;font-size:18px;letter-spacing:2px;border:1px solid #111;padding:8px;margin:8px 0}@media print{body{background:#fff}.sheet{width:auto;margin:0}.no-print{display:none}}
    </style>
</head>
<body>
<?php
    $companyName = $waybill->tenant?->name ?? auth()->user()?->tenant?->name ?? 'Transport Company';
?>
<div class="sheet">
    <div class="center bold"><?php echo e(strtoupper($companyName)); ?></div>
    <div class="center small">Cargo receipt</div>
    <div class="center small"><?php echo e($waybill->created_at->format('M d, Y H:i')); ?></div>
    <div class="line"></div>
    <div class="center barcode"><?php echo e($waybill->barcode); ?></div>
    <div class="center bold"><?php echo e($waybill->tracking_number); ?></div>
    <div class="line"></div>
    <div class="row"><span>From</span><span class="bold"><?php echo e($waybill->shipper_name); ?></span></div>
    <div class="row small"><span>Phone</span><span><?php echo e($waybill->shipper_phone); ?></span></div>
    <div class="row"><span>To</span><span class="bold"><?php echo e($waybill->consignee_name); ?></span></div>
    <div class="row small"><span>Phone</span><span><?php echo e($waybill->consignee_phone); ?></span></div>
    <div class="line"></div>
    <div class="row"><span>Route</span><span><?php echo e($waybill->origin_location); ?> to <?php echo e($waybill->destination_location); ?></span></div>
    <div class="row"><span>Service</span><span><?php echo e(ucwords(str_replace('_', ' ', $waybill->service_type))); ?></span></div>
    <div class="row"><span>Weight</span><span><?php echo e(number_format((float) $waybill->weight_kg, 2)); ?> kg</span></div>
    <div class="row"><span>Pieces</span><span><?php echo e($waybill->pieces); ?></span></div>
    <div class="row"><span>Package</span><span class="bold"><?php echo e($waybill->package_name ?: 'Package'); ?></span></div>
    <div class="row"><span>Package value</span><span><?php echo e($waybill->currency); ?> <?php echo e(number_format((float) $waybill->declared_value)); ?></span></div>
    <div class="row"><span>Fragile</span><span><?php echo e($waybill->is_fragile ? 'Yes' : 'No'); ?></span></div>
    <div class="row"><span>Transport fee</span><span class="bold"><?php echo e($waybill->currency); ?> <?php echo e(number_format((float) $waybill->amount)); ?></span></div>
    <div class="row"><span>Paid via</span><span><?php echo e(str_replace('_', ' ', $waybill->payment_method)); ?></span></div>
    <div class="line"></div>
    <div class="small center">Track: <?php echo e(route('tracking.form', ['identifier' => $waybill->tracking_number])); ?></div>
    <div class="small center">Keep this receipt until delivery is confirmed.</div>
    <div class="small center">Powered by TruckFlow</div>
</div>
<div class="center no-print" style="margin-top:12px"><button onclick="window.print()">Print</button></div>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\waybills\print-receipt.blade.php ENDPATH**/ ?>