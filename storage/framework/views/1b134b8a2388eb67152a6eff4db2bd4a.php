<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <title><?php echo e($invoice->invoice_number); ?> thermal</title>
    <style>
        body{font-family:"Courier New",monospace;margin:0;background:#eee;color:#000;font-size:12px}.receipt{width:<?php echo e((int)$print['thermal_width']); ?>mm;margin:12px auto;background:#fff;padding:10px}.center{text-align:center}.row{display:flex;justify-content:space-between;gap:8px}.line{border-top:1px dashed #000;margin:8px 0}.logo{max-width:44mm;max-height:22mm}.no-print{text-align:center;margin:10px}@media print{body{background:#fff}.receipt{margin:0;padding:0;width:<?php echo e((int)$print['thermal_width']); ?>mm}.no-print{display:none}@page{size:<?php echo e((int)$print['thermal_width']); ?>mm auto;margin:2mm}}
    </style>
</head>
<body>
<div class="no-print"><button onclick="window.print()">Print thermal</button></div>
<div class="receipt">
    <div class="center">
        <?php if($print['show_logo'] && !empty($print['logo_url'])): ?><img class="logo" src="<?php echo e(asset('storage/'.$print['logo_url'])); ?>" alt="Logo"><br><?php endif; ?>
        <strong><?php echo e($print['brand_name']); ?></strong><br>
        <?php echo e($print['phone']); ?><br><?php echo e($print['address']); ?>

    </div>
    <div class="line"></div>
    <div class="center"><strong>INVOICE</strong><br><?php echo e($invoice->invoice_number); ?></div>
    <div class="line"></div>
    Date: <?php echo e($invoice->issue_date->format('Y-m-d')); ?><br>
    Customer: <?php echo e($invoice->customer?->name); ?><br>
    Ref: <?php echo e($invoice->shipmentOrder?->order_number); ?><br>
    Route: <?php echo e(Str::limit($invoice->shipmentOrder?->destination_location, 28)); ?>

    <div class="line"></div>
    <div class="row"><span>Subtotal</span><span><?php echo e(number_format((float)$invoice->subtotal,2)); ?></span></div>
    <div class="row"><span>Tax</span><span><?php echo e(number_format((float)$invoice->tax_amount,2)); ?></span></div>
    <div class="row"><strong>Total</strong><strong><?php echo e($invoice->currency); ?> <?php echo e(number_format((float)$invoice->total_amount,2)); ?></strong></div>
    <div class="row"><strong>Due</strong><strong><?php echo e(number_format($invoice->balance_due,2)); ?></strong></div>
    <div class="line"></div>
    <div class="center"><?php echo e($print['footer_note']); ?></div>
</div>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\print\invoice-thermal.blade.php ENDPATH**/ ?>