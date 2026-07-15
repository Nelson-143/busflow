<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <title>Label <?php echo e($waybill->tracking_number); ?></title>
    <?php
        $barcodeHtml = (new \Picqer\Barcode\BarcodeGeneratorHTML())->getBarcode($waybill->barcode, 'C128', 2, 64);
        $companyName = $waybill->tenant?->name ?? auth()->user()?->tenant?->name ?? 'Transport Company';
    ?>
    <style>
        body{font-family:Arial,sans-serif;margin:0;background:#f5f5f5;color:#111}.label{width:100mm;min-height:70mm;margin:0 auto;background:#fff;padding:10px;border:1px solid #111}.top{display:flex;justify-content:space-between;gap:8px}.h1{font-size:24px;font-weight:800}.route{font-size:18px;font-weight:700}.barcode-box{text-align:center;border:2px solid #111;padding:8px;margin:10px 0}.barcode-bars{display:inline-block;max-width:100%;overflow:hidden}.barcode-text{font-family:monospace;font-size:16px;letter-spacing:2px;margin-top:6px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}.small{font-size:12px}.bold{font-weight:700}.fragile{border:2px solid #111;padding:4px;text-align:center;font-weight:800}@media print{body{background:#fff}.label{border:0;width:auto}.no-print{display:none}}
    </style>
</head>
<body>
<div class="label">
    <div class="top">
        <div><div class="small">PACKAGE LABEL</div><div class="h1"><?php echo e($companyName); ?></div><div class="small">Ref: <?php echo e($waybill->tracking_number); ?></div></div>
        <div class="fragile"><?php echo e($waybill->is_fragile ? 'FRAGILE' : 'STANDARD'); ?></div>
    </div>
    <div class="barcode-box">
        <div class="barcode-bars"><?php echo $barcodeHtml; ?></div>
        <div class="barcode-text"><?php echo e($waybill->barcode); ?></div>
    </div>
    <div class="route"><?php echo e($waybill->origin_location); ?> to <?php echo e($waybill->destination_location); ?></div>
    <div class="grid" style="margin-top:10px">
        <div><div class="small">Receiver</div><div class="bold"><?php echo e($waybill->consignee_name); ?></div><div><?php echo e($waybill->consignee_phone); ?></div></div>
        <div><div class="small">Sender</div><div class="bold"><?php echo e($waybill->shipper_name); ?></div><div><?php echo e($waybill->shipper_phone); ?></div></div>
        <div><div class="small">Weight</div><div><?php echo e(number_format((float) $waybill->weight_kg, 2)); ?> kg · <?php echo e($waybill->pieces); ?> pcs</div></div>
        <div><div class="small">Dimensions</div><div><?php echo e($waybill->length_cm ?: '-'); ?> x <?php echo e($waybill->width_cm ?: '-'); ?> x <?php echo e($waybill->height_cm ?: '-'); ?> cm</div></div>
    </div>
    <div class="bold" style="margin-top:8px"><?php echo e($waybill->package_name ?: 'Package'); ?></div>
    <div class="small"><?php echo e($waybill->package_description ?: 'No package details'); ?></div>
    <div class="small" style="margin-top:8px;text-align:center">Powered by TruckFlow</div>
</div>
<div class="no-print" style="text-align:center;margin-top:12px"><button onclick="window.print()">Print</button></div>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\waybills\print-label.blade.php ENDPATH**/ ?>