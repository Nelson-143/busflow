<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($waybill->tracking_number); ?> | Tracking</title>
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --ink:#1c2541;
            --ink-soft:#3a4566;
            --paper:#f6f4ee;
            --paper-raised:#ffffff;
            --line:#ded7c4;
            --rust:#b5413a;
            --moss:#3f7d58;
            --amber:#c98a2d;
            --steel:#3a6ea5;
            --slate:#7a7567;
            --shadow:rgba(28,37,65,.10);
        }
        *{box-sizing:border-box;}
        body{
            margin:0;
            min-height:100vh;
            background:var(--paper);
            color:var(--ink);
            font-family:'Inter',system-ui,sans-serif;
            -webkit-font-smoothing:antialiased;
        }
        a{color:inherit;text-decoration:none;}
        a:focus-visible, button:focus-visible{outline:2px solid var(--steel);outline-offset:2px;}

        .wrap{max-width:980px;margin:0 auto;padding:32px 18px 64px;}

        .eyebrow{
            font-family:'IBM Plex Mono',monospace;
            text-transform:uppercase;
            font-size:.7rem;
            letter-spacing:.14em;
            color:var(--slate);
        }
        h1,h2,h3{margin:0;}

        /* ---------- Ticket header ---------- */
        .ticket{
            background:var(--paper-raised);
            border:1px solid var(--line);
            border-radius:6px;
            box-shadow:0 20px 50px var(--shadow);
            margin-bottom:24px;
            overflow:hidden;
        }
        .ticket-strip{
            height:6px;
            background:repeating-linear-gradient(90deg, var(--ink) 0 9px, transparent 9px 18px);
        }
        .ticket-body{
            padding:28px 30px 26px;
            display:flex;
            flex-wrap:wrap;
            gap:24px;
            justify-content:space-between;
        }
        .carrier-block{display:flex;flex-direction:column;gap:18px;}
        .carrier-name{
            font-family:'Big Shoulders Display',sans-serif;
            font-weight:800;
            text-transform:uppercase;
            font-size:clamp(1.4rem,4vw,1.9rem);
            line-height:1.05;
            letter-spacing:.01em;
        }
        .carrier-sub{color:var(--slate);font-size:.85rem;margin-top:2px;}

        .order-block{text-align:right;}
        .order-no{
            font-family:'IBM Plex Mono',monospace;
            font-weight:600;
            font-size:clamp(1.25rem,3vw,1.55rem);
            letter-spacing:.01em;
        }
        .stamp{
            display:inline-flex;align-items:center;gap:7px;
            border:2px dashed currentColor;
            border-radius:6px;
            padding:6px 14px;
            margin-top:10px;
            transform:rotate(-3deg);
            font-family:'Big Shoulders Display',sans-serif;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.06em;
            font-size:.85rem;
        }
        .stamp .dot{width:7px;height:7px;border-radius:50%;background:currentColor;}

        /* Status colour mapping (kept compatible with bg-*-lt classes already used in PHP) */
        .bg-primary-lt, .bg-dark-lt{color:var(--ink);}
        .bg-secondary-lt{color:var(--slate);}
        .bg-success-lt{color:var(--moss);}
        .bg-warning-lt{color:var(--amber);}
        .bg-danger-lt{color:var(--rust);}
        .bg-info-lt{color:var(--steel);}
        .bg-light-lt{color:var(--slate);}

        @media (min-width:600px){
            .ticket-body{flex-direction:row;align-items:flex-start;}
        }

        /* ---------- Route line ---------- */
        .route{
            display:flex;align-items:center;gap:12px;
            padding:0 30px 24px;
            color:var(--ink-soft);
        }
        .route .party{flex:1;min-width:0;}
        .party .name{font-weight:600;}
        .party .loc{color:var(--slate);font-size:.82rem;margin-top:2px;}
        .route .track{flex:none;width:40px;height:2px;border-top:2px dotted var(--line);position:relative;top:-2px;}
        @media (max-width:560px){
            .route{flex-direction:column;align-items:stretch;gap:14px;}
            .route .track{display:none;}
            .party.to .name, .party.to .loc{text-align:left;}
        }
        .party.to{text-align:right;}
        @media (max-width:560px){.party.to{text-align:left;}}

        /* ---------- Panels ---------- */
        .panel{
            background:var(--paper-raised);
            border:1px solid var(--line);
            border-radius:6px;
            padding:26px 28px;
        }
        .panel h2{
            font-family:'Big Shoulders Display',sans-serif;
            font-size:1.05rem;
            text-transform:uppercase;
            letter-spacing:.04em;
            font-weight:700;
            color:var(--ink);
            margin-bottom:18px;
        }

        .layout{display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start;}
        @media (max-width:760px){.layout{grid-template-columns:1fr;}}

        /* ---------- Field rows (manifest style) ---------- */
        .field{
            display:flex;justify-content:space-between;align-items:baseline;gap:14px;
            padding:10px 0;border-bottom:1px dashed var(--line);
        }
        .field:last-child{border-bottom:0;}
        .field .label{
            font-family:'IBM Plex Mono',monospace;
            font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--slate);
            white-space:nowrap;
        }
        .field .value{font-weight:600;text-align:right;}
        .field .value.muted{color:var(--slate);font-weight:500;}

        .stat-pair{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:6px;}
        .stat-box{border:1px solid var(--line);border-radius:5px;padding:10px 12px;}
        .stat-box .label{font-family:'IBM Plex Mono',monospace;font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;color:var(--slate);}
        .stat-box .value{font-weight:700;margin-top:2px;}

        /* ---------- Timeline ---------- */
        .entry{display:grid;grid-template-columns:108px 18px 1fr;gap:0 14px;}
        .entry .time{
            font-family:'IBM Plex Mono',monospace;font-size:.72rem;color:var(--slate);
            padding-top:2px;text-align:right;
        }
        .entry .rail{position:relative;}
        .entry .rail .dot{width:12px;height:12px;border-radius:50%;background:var(--moss);box-shadow:0 0 0 4px rgba(63,125,88,.16);}
        .entry .rail .line{position:absolute;top:14px;left:5px;bottom:-6px;width:2px;background:var(--line);}
        .entry:last-child .rail .line{display:none;}
        .entry .content{padding-bottom:20px;}
        .entry .label{font-weight:700;}
        .entry .when{color:var(--slate);font-size:.82rem;margin-top:2px;}

        .empty{text-align:center;color:var(--slate);padding:30px 0;font-size:.9rem;}

        footer.contact{
            text-align:center;color:var(--slate);font-size:.85rem;margin-top:32px;line-height:1.6;
        }
        footer.contact .brand{
            display:block;font-family:'IBM Plex Mono',monospace;
            letter-spacing:.1em;text-transform:uppercase;font-size:.68rem;margin-top:4px;color:var(--line);
        }
    </style>
