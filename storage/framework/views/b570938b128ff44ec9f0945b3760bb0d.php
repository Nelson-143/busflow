<?php $__env->startSection('title', 'Payment History'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $paidAmount  = $liability->amount - $liability->remaining_balance;
    $paidPercent = $liability->amount > 0 ? min(($paidAmount / $liability->amount) * 100, 100) : 0;
    $totalPaid   = $payments->sum('amount_paid');
    $txnCount    = $payments->count();
    $priColor    = $liability->priority === 'high' ? 'danger' : ($liability->priority === 'medium' ? 'warning' : 'success');
    $isPaid      = $liability->remaining_balance <= 0;
?>


<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Liabilities</div>
                <h2 class="page-title">
                    <?php echo e($liability->name); ?>

                    <span class="badge bg-<?php echo e($priColor); ?>-lt ms-2 align-middle fs-6"><?php echo e(ucfirst($liability->priority)); ?> Priority</span>
                </h2>
                <p class="text-muted mt-1 mb-0"><?php echo e(ucfirst($liability->type)); ?> loan &mdash; due <?php echo e(\Carbon\Carbon::parse($liability->due_date)->format('M d, Y')); ?></p>
            </div>
            <div class="col-auto ms-auto">
                <a href="<?php echo e(route('liabilities.index')); ?>" class="btn btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12"/><line x1="5" y1="12" x2="11" y2="18"/><line x1="5" y1="12" x2="11" y2="6"/>
                    </svg>
                    Back to Liabilities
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
                        <div class="subheader mb-2">Original Amount</div>
                        <div class="h2 mb-0"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($liability->amount, 2)); ?></div>
                        <div class="text-muted small mt-1">Full loan / debt amount</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Paid</div>
                        <div class="h2 mb-0 text-success"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($paidAmount, 2)); ?></div>
                        <div class="text-muted small mt-1">Across <?php echo e($txnCount); ?> payment<?php echo e($txnCount !== 1 ? 's' : ''); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Remaining Balance</div>
                        <div class="h2 mb-0 <?php echo e($isPaid ? 'text-success' : 'text-danger'); ?>">
                            <?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($liability->remaining_balance, 2)); ?>

                        </div>
                        <div class="text-muted small mt-1">
                            <?php if($isPaid): ?>
                                🎉 Fully paid off!
                            <?php else: ?>
                                Due <?php echo e(\Carbon\Carbon::parse($liability->due_date)->diffForHumans()); ?>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M13 3l0 7l6 0l-8 11l0 -7l-6 0l8 -11"/>
                    </svg>
                    Smart Repayment Plan
                </h3>
                <div class="card-options">
                    <span class="text-muted small">Based on your current sales &amp; cash flow</span>
                </div>
            </div>
            <div class="card-body">
                <?php if($suggestions['suggested_monthly_payment'] <= 0): ?>
                <div class="alert alert-info mb-0">
                    <div class="d-flex">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12.01" y2="8"/><polyline points="11 12 12 12 12 16 13 16"/>
                        </svg>
                        <div>No sales data found yet. Record some sales so StoqFlow can generate a smart payment plan tailored to your cash flow.</div>
                    </div>
                </div>
                <?php else: ?>

                
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-primary-lt rounded h-100">
                            <div class="text-muted small fw-medium mb-1">Suggested Monthly Payment</div>
                            <div class="h2 mb-1 text-primary"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($suggestions['suggested_monthly_payment'], 2)); ?></div>
                            <div class="text-muted small">
                                <?php if($suggestions['cash_flow'] > 0): ?>
                                    25% of your monthly cash flow (<?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($suggestions['cash_flow'], 2)); ?>)
                                <?php else: ?>
                                    10% of monthly revenue as a starting point
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-success-lt rounded h-100">
                            <div class="text-muted small fw-medium mb-1">Estimated Debt-Free Date</div>
                            <div class="h2 mb-1 text-success"><?php echo e($suggestions['debt_free_date'] ?? 'N/A'); ?></div>
                            <div class="text-muted small">
                                <?php if($suggestions['months_to_pay_off']): ?>
                                    ~<?php echo e($suggestions['months_to_pay_off']); ?> months at this payment rate
                                <?php else: ?>
                                    Increase sales or reduce expenses to see this
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-warning-lt rounded h-100">
                            <div class="text-muted small fw-medium mb-1">Estimated Interest Cost</div>
                            <div class="h2 mb-1 text-warning"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($suggestions['total_interest_cost'], 2)); ?></div>
                            <div class="text-muted small">
                                Approx. extra cost at <?php echo e($liability->interest_rate); ?>% over the repayment period
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small fw-medium">Repayment Progress</span>
                        <span class="text-muted small"><?php echo e(number_format($paidPercent, 1)); ?>% paid</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: <?php echo e($paidPercent); ?>%" role="progressbar"
                            aria-valuenow="<?php echo e($paidPercent); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span class="text-muted small"><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($paidAmount, 2)); ?> paid</span>
                        <span class="text-muted small"><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($liability->remaining_balance, 2)); ?> remaining</span>
                    </div>
                </div>

                
                <div class="alert alert-info mb-0">
                    <div class="d-flex align-items-start">
                        <span class="me-2 mt-1">💡</span>
                        <div class="small">
                            Each time you make a sale, StoqFlow tracks your cash flow automatically.
                            Allocating <strong><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($suggestions['suggested_monthly_payment'], 2)); ?></strong> per month towards this debt
                            will have it cleared by <strong><?php echo e($suggestions['debt_free_date'] ?? 'your target date'); ?></strong>.
                            You can pay more at any time to clear it faster!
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
                        Go back and use the <strong>Pay</strong> button on this liability to start tracking your payments.
                    </p>
                    <div class="empty-action">
                        <a href="<?php echo e(route('liabilities.index')); ?>" class="btn btn-primary">
                            Go to Liabilities
                        </a>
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
                            <th>Notes</th>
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
                                    <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($payment->amount_paid, 2)); ?>

                                </span>
                            </td>
                            <td class="text-muted">
                                <?php echo e($payment->account->customer->name ?? 'Manual Payment'); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <div class="me-auto">
                    <span class="text-muted small">
                        Total paid: <strong class="text-success"><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($totalPaid, 2)); ?></strong>
                        across <strong><?php echo e($txnCount); ?></strong> transaction<?php echo e($txnCount !== 1 ? 's' : ''); ?>

                    </span>
                </div>
                <?php if(!$isPaid): ?>
                <a href="<?php echo e(route('liabilities.index')); ?>" class="btn btn-sm btn-primary">
                    Make Another Payment
                </a>
                <?php else: ?>
                <span class="badge bg-success fs-6">🎉 Fully Cleared!</span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\liabilities\history.blade.php ENDPATH**/ ?>