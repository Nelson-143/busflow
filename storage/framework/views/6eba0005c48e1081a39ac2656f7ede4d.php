<!DOCTYPE html>
<html lang="en">

<head>
    <title>Print Invoice</title>
    <link rel="icon" href="<?php echo e(asset('favicon.png')); ?>" type="image/x-icon"/>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <!-- External CSS libraries -->
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('assets/invoice/css/bootstrap.min.css')); ?>">
    <link type="text/css" rel="stylesheet"
        href="<?php echo e(asset('assets/invoice/fonts/font-awesome/css/font-awesome.min.css')); ?>">
    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <!-- Custom Stylesheet -->
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('assets/invoice/css/style.css')); ?>">

    <style>
        /* =============================================
           MODE SWITCHER UI  — screen only
        ============================================= */
        .mode-switcher-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 14px 0 6px;
            font-family: 'Poppins', sans-serif;
        }

        .mode-switcher-bar .mode-label {
            font-size: 13px;
            font-weight: 500;
            color: #555;
            letter-spacing: .3px;
            white-space: nowrap;
        }

        /* Pill toggle */
        .toggle-pill {
            position: relative;
            width: 200px;
            height: 36px;
            background: #e8eaf0;
            border-radius: 999px;
            cursor: pointer;
            user-select: none;
            box-shadow: inset 0 1px 3px rgba(0,0,0,.12);
            flex-shrink: 0;
        }

        .toggle-pill .pill-track {
            display: flex;
            height: 100%;
            position: relative;
            z-index: 1;
        }

        .toggle-pill .pill-option {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: #888;
            transition: color .25s;
            z-index: 2;
        }

        .toggle-pill .pill-option i {
            margin-right: 5px;
            font-size: 11px;
        }

        .toggle-pill .pill-thumb {
            position: absolute;
            top: 3px;
            left: 3px;
            width: calc(50% - 3px);
            height: calc(100% - 6px);
            background: #fff;
            border-radius: 999px;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
            transition: transform .28s cubic-bezier(.4,0,.2,1);
            z-index: 1;
        }

        /* Receipt mode — thumb slides right */
        .toggle-pill.receipt-mode .pill-thumb {
            transform: translateX(100%);
        }

        .toggle-pill.receipt-mode .pill-option.opt-receipt {
            color: #1a7a4a;
        }

        .toggle-pill:not(.receipt-mode) .pill-option.opt-invoice {
            color: #2c5cc5;
        }

        /* Default badge */
        .set-default-btn {
            font-size: 11px;
            font-weight: 600;
            color: #888;
            background: none;
            border: 1px dashed #ccc;
            border-radius: 6px;
            padding: 4px 10px;
            cursor: pointer;
            transition: all .2s;
            font-family: 'Poppins', sans-serif;
            white-space: nowrap;
        }

        .set-default-btn:hover {
            border-color: #888;
            color: #333;
        }

        .set-default-btn.is-default {
            border-style: solid;
            border-color: #1a7a4a;
            color: #1a7a4a;
            background: #f0faf5;
        }

        /* =============================================
           RECEIPT VIEW  — screen preview
        ============================================= */
        .receipt-preview-wrapper {
            display: none;
            justify-content: center;
            padding: 10px 0 20px;
        }

        body.show-receipt .receipt-preview-wrapper {
            display: flex;
        }

        body.show-receipt .invoice-16 {
            display: none;
        }

        .receipt-card {
            width: 320px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #222;
            overflow: hidden;
        }

        .receipt-card .rc-head {
            text-align: center;
            padding: 18px 16px 10px;
            border-bottom: 1px dashed #bbb;
        }

        .receipt-card .rc-head h2 {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0 0 2px;
            font-family: 'Courier New', monospace;
        }

        .receipt-card .rc-head p {
            margin: 2px 0;
            font-size: 11px;
            color: #555;
        }

        .receipt-card .rc-section {
            padding: 8px 16px;
            border-bottom: 1px dashed #bbb;
        }

        .receipt-card .rc-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
            font-size: 12px;
        }

        .receipt-card .rc-row .rc-left {
            flex: 1;
            padding-right: 8px;
        }

        .receipt-card .rc-row .rc-right {
            text-align: right;
            white-space: nowrap;
        }

        .receipt-card .rc-item-name {
            font-size: 12px;
        }

        .receipt-card .rc-item-meta {
            font-size: 10px;
            color: #777;
        }

        .receipt-card .rc-totals {
            padding: 8px 16px;
            border-bottom: 1px dashed #bbb;
        }

        .receipt-card .rc-totals .rc-row {
            font-size: 12px;
        }

        .receipt-card .rc-totals .rc-row.total-row {
            font-size: 14px;
            font-weight: 700;
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px solid #222;
        }

        .receipt-card .rc-footer {
            text-align: center;
            padding: 10px 16px 16px;
            font-size: 10px;
            color: #777;
        }

        .receipt-card .rc-footer p {
            margin: 2px 0;
        }

        /* barcode-ish decoration */
        .receipt-card .rc-barcode {
            display: flex;
            justify-content: center;
            gap: 2px;
            margin: 8px auto 6px;
        }

        .receipt-card .rc-barcode span {
            display: inline-block;
            height: 28px;
            background: #222;
            border-radius: 1px;
        }

        /* =============================================
           PRINT STYLES
        ============================================= */

        /* --- Print as INVOICE (default) --- */
        @media print {
            .mode-switcher-bar,
            .receipt-preview-wrapper,
            .invoice-btn-section {
                display: none !important;
            }

            .invoice-16 {
                display: block !important;
            }
        }

        /* --- Print as RECEIPT --- */
        @media print {
            body.print-as-receipt .invoice-16 {
                display: none !important;
            }

            body.print-as-receipt .receipt-preview-wrapper {
                display: flex !important;
            }

            body.print-as-receipt .receipt-card {
                border: none !important;
                box-shadow: none !important;
                width: 72mm !important;
                font-size: 11px !important;
            }

            body.print-as-receipt .receipt-card .rc-head h2 {
                font-size: 14px !important;
            }

            body.print-as-receipt .receipt-card .rc-totals .rc-row.total-row {
                font-size: 13px !important;
            }
        }
    </style>
