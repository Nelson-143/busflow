<?php $__env->startSection('title', 'Payment History'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $currency    = auth()->user()->account->currency;
    $totalPaid   = $payments->sum('amount_paid');
    $balance     = $debt->amount - $debt->amount_paid;
    $paidPercent = $debt->amount > 0 ? min(($debt->amount_paid / $debt->amount) * 100, 100) : 0;
    $isPaid      = $balance <= 0;
    $txnCount    = $payments->count();
    $isOverdue   = !$isPaid && \Carbon\Carbon::parse($debt->due_date)->isPast();
?>


<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Customer Debts</div>
                <h2 class="page-title"><?php echo e($customerName); ?></h2>
                <?php if($debt->customer_set): ?>
                <p class="text-muted mt-1 mb-0"><?php echo e($debt->customer_set); ?></p>
                <?php endif; ?>
            </div>
            <div class="col-auto ms-auto">
                <a href="<?php echo e(route('debts.index')); ?>" class="btn btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12"/><line x1="5" y1="12" x2="11" y2="18"/><line x1="5" y1="12" x2="11" y2="6"/>
                    </svg>
                    Back to Debts
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Original Debt</div>
                        <div class="h2 mb-0"><?php echo e($currency); ?> <?php echo e(number_format($debt->amount, 2)); ?></div>
                        <div class="text-muted small mt-1">Full debt amount</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Collected</div>
                        <div class="h2 mb-0 text-success"><?php echo e($currency); ?> <?php echo e(number_format($debt->amount_paid, 2)); ?></div>
                        <div class="text-muted small mt-1">Across <?php echo e($txnCount); ?> payment<?php echo e($txnCount !== 1 ? 's' : ''); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Remaining Balance</div>
                        <div class="h2 mb-0 <?php echo e($isPaid ? 'text-success' : 'text-danger'); ?>">
                            <?php echo e($currency); ?> <?php echo e(number_format($balance, 2)); ?>

                        </div>
                        <div class="text-muted small mt-1">
                            <?php if($isPaid): ?>
                                🎉 Fully Paid!
                            <?php else: ?>
                                Due <?php echo e(\Carbon\Carbon::parse($debt->due_date)->format('M d, Y')); ?>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Collection Progress</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small fw-medium"><?php echo e(number_format($paidPercent, 1)); ?>% collected</span>
                        <span class="text-muted small"><?php echo e($currency); ?><?php echo e(number_format($balance, 2)); ?> remaining</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: <?php echo e($paidPercent); ?>%"
                            role="progressbar" aria-valuenow="<?php echo e($paidPercent); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span class="text-muted small"><?php echo e($currency); ?><?php echo e(number_format($debt->amount_paid, 2)); ?> collected</span>
                        <span class="text-muted small">of <?php echo e($currency); ?><?php echo e(number_format($debt->amount, 2)); ?></span>
                    </div>
                </div>

                <?php if($isPaid): ?>
                <div class="alert alert-success mb-0">
                    <div class="d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2l4 -4"/>
                        </svg>
                        <div>
                            🎉 <strong>This debt has been fully paid off!</strong>
                            <?php if($debt->paid_at): ?>
                                Cleared on <?php echo e(\Carbon\Carbon::parse($debt->paid_at)->format('M d, Y')); ?>.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php elseif($isOverdue): ?>
                <div class="alert alert-danger mb-0">
                    <div class="d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <div>
                            ⚠ <strong>This debt is overdue</strong> since
                            <?php echo e(\Carbon\Carbon::parse($debt->due_date)->format('M d, Y')); ?>

                            (<?php echo e(\Carbon\Carbon::parse($debt->due_date)->diffForHumans()); ?>).
                            Please follow up with the customer.
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Payment History</h3>
                <?php if($txnCount > 0): ?>
                <div class="card-options">
                    <span class="badge bg-success-lt text-success"><?php echo e($txnCount); ?> transaction<?php echo e($txnCount !== 1 ? 's' : ''); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <?php if($payments->isEmpty()): ?>
            <div class="card-body">
                <div class="empty">
                    <div class="empty-img">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="5" y="3" width="14" height="18" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="13" y2="15"/>
                        </svg>
                    </div>
                    <p class="empty-title">No payments recorded yet</p>
                    <p class="empty-subtitle text-muted">
                        Go back to the debts list and use the <strong>Pay</strong> button to record the first payment.
                    </p>
                    <div class="empty-action">
                        <a href="<?php echo e(route('debts.index')); ?>" class="btn btn-primary">Go to Debts</a>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount Paid</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div><?php echo e(\Carbon\Carbon::parse($payment->paid_at)->format('d M Y')); ?></div>
                                <div class="text-muted small"><?php echo e(\Carbon\Carbon::parse($payment->paid_at)->diffForHumans()); ?></div>
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    <?php echo e($currency); ?><?php echo e(number_format($payment->amount_paid, 2)); ?>

                                </span>
                            </td>
                            <td class="text-muted">
                                <?php echo e($payment->account->customer->name ?? 'System'); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <div class="me-auto">
                    <span class="text-muted small">
                        Total collected: <strong class="text-success"><?php echo e($currency); ?><?php echo e(number_format($totalPaid, 2)); ?></strong>
                        across <strong><?php echo e($txnCount); ?></strong> transaction<?php echo e($txnCount !== 1 ? 's' : ''); ?>

                    </span>
                </div>
                <?php if($isPaid): ?>
                <span class="badge bg-success fs-6">🎉 Fully Cleared!</span>
                <?php else: ?>
                <a href="<?php echo e(route('debts.index')); ?>" class="btn btn-sm btn-primary">Record Another Payment</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\debts\history.blade.php ENDPATH**/ ?>