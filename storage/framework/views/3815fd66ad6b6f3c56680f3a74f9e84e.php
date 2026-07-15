<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo e($purchaseOrder->po_number ?: 'Purchase Order'); ?></title>
    <link href="<?php echo e(asset('static/icon.png')); ?>" rel="icon" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('assets/invoice/css/bootstrap.min.css')); ?>">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('assets/invoice/css/style.css')); ?>">
    <style>
        :root { --invoice-accent: <?php echo e($print['accent_color']); ?>; }
        .invoice-inner-9 { border-top: 5px solid var(--invoice-accent); }
        .invoice-logo-img { max-height: 74px; max-width: 190px; object-fit: contain; margin-bottom: 8px; }
        .print-meta { color: #535b61; line-height: 1.7; }
        .invoice-status { display: inline-block; padding: 6px 12px; border-radius: 99px; background: rgba(126, 217, 87, .18); color: #1f5f12; font-weight: 600; font-size: 12px; text-transform: uppercase; }
        .invoice-btn-section { display: flex; justify-content: center; gap: 10px; }
        .signature-line { border-top: 1px solid #b8c0cc; padding-top: 8px; min-height: 42px; }
        @media print {
            .invoice-btn-section { display: none !important; }
            body { background: #fff !important; }
            .invoice-content { padding: 0 !important; }
        }
    </style>
</head>
<body>

<div class="invoice-16 invoice-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="invoice-inner-9" id="invoice_wrapper">
                    <div class="invoice-top">
                        <div class="row">
                            <div class="col-lg-6 col-sm-6">
                                <div class="logo">
                                    <?php if($print['show_logo'] && !empty($print['logo_url'])): ?>
                                        <img src="<?php echo e(asset('storage/'.$print['logo_url'])); ?>" class="invoice-logo-img" alt="<?php echo e($print['brand_name']); ?>">
                                    <?php endif; ?>
                                    <h1><?php echo e($print['brand_name']); ?></h1>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="invoice">
                                    <h1>Purchase Order # <span><?php echo e($purchaseOrder->po_number ?: 'Pending'); ?></span></h1>
                                    <span class="invoice-status"><?php echo e(str_replace('_', ' ', $purchaseOrder->status)); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="invoice-info">
                        <div class="row">
                            <div class="col-sm-6 mb-50">
                                <div class="invoice-number">
                                    <h4 class="inv-title-1">PO date:</h4>
                                    <p class="invo-addr-1"><?php echo e(($purchaseOrder->approved_at ?: $purchaseOrder->created_at)->format('M d, Y')); ?></p>
                                </div>
                            </div>
                            <div class="col-sm-6 mb-50 text-end">
                                <div class="invoice-number">
                                    <h4 class="inv-title-1">Expected delivery:</h4>
                                    <p class="invo-addr-1"><?php echo e($purchaseOrder->expected_delivery_date?->format('M d, Y') ?? 'Not set'); ?></p>
                                </div>
                            </div>
                            <?php if($purchaseOrder->operation_location): ?>
                                <div class="col-sm-12 mb-50">
                                    <div class="invoice-number">
                                        <h4 class="inv-title-1">Operation location:</h4>
                                        <p class="invo-addr-1"><?php echo e($purchaseOrder->operation_location); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            <div class="col-sm-6 mb-50">
                                <h4 class="inv-title-1">Supplier</h4>
                                <p class="inv-from-1"><?php echo e($purchaseOrder->supplier_name); ?></p>
                                <p class="inv-from-1"><?php echo e($purchaseOrder->supplier_contact); ?></p>
                                <p class="inv-from-2"><?php echo e($purchaseOrder->supplier_address); ?></p>
                            </div>
                            <div class="col-sm-6 text-end mb-50">
                                <h4 class="inv-title-1">Company</h4>
                                <p class="inv-from-1"><?php echo e($print['brand_name']); ?></p>
                                <p class="inv-from-1"><?php echo e($print['phone']); ?></p>
                                <p class="inv-from-1"><?php echo e($print['email']); ?></p>
                                <p class="inv-from-2"><?php echo e($print['address']); ?></p>
                                <?php if($print['tax_id']): ?>
                                    <p class="inv-from-2">TIN: <?php echo e($print['tax_id']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if($purchaseOrder->workshopRequest): ?>
                            <div class="row">
                                <div class="col-sm-12 mb-50">
                                    <h4 class="inv-title-1">Workshop reference</h4>
                                    <p class="print-meta mb-0">
                                        Request: <?php echo e($purchaseOrder->workshopRequest->request_number); ?><br>
                                        Vehicle: <?php echo e($purchaseOrder->workshopRequest->vehicle?->registration_number ?? 'Not linked'); ?>

                                    </p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="order-summary">
                        <div class="table-outer">
                            <table class="default-table invoice-table">
                                <thead>
                                <tr>
                                    <th class="text-center">Item</th>
                                    <th class="text-center">Part No.</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Unit Price</th>
                                    <th class="text-center">Subtotal</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $__currentLoopData = $purchaseOrder->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-center">
                                            <?php echo e($item->item_name); ?>

                                            <?php if($item->notes): ?><div class="print-meta"><?php echo e($item->notes); ?></div><?php endif; ?>
                                        </td>
                                        <td class="text-center"><?php echo e($item->part_number ?: '-'); ?></td>
                                        <td class="text-center"><?php echo e(number_format($item->quantity_ordered)); ?></td>
                                        <td class="text-center"><?php echo e(number_format((float) $item->unit_cost, 2)); ?></td>
                                        <td class="text-center"><?php echo e(number_format((float) $item->total_cost, 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Subtotal</strong></td>
                                    <td class="text-center"><strong><?php echo e(number_format((float) $purchaseOrder->subtotal, 2)); ?></strong></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Tax / VAT (<?php echo e(number_format((float) $purchaseOrder->tax_rate, 2)); ?>%)</strong></td>
                                    <td class="text-center"><strong><?php echo e(number_format((float) $purchaseOrder->tax_amount, 2)); ?></strong></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Total</strong></td>
                                    <td class="text-center"><strong><?php echo e(number_format((float) $purchaseOrder->total_amount, 2)); ?></strong></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="invoice-info mt-4">
                        <div class="row">
                            <div class="col-sm-7">
                                <h4 class="inv-title-1">Terms</h4>
                                <p class="print-meta"><?php echo e($purchaseOrder->terms ?: 'Please supply the listed items at the agreed prices and quantities.'); ?></p>
                            </div>
                            <div class="col-sm-5 text-end">
                                <h4 class="inv-title-1">Prepared by</h4>
                                <p class="print-meta"><?php echo e($purchaseOrder->creator?->name ?? 'TruckFlow user'); ?><br>Approved by: <?php echo e($purchaseOrder->approver?->name ?? 'Pending approval'); ?></p>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-sm-6"><div class="signature-line">Supplier signature / stamp</div></div>
                            <div class="col-sm-6"><div class="signature-line">Authorized company signature</div></div>
                        </div>
                    </div>

                    <?php if($print['footer_note']): ?>
                        <div class="invoice-informeshon-footer">
                            <ul>
                                <li><?php echo e($print['footer_note']); ?></li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="invoice-btn-section clearfix d-print-none">
                    <a class="btn btn-lg btn-primary" href="<?php echo e(route('owner.workshop.index')); ?>">Back</a>
                    <button class="btn btn-lg btn-download" type="button" onclick="window.print()">Print / save PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\workshop\purchase-order-print.blade.php ENDPATH**/ ?>