</head>
<body>
<?php
    $trackingSettings = array_merge([
        'show_status' => true,
        'show_region' => true,
        'show_eta' => true,
        'show_progress' => true,
        'show_timeline' => true,
        'show_company_contact' => true,
        'show_vehicle_registration' => false,
        'show_driver_name' => false,
        'show_last_update' => false,
    ], $trackingSettings ?? []);
?>
<main class="wrap">

    
    <div class="ticket">
        <div class="ticket-strip"></div>
        <div class="ticket-body">
            <div class="carrier-block">
                <div>
                    <div class="eyebrow">Carrier</div>
                    <div class="carrier-name"><?php echo e($tenant?->name ?? 'Transport Company'); ?></div>
                    <div class="carrier-sub">Tracking powered by TruckFlow</div>
                </div>
            </div>
            <div class="order-block">
                <div class="eyebrow">Tracking number</div>
                <div class="order-no"><?php echo e($waybill->tracking_number); ?></div>
                <?php if($trackingSettings['show_status']): ?>
                    <div class="stamp bg-<?php echo e($waybill->status_badge); ?>-lt"><span class="dot"></span><?php echo e(str_replace('_', ' ', $waybill->status)); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php if($trackingSettings['show_region']): ?>
        <div class="route">
            <div class="party from">
                <div class="name"><?php echo e($waybill->shipper_name); ?></div>
                <div class="loc"><?php echo e($waybill->origin_location); ?></div>
            </div>
            <div class="track"></div>
            <div class="party to">
                <div class="name"><?php echo e($waybill->consignee_name); ?></div>
                <div class="loc"><?php echo e($waybill->destination_location); ?></div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="layout">
        <div class="panel">
            <h2>Package</h2>
            <div class="field">
                <span class="label">Shipper</span>
                <span class="value"><?php echo e($waybill->shipper_name); ?></span>
            </div>
            <div class="field">
                <span class="label">Origin</span>
                <span class="value muted"><?php echo e($waybill->origin_location); ?></span>
            </div>
            <div class="field">
                <span class="label">Consignee</span>
                <span class="value"><?php echo e($waybill->consignee_name); ?></span>
            </div>
            <div class="field">
                <span class="label">Destination</span>
                <span class="value muted"><?php echo e($waybill->destination_location); ?></span>
            </div>
            <div class="stat-pair">
                <div class="stat-box">
                    <div class="label">Pieces</div>
                    <div class="value"><?php echo e($waybill->pieces); ?></div>
                </div>
                <div class="stat-box">
                    <div class="label">Weight</div>
                    <div class="value"><?php echo e(number_format((float) $waybill->weight_kg, 2)); ?> kg</div>
                </div>
            </div>
            <?php if($waybill->package_description): ?>
                <div class="field" style="margin-top:6px;">
                    <span class="label">Notes</span>
                    <span class="value muted" style="text-align:right;"><?php echo e($waybill->package_description); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <?php if($trackingSettings['show_timeline']): ?>
        <div class="panel">
            <h2>Tracking timeline</h2>
            <?php $__empty_1 = true; $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="entry">
                    <div class="time"><?php echo e($event['time'] ? $event['time']->format('M d, H:i') : ''); ?></div>
                    <div class="rail"><div class="dot"></div><div class="line"></div></div>
                    <div class="content">
                        <div class="label"><?php echo e($event['label']); ?></div>
                        <div class="when"><?php echo e($event['time'] ? $event['time']->format('M d, Y') : 'Current shipment stage'); ?></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty">Tracking events will appear once this shipment moves.</div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <?php if($trackingSettings['show_company_contact']): ?>
    <footer class="contact">
        Need help? Contact <?php echo e($tenant?->name ?? 'the logistics office'); ?><?php if($tenant?->phone): ?> at <a href="tel:<?php echo e($tenant->phone); ?>"><?php echo e($tenant->phone); ?></a><?php endif; ?>.
        <span class="brand">Powered by TruckFlow</span>
    </footer>
    <?php endif; ?>
</main>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\tracking\waybill.blade.php ENDPATH**/ ?>