<?php $__env->startSection('title', $invoice->invoice_number); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isOverdue = $invoice->balance_due > 0 && $invoice->due_date->isPast() && !in_array($invoice->status, ['paid','cancelled','written_off'], true);
    $paidAmount = max(0, (float) $invoice->total_amount - (float) $invoice->balance_due);
    $paidPercent = (float) $invoice->total_amount > 0 ? min(100, round(($paidAmount / (float) $invoice->total_amount) * 100, 1)) : 0;
?>
<style>
    .amount-tile{padding:6px 18px;border-left:1px solid var(--tblr-border-color,#e6e7e9);}
    .amount-tile:first-child{border-left:0;padding-left:0;}
    @media (max-width:767px){
        .amount-tile{border-left:0;border-top:1px solid var(--tblr-border-color,#e6e7e9);padding:12px 0 0;}
        .amount-tile:first-child{border-top:0;}
    }
</style>

<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Invoice</div><div class="d-flex align-items-center gap-2"><h2 class="page-title mb-0"><?php echo e($invoice->invoice_number); ?></h2><span class="badge bg-<?php echo e($isOverdue ? 'danger' : $invoice->status_badge); ?>-lt"><?php echo e($isOverdue ? 'Overdue' : ucwords(str_replace('_',' ', $invoice->status))); ?></span></div><div class="text-secondary"><?php echo e($invoice->customer?->name); ?> &middot; <?php echo e($invoice->shipmentOrder?->order_number); ?></div></div><div class="col-auto"><div class="btn-list"><a class="btn" target="_blank" href="<?php echo e(route('finance.invoices.print', [$invoice, 'full'])); ?>">PDF preview</a><a class="btn" target="_blank" href="<?php echo e(route('finance.invoices.print', [$invoice, 'thermal'])); ?>">Thermal</a><?php if(!in_array($invoice->status,['paid','cancelled','written_off'],true)): ?><form method="POST" action="<?php echo e(route('finance.invoices.send',$invoice)); ?>"><?php echo csrf_field(); ?><button class="btn btn-primary">Mark sent</button></form><?php endif; ?></div></div></div></div></div>

<div class="page-body"><div class="container-xl">
    <?php echo $__env->make('company.finance.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="row row-cards">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Invoice details</h3></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3 amount-tile">
                            <div class="subheader">Subtotal</div>
                            <div class="h3 mb-0"><?php echo e(number_format((float)$invoice->subtotal)); ?></div>
                        </div>
                        <div class="col-6 col-md-3 amount-tile">
                            <div class="subheader">Tax</div>
                            <div class="h3 mb-0"><?php echo e(number_format((float)$invoice->tax_amount)); ?></div>
                        </div>
                        <div class="col-6 col-md-3 amount-tile">
                            <div class="subheader">Total</div>
                            <div class="h3 mb-0"><?php echo e($invoice->currency); ?> <?php echo e(number_format((float)$invoice->total_amount)); ?></div>
                        </div>
                        <div class="col-6 col-md-3 amount-tile">
                            <div class="subheader">Balance due</div>
                            <div class="h3 mb-0 <?php echo e($invoice->balance_due > 0 ? ($isOverdue ? 'text-danger' : 'text-warning') : 'text-success'); ?>"><?php echo e($invoice->currency); ?> <?php echo e(number_format((float)$invoice->balance_due)); ?></div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary small">Paid to date</span>
                            <strong class="small"><?php echo e($paidPercent); ?>%</strong>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-<?php echo e($invoice->balance_due > 0 ? ($isOverdue ? 'danger' : 'warning') : 'success'); ?>" style="width: <?php echo e($paidPercent); ?>%"></div>
                        </div>
                    </div>

                    <div class="row g-3 mt-4">
                        <div class="col-md-6">
                            <div class="subheader">Issue date</div>
                            <div class="fw-semibold"><?php echo e($invoice->issue_date->format('M d, Y')); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="subheader">Due date</div>
                            <div class="fw-semibold <?php echo e($isOverdue ? 'text-danger' : ''); ?>">
                                <?php echo e($invoice->due_date->format('M d, Y')); ?>

                                <?php if($isOverdue): ?>
                                    <span class="text-danger small">&middot; <?php echo e($invoice->due_date->diffForHumans()); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payments</h3>
                    <div class="card-actions"><span class="badge bg-secondary-lt"><?php echo e($invoice->payments->count()); ?></span></div>
                </div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $invoice->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-semibold"><?php echo e($payment->currency); ?> <?php echo e(number_format((float)$payment->amount)); ?></div>
                                <span class="badge bg-success-lt">Paid</span>
                            </div>
                            <div class="text-secondary small"><?php echo e(ucwords(str_replace('_',' ',$payment->method))); ?> &middot; <?php echo e($payment->paid_at->format('M d, Y')); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="list-group-item text-secondary">No payments recorded.</div>
                    <?php endif; ?>
                </div>
                <div class="card-footer"><a href="<?php echo e(route('finance.payments.index')); ?>" class="btn btn-primary w-100">Record payment</a></div>
            </div>
        </div>
    </div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\invoices\show.blade.php ENDPATH**/ ?>