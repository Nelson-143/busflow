<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <title>Expense <?php echo e($expense->receipt_number ?: $expense->id); ?></title>
    <style>
        body{font-family:"Courier New",monospace;margin:0;background:#eee;color:#000;font-size:12px}.receipt{width:<?php echo e((int)$print['thermal_width']); ?>mm;margin:12px auto;background:#fff;padding:10px}.center{text-align:center}.row{display:flex;justify-content:space-between;gap:8px}.line{border-top:1px dashed #000;margin:8px 0}.no-print{text-align:center;margin:10px}@media print{body{background:#fff}.receipt{margin:0;padding:0;width:<?php echo e((int)$print['thermal_width']); ?>mm}.no-print{display:none}@page{size:<?php echo e((int)$print['thermal_width']); ?>mm auto;margin:2mm}}
    </style>
</head>
<body>
<div class="no-print"><button onclick="window.print()">Print thermal</button></div>
<div class="receipt">
    <div class="center"><strong><?php echo e($print['brand_name']); ?></strong><br>EXPENSE SLIP</div>
    <div class="line"></div>
    Date: <?php echo e($expense->expense_date->format('Y-m-d')); ?><br>
    Driver: <?php echo e($expense->driver?->name); ?><br>
    Trip: <?php echo e($expense->trip?->trip_number); ?><br>
    Vehicle: <?php echo e($expense->trip?->vehicle?->registration_number); ?><br>
    Category: <?php echo e(ucfirst($expense->category)); ?><br>
    Receipt: <?php echo e($expense->receipt_number ?: 'N/A'); ?>

    <div class="line"></div>
    <div><?php echo e($expense->description); ?></div>
    <div class="line"></div>
    <div class="row"><strong>Amount</strong><strong><?php echo e($expense->currency); ?> <?php echo e(number_format((float)$expense->amount,2)); ?></strong></div>
    <div class="row"><span>Status</span><span><?php echo e(strtoupper($expense->status)); ?></span></div>
    <div class="row"><span>Approved by</span><span><?php echo e($expense->approvedBy?->name ?: 'Pending'); ?></span></div>
    <div class="line"></div>
    <div class="center"><?php echo e($print['footer_note']); ?></div>
</div>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\print\expense-thermal.blade.php ENDPATH**/ ?>