<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <title>GRN <?php echo e($waybill->tracking_number); ?></title>
    <style>
        :root { --accent: <?php echo e($print['accent_color'] ?? '#7ed957'); ?>; --ink: #111827; --muted: #667085; --line: #d9dee7; --soft: #f6f8fb; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #e8edf5; color: var(--ink); font-family: Arial, Helvetica, sans-serif; }
        .actions { display: flex; justify-content: center; gap: 10px; margin: 14px; }
        .actions button { border: 0; border-radius: 6px; padding: 10px 18px; background: var(--accent); color: #111; font-weight: 700; cursor: pointer; }
        .sheet { width: 210mm; min-height: 297mm; margin: 14px auto; background: #fff; padding: 16mm; box-shadow: 0 20px 70px rgba(15, 23, 42, .16); }
        .topline { height: 6px; background: var(--accent); border-radius: 999px; margin-bottom: 18px; }
        .header { display: grid; grid-template-columns: 1.35fr .9fr; gap: 24px; align-items: start; }
        .brand-row { display: flex; gap: 14px; align-items: center; }
        .logo { width: 76px; height: 76px; border-radius: 50%; object-fit: cover; border: 1px solid var(--line); background: #fff; }
        .brand { font-size: 27px; line-height: 1.1; font-weight: 800; margin: 0 0 6px; }
        .muted { color: var(--muted); }
        .small { font-size: 12px; }
        .doc-card { border: 1px solid var(--line); border-radius: 10px; padding: 14px; background: linear-gradient(180deg, #fff, var(--soft)); }
        .doc-title { margin: 0; font-size: 27px; line-height: 1.1; font-weight: 800; text-align: right; }
        .status { display: inline-block; border-radius: 999px; padding: 6px 10px; background: rgba(126, 217, 87, .18); color: #1f5f12; font-size: 12px; font-weight: 800; text-transform: uppercase; }
        .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin: 18px 0; }
        .summary-card { border: 1px solid var(--line); border-radius: 9px; padding: 11px; background: #fff; min-height: 76px; }
        .label { color: var(--muted); font-size: 11px; text-transform: uppercase; font-weight: 700; margin-bottom: 6px; }
        .value { font-weight: 800; font-size: 14px; line-height: 1.35; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .panel { border: 1px solid var(--line); border-radius: 10px; overflow: hidden; background: #fff; }
        .panel-title { padding: 10px 12px; background: var(--soft); border-bottom: 1px solid var(--line); font-size: 14px; font-weight: 800; }
        .panel-body { padding: 12px; }
        .row { display: flex; justify-content: space-between; gap: 14px; padding: 7px 0; border-bottom: 1px solid #edf0f4; }
        .row:last-child { border-bottom: 0; }
        .table-wrap { margin-top: 14px; border: 1px solid var(--line); border-radius: 10px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: var(--soft); color: #344054; font-size: 11px; text-transform: uppercase; letter-spacing: .02em; padding: 10px; border-bottom: 1px solid var(--line); }
        td { padding: 11px 10px; border-bottom: 1px solid #edf0f4; vertical-align: top; font-size: 13px; }
        tr:last-child td { border-bottom: 0; }
        .terms { margin-top: 14px; border: 1px solid var(--line); border-radius: 10px; padding: 12px; background: #fff; }
        .terms-body { white-space: pre-line; line-height: 1.55; font-size: 13px; color: #344054; }
        .signatures { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-top: 30px; }
        .sign-box { min-height: 78px; border: 1px solid var(--line); border-radius: 10px; padding: 12px; display: flex; flex-direction: column; justify-content: flex-end; }
        .sign-line { border-top: 1px solid #111827; padding-top: 8px; font-size: 12px; color: #344054; }
        .footer { margin-top: 22px; text-align: center; color: var(--muted); font-size: 12px; }
        @media print {
            body { background: #fff; }
            .sheet { margin: 0; width: auto; min-height: auto; box-shadow: none; }
            .actions { display: none; }
            @page { size: A4; margin: 0; }
        }
    </style>
</head>
<body>
<div class="actions">
    <button onclick="window.print()">Print GRN</button>
</div>

<main class="sheet">
    <div class="topline"></div>

    <section class="header">
        <div class="brand-row">
            <?php if(($print['show_logo'] ?? true) && !empty($print['logo_url'])): ?>
                <img class="logo" src="<?php echo e(asset('storage/'.$print['logo_url'])); ?>" alt="<?php echo e($print['brand_name']); ?>">
            <?php endif; ?>
            <div>
                <h1 class="brand"><?php echo e($print['brand_name']); ?></h1>
                <div class="muted small"><?php echo e($print['address'] ?: 'Company address'); ?></div>
                <div class="muted small"><?php echo e($print['phone'] ?: 'Company phone'); ?> <?php if(!empty($print['email'])): ?> | <?php echo e($print['email']); ?> <?php endif; ?></div>
                <?php if(!empty($print['tax_id'])): ?>
                    <div class="muted small">TIN: <?php echo e($print['tax_id']); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="doc-card">
            <h2 class="doc-title">Goods Received Note</h2>
            <div style="text-align:right;margin-top:10px">
                <div class="muted small">GRN / Tracking Ref</div>
                <div class="value"><?php echo e($waybill->tracking_number); ?></div>
                <div class="muted small" style="margin-top:6px"><?php echo e($waybill->received_at?->format('M d, Y H:i') ?? $waybill->created_at->format('M d, Y H:i')); ?></div>
                <div style="margin-top:10px"><span class="status"><?php echo e(str_replace('_', ' ', $waybill->status)); ?></span></div>
            </div>
        </div>
    </section>

    <section class="summary">
        <div class="summary-card"><div class="label">Barcode</div><div class="value"><?php echo e($waybill->barcode); ?></div></div>
        <div class="summary-card"><div class="label">Service</div><div class="value"><?php echo e(ucwords(str_replace('_', ' ', $waybill->service_type))); ?></div></div>
        <div class="summary-card"><div class="label">Payment</div><div class="value"><?php echo e(str_replace('_', ' ', $waybill->payment_method)); ?></div></div>
        <div class="summary-card"><div class="label">Route</div><div class="value"><?php echo e($waybill->origin_location); ?> to <?php echo e($waybill->destination_location); ?></div></div>
    </section>

    <section class="grid">
        <div class="panel">
            <div class="panel-title">Sender / Shipper</div>
            <div class="panel-body">
                <div class="row"><span class="muted">Name</span><strong><?php echo e($waybill->shipper_name); ?></strong></div>
                <div class="row"><span class="muted">Phone</span><span><?php echo e($waybill->shipper_phone); ?></span></div>
                <div class="row"><span class="muted">Origin</span><span><?php echo e($waybill->origin_location); ?></span></div>
            </div>
        </div>
        <div class="panel">
            <div class="panel-title">Receiver / Consignee</div>
            <div class="panel-body">
                <div class="row"><span class="muted">Name</span><strong><?php echo e($waybill->consignee_name); ?></strong></div>
                <div class="row"><span class="muted">Phone</span><span><?php echo e($waybill->consignee_phone); ?></span></div>
                <div class="row"><span class="muted">Destination</span><span><?php echo e($waybill->destination_location); ?></span></div>
            </div>
        </div>
    </section>

    <section class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Goods Description</th>
                    <th>Pieces</th>
                    <th>Weight</th>
                    <th>Dimensions</th>
                    <th>Declared Value</th>
                    <th>Condition</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong><?php echo e($waybill->package_name ?: 'Package'); ?></strong><br><span class="muted"><?php echo e($waybill->package_description ?: 'No package details'); ?></span></td>
                    <td><?php echo e($waybill->pieces); ?></td>
                    <td><?php echo e(number_format((float) $waybill->weight_kg, 2)); ?> kg</td>
                    <td><?php echo e($waybill->length_cm ?: '-'); ?> x <?php echo e($waybill->width_cm ?: '-'); ?> x <?php echo e($waybill->height_cm ?: '-'); ?> cm</td>
                    <td><?php echo e($waybill->currency); ?> <?php echo e(number_format((float) $waybill->declared_value)); ?></td>
                    <td><?php echo e($waybill->is_fragile ? 'Fragile' : 'Standard'); ?></td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="terms">
        <div class="panel-title" style="margin:-12px -12px 10px;border-radius:10px 10px 0 0">Terms / Conditions Attached to GRN</div>
        <div class="terms-body"><?php echo e($print['grn_terms']); ?></div>
    </section>

    <section class="signatures">
        <div class="sign-box"><div class="sign-line">Received by clerk</div></div>
        <div class="sign-box"><div class="sign-line">Sender / customer signature</div></div>
        <div class="sign-box"><div class="sign-line">Date and stamp</div></div>
    </section>

    <div class="footer"><?php echo e($print['footer_note'] ?? 'Powered by TruckFlow'); ?></div>
</main>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\waybills\print-grn.blade.php ENDPATH**/ ?>