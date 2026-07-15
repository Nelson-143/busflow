<?php
    $documentType = $documentType ?? 'invoice';
    $documents = $documents ?? [];
    $accent = $print['accent_color'] ?? '#206bc4';
    $brandName = $print['brand_name'] ?? config('app.name', 'Truckflow');
    $phone = $print['phone'] ?? '+255 700 000 000';
    $email = $print['email'] ?? 'dispatch@example.com';
    $address = $print['address'] ?? 'Dar es Salaam, Tanzania';
    $currency = $print['currency'] ?? auth()->user()->tenant?->settings['currency'] ?? 'TZS';
    $logoUrl = !empty($print['logo_url']) ? asset('storage/'.$print['logo_url']) : null;
    $barcodeValue = 'TFB-PREVIEW-001';
    $barcodeHtml = class_exists(\Picqer\Barcode\BarcodeGeneratorHTML::class)
        ? (new \Picqer\Barcode\BarcodeGeneratorHTML())->getBarcode($barcodeValue, \Picqer\Barcode\BarcodeGeneratorHTML::TYPE_CODE_128, 2, 58)
        : '<div class="barcode-fallback">'.$barcodeValue.'</div>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo e($documents[$documentType]['name'] ?? 'Print Template'); ?> Preview</title>
    <link href="<?php echo e(asset('static/icon.png')); ?>" rel="icon" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('assets/invoice/css/bootstrap.min.css')); ?>">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --accent: <?php echo e($accent); ?>; --ink: #182433; --muted: #667085; --line: #dfe5ef; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef2f7; color: var(--ink); font-family: Poppins, Arial, sans-serif; font-size: 13px; }
        .preview-shell { max-width: 1180px; margin: 0 auto; padding: 22px 16px 46px; }
        .preview-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 18px; }
        .preview-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
        .preview-tabs a, .preview-print { border: 1px solid var(--line); background: rgba(255,255,255,.86); color: var(--ink); border-radius: 8px; padding: 9px 13px; text-decoration: none; font-weight: 600; box-shadow: 0 8px 18px rgba(15,23,42,.05); }
        .preview-tabs a.active, .preview-print { background: var(--accent); border-color: var(--accent); color: #fff; }
        .paper { background: #fff; margin: 0 auto; border-radius: 8px; box-shadow: 0 18px 50px rgba(15,23,42,.12); overflow: hidden; }
        .paper-a4 { max-width: 920px; min-height: 1120px; padding: 38px; }
        .doc-top { display: flex; justify-content: space-between; gap: 28px; padding-bottom: 22px; border-bottom: 4px solid var(--accent); }
        .brand { display: flex; gap: 14px; align-items: center; }
        .brand img { width: 64px; height: 64px; object-fit: contain; border-radius: 50%; border: 1px solid var(--line); padding: 6px; }
        .brand h1 { margin: 0; font-size: 25px; line-height: 1.15; }
        .brand div, .muted { color: var(--muted); }
        .doc-title { text-align: right; }
        .doc-title h2 { margin: 0 0 8px; font-size: 30px; letter-spacing: 0; }
        .badge { display: inline-block; padding: 6px 11px; border-radius: 99px; background: rgba(32,107,196,.10); color: var(--accent); font-weight: 700; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-top: 24px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 22px; }
        .panel { border: 1px solid var(--line); border-radius: 8px; padding: 16px; min-height: 100%; }
        .panel h3, .summary-card h3 { margin: 0 0 8px; font-size: 13px; text-transform: uppercase; color: var(--muted); letter-spacing: 0; }
        .panel p { margin: 0; line-height: 1.7; }
        .summary-card { border: 1px solid var(--line); border-radius: 8px; padding: 14px; background: #fbfcfe; }
        .summary-card strong { display: block; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th { background: #f5f7fb; color: var(--muted); text-transform: uppercase; font-size: 11px; text-align: left; }
        th, td { border: 1px solid var(--line); padding: 12px; vertical-align: top; }
        .text-end { text-align: right; }
        .terms { margin-top: 24px; padding: 16px; border-left: 4px solid var(--accent); background: #f8fafc; line-height: 1.7; }
        .signature-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-top: 34px; }
        .signature-row div { border-top: 1px solid var(--ink); padding-top: 8px; color: var(--muted); }
        .thermal-paper { width: <?php echo e((int)($print['thermal_width'] ?? 80)); ?>mm; padding: 14px; font-family: "Courier New", monospace; border-radius: 2px; }
        .thermal-paper .center { text-align: center; }
        .thermal-paper .line { border-top: 1px dashed #111; margin: 10px 0; }
        .thermal-paper table { margin-top: 8px; font-size: 12px; }
        .thermal-paper th, .thermal-paper td { border: 0; padding: 3px 0; }
        .label-paper { width: 100mm; min-height: 72mm; padding: 12px; border: 1px dashed #8a94a6; border-radius: 4px; }
        .label-head { display: flex; justify-content: space-between; gap: 10px; border-bottom: 2px solid var(--accent); padding-bottom: 8px; }
        .label-head h1 { margin: 0; font-size: 17px; }
        .label-route { margin: 10px 0; padding: 8px; border-radius: 6px; background: #f4f8ff; font-size: 16px; font-weight: 700; text-align: center; }
        .label-barcode { display: flex; justify-content: center; margin: 12px 0 7px; }
        .label-barcode svg, .label-barcode div { max-width: 100%; }
        .label-code { text-align: center; font-weight: 700; letter-spacing: 1px; }
        .label-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 10px; }
        .label-box { border: 1px solid var(--line); border-radius: 6px; padding: 7px; line-height: 1.45; }
        .label-box span { display: block; color: var(--muted); font-size: 10px; text-transform: uppercase; }
        .barcode-fallback { border: 2px solid #111; padding: 14px 20px; font-weight: 700; }
        @media (max-width: 760px) {
            .preview-toolbar, .doc-top { flex-direction: column; align-items: stretch; }
            .doc-title { text-align: left; }
            .grid-2, .grid-3, .signature-row { grid-template-columns: 1fr; }
            .paper-a4 { padding: 20px; min-height: auto; }
        }
        @media print {
            body { background: #fff; }
            .preview-toolbar { display: none !important; }
            .preview-shell { padding: 0; max-width: none; }
            .paper { box-shadow: none; border-radius: 0; }
            .paper-a4 { max-width: none; min-height: auto; }
        }
    </style>
</head>
<body>
<div class="preview-shell">
    <div class="preview-toolbar d-print-none">
        <div class="preview-tabs">
            <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('owner.settings.print-template.preview', $key)); ?>" class="<?php echo e($documentType === $key ? 'active' : ''); ?>"><?php echo e($document['name']); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button class="preview-print" type="button" onclick="window.print()">Print preview</button>
    </div>

    <?php if($documentType === 'thermal'): ?>
        <div class="paper thermal-paper">
            <div class="center">
                <?php if(($print['show_logo'] ?? false) && $logoUrl): ?>
                    <img src="<?php echo e($logoUrl); ?>" alt="<?php echo e($brandName); ?>" style="max-width:42mm;max-height:24mm;object-fit:contain;margin-bottom:6px;">
                <?php endif; ?>
                <strong><?php echo e($brandName); ?></strong><br>
                <?php echo e($phone); ?><br>
                <?php echo e($email); ?>

            </div>
            <div class="line"></div>
            RECEIPT: RCPT-PREVIEW<br>
            DATE: <?php echo e(now()->format('M d, Y H:i')); ?><br>
            CUSTOMER: Preview Customer<br>
            TRACKING: TFB-PREVIEW-001
            <div class="line"></div>
            <table>
                <tr><td>Transport</td><td class="text-end"><?php echo e($currency); ?> 45,000</td></tr>
                <tr><td>Handling</td><td class="text-end"><?php echo e($currency); ?> 5,000</td></tr>
                <tr><td>TAX</td><td class="text-end"><?php echo e($currency); ?> 9,000</td></tr>
                <tr><td><strong>TOTAL</strong></td><td class="text-end"><strong><?php echo e($currency); ?> 59,000</strong></td></tr>
            </table>
            <div class="line"></div>
            <div class="center"><?php echo e($print['footer_note'] ?? 'Thank you for shipping with us.'); ?></div>
        </div>
    <?php elseif($documentType === 'grn'): ?>
        <div class="paper paper-a4">
            <div class="doc-top">
                <div class="brand">
                    <?php if(($print['show_logo'] ?? false) && $logoUrl): ?><img src="<?php echo e($logoUrl); ?>" alt="<?php echo e($brandName); ?>"><?php endif; ?>
                    <div>
                        <h1><?php echo e($brandName); ?></h1>
                        <div><?php echo e($phone); ?> | <?php echo e($email); ?><br><?php echo e($address); ?></div>
                    </div>
                </div>
                <div class="doc-title">
                    <h2>Goods Received Note</h2>
                    <div class="badge">GRN-PREVIEW</div>
                    <div class="muted mt-2"><?php echo e(now()->format('M d, Y')); ?></div>
                </div>
            </div>
            <div class="grid-3">
                <div class="summary-card"><h3>Tracking ID</h3><strong>TFB-PREVIEW-001</strong></div>
                <div class="summary-card"><h3>Route</h3><strong>Dar to Arusha</strong></div>
                <div class="summary-card"><h3>Status</h3><strong>Received</strong></div>
            </div>
            <div class="grid-2">
                <div class="panel"><h3>Sender</h3><p>Preview Sender<br>+255 711 000 001<br>Dar es Salaam</p></div>
                <div class="panel"><h3>Receiver</h3><p>Preview Receiver<br>+255 722 000 002<br>Arusha</p></div>
            </div>
            <table>
                <thead><tr><th>Package</th><th>Description</th><th>Qty</th><th>Weight</th><th>Condition</th></tr></thead>
                <tbody>
                    <tr><td>PKG-001</td><td>Sealed carton cargo</td><td>3</td><td>48 kg</td><td>Received in good condition</td></tr>
                    <tr><td>PKG-002</td><td>Document envelope</td><td>1</td><td>1 kg</td><td>Received sealed</td></tr>
                </tbody>
            </table>
            <div class="terms"><strong>Terms and conditions</strong><br><?php echo e($print['grn_terms'] ?? 'Goods are received subject to inspection. Keep this note for tracking, claims, and pickup verification.'); ?></div>
            <div class="signature-row">
                <div>Customer signature</div>
                <div>Counter clerk</div>
                <div>Security check</div>
            </div>
        </div>
    <?php elseif($documentType === 'label'): ?>
        <div class="paper label-paper">
            <div class="label-head">
                <div>
                    <h1><?php echo e($brandName); ?></h1>
                    <div class="muted"><?php echo e($phone); ?></div>
                </div>
                <div class="text-end">
                    <strong>PACKAGE LABEL</strong><br>
                    <span class="muted"><?php echo e(now()->format('M d, Y')); ?></span>
                </div>
            </div>
            <div class="label-route">DAR ES SALAAM TO ARUSHA</div>
            <div class="label-barcode"><?php echo $barcodeHtml; ?></div>
            <div class="label-code"><?php echo e($barcodeValue); ?></div>
            <div class="label-grid">
                <div class="label-box"><span>Receiver</span>Preview Receiver<br>+255 722 000 002</div>
                <div class="label-box"><span>Sender</span>Preview Sender<br>+255 711 000 001</div>
                <div class="label-box"><span>Package</span>Carton cargo<br>Qty: 3</div>
                <div class="label-box"><span>Handling</span>Keep dry<br>48 kg</div>
            </div>
            <div class="muted" style="margin-top:10px;text-align:center;">Scan at loading, arrival, and release counter.</div>
        </div>
    <?php else: ?>
        <div class="paper paper-a4">
            <div class="doc-top">
                <div class="brand">
                    <?php if(($print['show_logo'] ?? false) && $logoUrl): ?><img src="<?php echo e($logoUrl); ?>" alt="<?php echo e($brandName); ?>"><?php endif; ?>
                    <div>
                        <h1><?php echo e($brandName); ?></h1>
                        <div><?php echo e($phone); ?> | <?php echo e($email); ?><br><?php echo e($address); ?></div>
                        <?php if(!empty($print['tax_id'])): ?><div>TIN: <?php echo e($print['tax_id']); ?></div><?php endif; ?>
                    </div>
                </div>
                <div class="doc-title">
                    <h2>Invoice</h2>
                    <div class="badge">INV-PREVIEW</div>
                    <div class="muted mt-2">Due <?php echo e(now()->addDays(14)->format('M d, Y')); ?></div>
                </div>
            </div>
            <div class="grid-2">
                <div class="panel"><h3>Bill to</h3><p>Preview Customer Ltd<br>+255 700 000 000<br>customer@example.com<br>Dar es Salaam, Tanzania</p></div>
                <div class="panel"><h3>Shipment</h3><p>Order: SO-PREVIEW<br>Route: Dar es Salaam to Kigali<br>Service: Enterprise transport<br>Date: <?php echo e(now()->format('M d, Y')); ?></p></div>
            </div>
            <table>
                <thead><tr><th>Service</th><th>Reference</th><th class="text-end">Amount</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                    <tr><td>Transport service</td><td>SO-PREVIEW</td><td class="text-end"><?php echo e($currency); ?> 1,250,000.00</td><td class="text-end"><?php echo e($currency); ?> 1,250,000.00</td></tr>
                    <tr><td>Loading and handling</td><td>WH-PREVIEW</td><td class="text-end"><?php echo e($currency); ?> 80,000.00</td><td class="text-end"><?php echo e($currency); ?> 80,000.00</td></tr>
                    <tr><td colspan="3" class="text-end"><strong>Subtotal</strong></td><td class="text-end"><strong><?php echo e($currency); ?> 1,330,000.00</strong></td></tr>
                    <tr><td colspan="3" class="text-end"><strong>Tax</strong></td><td class="text-end"><strong><?php echo e($currency); ?> 239,400.00</strong></td></tr>
                    <tr><td colspan="3" class="text-end"><strong>Total</strong></td><td class="text-end"><strong><?php echo e($currency); ?> 1,569,400.00</strong></td></tr>
                </tbody>
            </table>
            <div class="terms"><strong>Payment terms</strong><br><?php echo e($print['invoice_terms'] ?? 'Payment is due within 14 days unless otherwise agreed.'); ?></div>
            <?php if(!empty($print['footer_note'])): ?><div class="muted" style="margin-top:22px;text-align:center;"><?php echo e($print['footer_note']); ?></div><?php endif; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\print-settings\preview.blade.php ENDPATH**/ ?>