</head>

<body>

    <!-- ================================================
         MODE SWITCHER BAR  (screen only, d-print-none)
    ================================================= -->
    <div class="mode-switcher-bar d-print-none">
        <span class="mode-label">View as:</span>

        <div class="toggle-pill" id="modePill" onclick="toggleMode()">
            <div class="pill-thumb"></div>
            <div class="pill-track">
                <div class="pill-option opt-invoice"><i class="fa fa-file-text"></i> Invoice</div>
                <div class="pill-option opt-receipt"><i class="fa fa-print"></i> Receipt</div>
            </div>
        </div>

        <button class="set-default-btn" id="setDefaultBtn" onclick="setDefaultMode()">
            ★ Set as default
        </button>
    </div>

    <!-- ================================================
         ORIGINAL INVOICE  (unchanged)
    ================================================= -->
    <div class="invoice-16 invoice-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="invoice-inner-9" id="invoice_wrapper">
                        <div class="invoice-top">
                            <div class="row">
                                <div class="col-lg-6 col-sm-6">
                                    <div class="logo">
                                        <h1><?php echo e(Str::title(auth()->user()->store_name)); ?></h1>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6">
                                    <div class="invoice">
                                        <h1>
                                            Invoice # <span><?php echo e($order->invoice_no); ?></span>
                                        </h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="invoice-info">
                            <div class="row">
                                <div class="col-sm-6 mb-50">
                                    <div class="invoice-number">
                                        <h4 class="inv-title-1">Invoice date:</h4>
                                        <p class="invo-addr-1"><?php echo e($order->order_date); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 mb-50">
                                    <h4 class="inv-title-1">Customer</h4>
                                    <p class="inv-from-1"><?php echo e($order->customer->name); ?></p>
                                    <p class="inv-from-1"><?php echo e($order->customer->phone); ?></p>
                                    <p class="inv-from-1"><?php echo e($order->customer->email); ?></p>
                                    <p class="inv-from-2"><?php echo e($order->customer->address); ?></p>
                                </div>
                                <?php $user = auth()->user(); ?>
                                <div class="col-sm-6 text-end mb-50">
                                    <h4 class="inv-title-1">Store</h4>
                                    <p class="inv-from-1"><?php echo e(Str::title($user->store_name)); ?></p>
                                    <p class="inv-from-1"><?php echo e($user->store_phone); ?></p>
                                    <p class="inv-from-1"><?php echo e($user->store_email); ?></p>
                                    <p class="inv-from-2"><?php echo e($user->store_address); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="order-summary">
                            <div class="table-outer">
                                <table class="default-table invoice-table">
                                    <thead>
                                        <tr>
                                            <th class="align-middle">Item</th>
                                            <th class="align-middle text-center">Price</th>
                                            <th class="align-middle text-center">Quantity</th>
                                            <th class="align-middle text-center">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $order->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td class="align-middle"><?php echo e($item->product->name); ?></td>
                                                <td class="align-middle text-center">Tsh.<?php echo e($item->unitcost); ?></td>
                                                <td class="align-middle text-center"><?php echo e($item->quantity); ?></td>
                                                <td class="align-middle text-center"><?php echo e(auth()->user()->account->currency); ?><?php echo e($item->total); ?></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Subtotal</strong></td>
                                            <td class="align-middle text-center"><strong><?php echo e(auth()->user()->account->currency); ?><?php echo e($order->sub_total); ?></strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Tax</strong></td>
                                            <td class="align-middle text-center"><strong><?php echo e(auth()->user()->account->currency); ?><?php echo e($order->vat); ?></strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Total</strong></td>
                                            <td class="align-middle text-center"><strong><?php echo e(auth()->user()->account->currency); ?><?php echo e($order->total); ?></strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="invoice-btn-section clearfix d-print-none">
                        <a href="javascript:window.print()" class="btn btn-lg btn-print">
                            <i class="fa fa-print"></i> Print Invoice
                        </a>
                        <a id="invoice_download_btn" class="btn btn-lg btn-download">
                            <i class="fa fa-download"></i> Download Invoice
                        </a>
                    </div>
                    <div class="invoice-btn-section clearfix d-print-none">
                        <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-lg btn-print">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================================================
         RECEIPT VIEW
         Blade renders the same data into receipt layout.
         The inner values mirror invoice fields exactly.
    ================================================= -->
    <div class="receipt-preview-wrapper">
        <div class="receipt-card">

            <!-- Header -->
            <div class="rc-head">
                <h2><?php echo e(Str::title(auth()->user()->store_name)); ?></h2>
                <p><?php echo e(auth()->user()->store_address); ?></p>
                <p>Tel: <?php echo e(auth()->user()->store_phone); ?></p>
                <p><?php echo e(auth()->user()->store_email); ?></p>
            </div>

            <!-- Receipt meta -->
            <div class="rc-section">
                <div class="rc-row">
                    <span class="rc-left">Receipt #</span>
                    <span class="rc-right"><strong><?php echo e($order->invoice_no); ?></strong></span>
                </div>
                <div class="rc-row">
                    <span class="rc-left">Date</span>
                    <span class="rc-right"><?php echo e($order->order_date); ?></span>
                </div>
                <div class="rc-row">
                    <span class="rc-left">Customer</span>
                    <span class="rc-right"><?php echo e($order->customer->name); ?></span>
                </div>
                <?php if($order->customer->phone): ?>
                <div class="rc-row">
                    <span class="rc-left">Phone</span>
                    <span class="rc-right"><?php echo e($order->customer->phone); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Line items -->
            <div class="rc-section">
                <?php $__currentLoopData = $order->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rc-row" style="margin-bottom:5px;">
                    <span class="rc-left">
                        <div class="rc-item-name"><?php echo e($item->product->name); ?></div>
                        <div class="rc-item-meta"><?php echo e($item->quantity); ?> x Tsh.<?php echo e($item->unitcost); ?></div>
                    </span>
                    <span class="rc-right">
                        <?php echo e(auth()->user()->account->currency); ?><?php echo e($item->total); ?>

                    </span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Totals -->
            <div class="rc-totals">
                <div class="rc-row">
                    <span class="rc-left">Subtotal</span>
                    <span class="rc-right"><?php echo e(auth()->user()->account->currency); ?><?php echo e($order->sub_total); ?></span>
                </div>
                <div class="rc-row">
                    <span class="rc-left">Tax</span>
                    <span class="rc-right"><?php echo e(auth()->user()->account->currency); ?><?php echo e($order->vat); ?></span>
                </div>
                <div class="rc-row total-row">
                    <span class="rc-left">TOTAL</span>
                    <span class="rc-right"><?php echo e(auth()->user()->account->currency); ?><?php echo e($order->total); ?></span>
                </div>
            </div>

            <!-- Footer + faux barcode -->
            <div class="rc-footer">
                
                <div class="rc-barcode" aria-hidden="true">
                    <?php
                        $widths = [2,1,3,1,2,3,1,2,1,3,2,1,2,3,1,2,1,3,2,1];
                    ?>
                    <?php $__currentLoopData = $widths; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span style="width:<?php echo e($w); ?>px;"></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <p><?php echo e($order->invoice_no); ?></p>
                <p style="margin-top:6px;">Thank you for your purchase!</p>
                <p><?php echo e(Str::title(auth()->user()->store_name)); ?></p>
            </div>

        </div><!-- /.receipt-card -->

        <!-- Receipt action buttons (screen only) -->
        <div style="position:absolute; bottom: -52px; left:50%; transform:translateX(-50%); white-space:nowrap;" class="d-print-none">
            <a href="javascript:void(0)" onclick="printCurrent()" class="btn btn-lg btn-print">
                <i class="fa fa-print"></i> Print Receipt
            </a>
        </div>
    </div><!-- /.receipt-preview-wrapper -->


    <!-- ================================================
         SCRIPTS
    ================================================= -->
    <script src="<?php echo e(asset('assets/invoice/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/invoice/js/jspdf.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/invoice/js/html2canvas.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/invoice/js/app.js')); ?>"></script>

    <script>
        /* ---- constants ---- */
        const STORAGE_KEY = 'printMode'; // 'invoice' | 'receipt'
        const pill        = document.getElementById('modePill');
        const defaultBtn  = document.getElementById('setDefaultBtn');

        /* ---- read saved preference on load ---- */
        const savedMode = localStorage.getItem(STORAGE_KEY) || 'invoice';
        applyMode(savedMode, false);   // apply without animation on load

        /* ---- toggle between invoice / receipt ---- */
        function toggleMode() {
            const isReceipt = document.body.classList.contains('show-receipt');
            applyMode(isReceipt ? 'invoice' : 'receipt');
        }

        function applyMode(mode, animate = true) {
            if (mode === 'receipt') {
                document.body.classList.add('show-receipt');
                pill.classList.add('receipt-mode');
            } else {
                document.body.classList.remove('show-receipt');
                pill.classList.remove('receipt-mode');
            }
            updateDefaultBtn(mode);
        }

        /* ---- set / show default badge ---- */
        function setDefaultMode() {
            const current = document.body.classList.contains('show-receipt') ? 'receipt' : 'invoice';
            localStorage.setItem(STORAGE_KEY, current);
            updateDefaultBtn(current);
        }

        function updateDefaultBtn(activeMode) {
            const saved = localStorage.getItem(STORAGE_KEY) || 'invoice';
            if (saved === activeMode) {
                defaultBtn.textContent = '★ Default: ' + activeMode.charAt(0).toUpperCase() + activeMode.slice(1);
                defaultBtn.classList.add('is-default');
            } else {
                defaultBtn.textContent = '★ Set as default';
                defaultBtn.classList.remove('is-default');
            }
        }

        /* ---- print current view ---- */
        function printCurrent() {
            const isReceipt = document.body.classList.contains('show-receipt');
            if (isReceipt) {
                document.body.classList.add('print-as-receipt');
            }
            window.print();
            // clean up after print dialog closes
            setTimeout(() => document.body.classList.remove('print-as-receipt'), 800);
        }

        /* ---- existing invoice print button respects current mode ---- */
        document.querySelector('a[href="javascript:window.print()"]')
            .addEventListener('click', function(e) {
                e.preventDefault();
                printCurrent();
            });
    </script>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\orders\print-invoice.blade.php ENDPATH**/ ?>