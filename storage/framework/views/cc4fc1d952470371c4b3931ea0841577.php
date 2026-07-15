<?php
    $title = $document === 'proforma' ? 'Proforma Invoice' : 'Quotation';
    $charges = $shipment->quote_charge_lines;
    $transportRate = (float) ($shipment->quote_breakdown['transport_rate'] ?? $shipment->quoted_amount ?? 0);
    $tax = (float) ($shipment->quote_breakdown['tax_amount'] ?? 0);
    $subtotal = $transportRate + collect($charges)->sum('amount');
    $total = $subtotal + $tax;
    $trackingUrl = route('tracking.form', ['identifier' => $shipment->order_number]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo e($title); ?> <?php echo e($shipment->order_number); ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link href="<?php echo e(asset('static/icon.png')); ?>" rel="icon" /> -->
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('assets/invoice/css/bootstrap.min.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --accent: <?php echo e($print['accent_color'] ?? '#206bc4'); ?>; --line: #d9e2ef; --muted: #667085; --ink: #182433; }
        body { margin: 0; background: #eef2f7; color: var(--ink); font-family: Poppins, Arial, sans-serif; font-size: 13px; }
        .sheet { max-width: 920px; min-height: 1120px; margin: 24px auto; background: #fff; padding: 38px; box-shadow: 0 18px 45px rgba(15,23,42,.14); border-radius: 8px; }
        .top { display: flex; justify-content: space-between; gap: 24px; padding-bottom: 22px; border-bottom: 4px solid var(--accent); }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand img { width: 66px; height: 66px; object-fit: contain; border-radius: 50%; border: 1px solid var(--line); padding: 6px; }
        .brand h1, .doc h2 { margin: 0; line-height: 1.1; }
        .brand h1 { font-size: 25px; }
        .doc { text-align: right; }
        .doc h2 { font-size: 30px; }
        .muted { color: var(--muted); }
        .pill { display: inline-block; margin-top: 9px; padding: 6px 11px; border-radius: 99px; background: rgba(32,107,196,.10); color: var(--accent); font-weight: 700; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-top: 24px; }
        .panel { border: 1px solid var(--line); border-radius: 8px; padding: 16px; }
        .panel h3 { margin: 0 0 8px; font-size: 12px; color: var(--muted); text-transform: uppercase; }
        .panel p { margin: 0; line-height: 1.7; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th { background: #f5f7fb; color: var(--muted); text-transform: uppercase; font-size: 11px; }
        th, td { border: 1px solid var(--line); padding: 12px; vertical-align: top; }
        .text-end { text-align: right; }
        .terms { margin-top: 24px; padding: 16px; border-left: 4px solid var(--accent); background: #f8fafc; line-height: 1.7; }
        .actions { display: flex; justify-content: center; gap: 10px; margin: 0 auto 24px; max-width: 920px; }
        @media print { body { background: #fff; } .sheet { margin: 0; box-shadow: none; border-radius: 0; max-width: none; } .actions { display: none; } }
    </style>
</head>
<body>
<div class="sheet">
    <div class="top">
        <div class="brand">
            <?php if(($print['show_logo'] ?? false) && !empty($print['logo_url'])): ?>
                <img src="<?php echo e(asset('storage/'.$print['logo_url'])); ?>" alt="<?php echo e($print['brand_name']); ?>">
            <?php endif; ?>
            <div>
                <h1><?php echo e($print['brand_name']); ?></h1>
                <div class="muted"><?php echo e($print['phone']); ?> | <?php echo e($print['email']); ?><br><?php echo e($print['address']); ?></div>
                <?php if(!empty($print['tax_id'])): ?><div class="muted">TIN: <?php echo e($print['tax_id']); ?></div><?php endif; ?>
            </div>
        </div>
        <div class="doc">
            <h2><?php echo e($title); ?></h2>
            <div class="pill"><?php echo e($shipment->order_number); ?></div>
            <div class="muted mt-2">Date: <?php echo e(now()->format('M d, Y')); ?></div>
            <?php if($shipment->quote_expires_at): ?><div class="muted">Valid until: <?php echo e($shipment->quote_expires_at->format('M d, Y')); ?></div><?php endif; ?>
        </div>
    </div>

    <div class="grid">
        <div class="panel">
            <h3>Customer</h3>
            <p><?php echo e($shipment->customer?->name); ?><br><?php echo e($shipment->customer?->phone); ?><br><?php echo e($shipment->customer?->email); ?><br><?php echo e($shipment->customer?->address); ?></p>
        </div>
        <div class="panel">
            <h3>Shipment</h3>
            <p>Route: <?php echo e($shipment->origin_location); ?> to <?php echo e($shipment->destination_location); ?><br>Goods: <?php echo e(ucfirst($shipment->cargo_type)); ?><br>Measure: <?php echo e($shipment->measurement_label); ?><br>Load: <?php echo e(str_replace('_', ' ', $shipment->container_type ?: 'Not set')); ?></p>
        </div>
    </div>

    <table>
        <thead><tr><th>Charge</th><th>Notes</th><th class="text-end">Amount</th></tr></thead>
        <tbody>
            <tr>
                <td>Transportation rate</td>
                <td><?php echo e($shipment->origin_location); ?> to <?php echo e($shipment->destination_location); ?></td>
                <td class="text-end"><?php echo e($shipment->currency); ?> <?php echo e(number_format($transportRate, 2)); ?></td>
            </tr>
            <?php $__currentLoopData = $charges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $charge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($charge['label']); ?></td>
                    <td>Additional service charge</td>
                    <td class="text-end"><?php echo e($shipment->currency); ?> <?php echo e(number_format((float) $charge['amount'], 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr><td colspan="2" class="text-end"><strong>Subtotal</strong></td><td class="text-end"><strong><?php echo e($shipment->currency); ?> <?php echo e(number_format($subtotal, 2)); ?></strong></td></tr>
            <tr><td colspan="2" class="text-end"><strong>Tax</strong></td><td class="text-end"><strong><?php echo e($shipment->currency); ?> <?php echo e(number_format($tax, 2)); ?></strong></td></tr>
            <tr><td colspan="2" class="text-end"><strong>Total</strong></td><td class="text-end"><strong><?php echo e($shipment->currency); ?> <?php echo e(number_format($total, 2)); ?></strong></td></tr>
        </tbody>
    </table>

    <div class="terms">
        <strong>Notes and terms</strong><br>
        <?php echo e($shipment->quote_notes ?: ($print['invoice_terms'] ?? 'This quote is valid within the stated period and becomes invoiceable once accepted.')); ?>

    </div>

    <div class="terms">
        <strong>Public tracking</strong><br>
        Tracking number: <?php echo e($shipment->order_number); ?><br>
        Track online: <?php echo e($trackingUrl); ?><br>
        Use the customer phone number on this booking to receive the verification code. Portal access is not required.
    </div>
</div>
<div class="actions">
    <a href="<?php echo e(route('dispatcher.shipments.show', $shipment)); ?>" class="btn btn-lg btn-primary">Back</a>
    <button class="btn btn-lg btn-outline-primary" type="button" onclick="window.print()">Print / save PDF</button>
</div>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\shipments\quote-print.blade.php ENDPATH**/ ?>