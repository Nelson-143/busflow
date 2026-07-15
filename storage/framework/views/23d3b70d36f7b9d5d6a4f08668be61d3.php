<!DOCTYPE html>
<html lang="en">
<head>
    <title>Expense <?php echo e($expense->receipt_number ?: $expense->id); ?></title>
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
                                    <h1>Expense # <span><?php echo e($expense->receipt_number ?: Str::limit($expense->id, 8, '')); ?></span></h1>
                                    <span class="invoice-status"><?php echo e(str_replace('_', ' ', $expense->status)); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="invoice-info">
                        <div class="row">
                            <div class="col-sm-6 mb-50">
                                <div class="invoice-number">
                                    <h4 class="inv-title-1">Expense date:</h4>
                                    <p class="invo-addr-1"><?php echo e($expense->expense_date->format('M d, Y')); ?></p>
                                </div>
                            </div>
                            <div class="col-sm-6 mb-50 text-end">
                                <div class="invoice-number">
                                    <h4 class="inv-title-1">Category:</h4>
                                    <p class="invo-addr-1"><?php echo e(ucfirst($expense->category)); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6 mb-50">
                                <h4 class="inv-title-1">Driver</h4>
                                <p class="inv-from-1"><?php echo e($expense->driver?->name ?: 'Not assigned'); ?></p>
                                <p class="inv-from-1"><?php echo e($expense->driver?->phone); ?></p>
                                <p class="inv-from-2"><?php echo e($expense->trip?->trip_number ?: 'No trip linked'); ?></p>
                            </div>
                            <div class="col-sm-6 text-end mb-50">
                                <h4 class="inv-title-1">Company</h4>
                                <p class="inv-from-1"><?php echo e($print['brand_name']); ?></p>
                                <p class="inv-from-1"><?php echo e($print['phone']); ?></p>
                                <p class="inv-from-1"><?php echo e($print['email']); ?></p>
                                <p class="inv-from-2"><?php echo e($print['address']); ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 mb-50">
                                <h4 class="inv-title-1">Trip details</h4>
                                <p class="print-meta mb-0">
                                    Trip: <?php echo e($expense->trip?->trip_number ?: 'Not linked'); ?><br>
                                    Vehicle: <?php echo e($expense->trip?->vehicle?->registration_number ?: 'Not assigned'); ?><br>
                                    Route: <?php echo e($expense->trip?->origin_location ?: 'Origin not set'); ?> to <?php echo e($expense->trip?->destination_location ?: 'Destination not set'); ?>

                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="order-summary">
                        <div class="table-outer">
                            <table class="default-table invoice-table">
                                <thead>
                                <tr>
                                    <th class="text-center">Expense</th>
                                    <th class="text-center">Receipt</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Amount</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="text-center"><?php echo e(ucfirst($expense->category)); ?></td>
                                    <td class="text-center"><?php echo e($expense->receipt_number ?: 'Not provided'); ?></td>
                                    <td class="text-center"><?php echo e(str_replace('_', ' ', $expense->status)); ?></td>
                                    <td class="text-center"><?php echo e($expense->currency); ?> <?php echo e(number_format((float) $expense->amount, 2)); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                                    <td class="text-center"><strong><?php echo e($expense->currency); ?> <?php echo e(number_format((float) $expense->amount, 2)); ?></strong></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="invoice-info mt-4">
                        <div class="row">
                            <div class="col-sm-7">
                                <h4 class="inv-title-1">Description</h4>
                                <p class="print-meta"><?php echo e($expense->description ?: 'No description provided.'); ?></p>
                            </div>
                            <div class="col-sm-5 text-end">
                                <h4 class="inv-title-1">Approved by</h4>
                                <p class="print-meta"><?php echo e($expense->approvedBy?->name ?: 'Pending approval'); ?></p>
                            </div>
                        </div>
                        <?php if($expense->fraud_flag): ?>
                            <h4 class="inv-title-1">Review note</h4>
                            <p class="print-meta"><?php echo e($expense->fraud_reason); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if($print['footer_note']): ?>
                        <div class="invoice-informeshon-footer"><ul><li><?php echo e($print['footer_note']); ?></li></ul></div>
                    <?php endif; ?>
                </div>

                <div class="invoice-btn-section clearfix d-print-none">
                    <button class="btn btn-lg btn-download" type="button" onclick="window.print()">Print / save PDF</button>
                    <a class="btn btn-lg btn-download" href="<?php echo e(route('finance.expenses.print', [$expense, 'thermal'])); ?>">Thermal</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\print\expense-full.blade.php ENDPATH**/ ?>