<?php $__env->startSection('title', 'Loan Calculation Result'); ?>

<?php $__env->startSection('content'); ?>

<?php
    // Build a 6-month amortization schedule
    $schedule        = [];
    $schedBalance    = floatval($request['amount']);
    $monthlyRate     = floatval($request['interest_rate']) / 100 / 12;
    $termMonths      = intval($request['term']) * 12;
    $schedMonthly    = floatval($monthly_payment);

    for ($m = 1; $m <= min(6, $termMonths); $m++) {
        $interestPayment  = $schedBalance * $monthlyRate;
        $principalPayment = $schedMonthly - $interestPayment;
        $schedBalance     = max($schedBalance - $principalPayment, 0);

        $schedule[] = [
            'month'     => $m,
            'principal' => $principalPayment,
            'interest'  => $interestPayment,
            'balance'   => $schedBalance,
        ];

        if ($schedBalance <= 0) break;
    }

    // Derive a plain-language verdict based on the $affordable flag
    // (the controller already computed this from your real cash-flow data)
    if ($affordable) {
        $verdictHeadline = 'Your business can carry this loan ✅';
        $verdictSummary  = 'Based on your current revenue and cash position, the monthly repayment fits within what your business generates. Proceeding is financially reasonable.';
        $verdictColor    = 'success';
        $verdictIcon     = 'check'; // used in svg switch below
    } else {
        $verdictHeadline = 'This loan may put pressure on your cash flow ❌';
        $verdictSummary  = 'After reviewing your business income and current obligations, taking on this repayment right now could leave your cash flow tight. Consider adjusting the terms or growing revenue first.';
        $verdictColor    = 'danger';
        $verdictIcon     = 'alert';
    }
?>


<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Affordability Report</h2>
                <p class="text-muted mt-1 mb-0">
                    <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($request['amount'], 2)); ?>

                    &bull; <?php echo e($request['interest_rate']); ?>% p.a.
                    &bull; <?php echo e($request['term']); ?> year<?php echo e($request['term'] != 1 ? 's' : ''); ?>

                </p>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="<?php echo e(route('loan.calculator')); ?>" class="btn btn-outline-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12"/><line x1="5" y1="12" x2="11" y2="18"/><line x1="5" y1="12" x2="11" y2="6"/>
                        </svg>
                        Recalculate
                    </a>
                    <a href="<?php echo e(route('liabilities.index')); ?>" class="btn btn-primary">
                        Add as Liability
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        
        <div class="alert alert-<?php echo e($verdictColor); ?> mb-4">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <?php if($affordable): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2l4 -4"/>
                    </svg>
                    <?php else: ?>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <?php endif; ?>
                </div>
                <div>
                    <h4 class="mb-1"><?php echo e($verdictHeadline); ?></h4>
                    <p class="mb-0"><?php echo e($verdictSummary); ?></p>
                </div>
            </div>
        </div>

        
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Loan Amount</div>
                        <div class="h2 mb-0"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($request['amount'], 2)); ?></div>
                        <div class="text-muted small mt-1">Principal borrowed</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Monthly Payment</div>
                        <div class="h2 mb-0 <?php echo e($affordable ? 'text-success' : 'text-danger'); ?>">
                            <?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($monthly_payment, 2)); ?>

                        </div>
                        <div class="text-muted small mt-1">Over <?php echo e($request['term'] * 12); ?> months</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Interest</div>
                        <div class="h2 mb-0 text-warning"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($total_interest, 2)); ?></div>
                        <div class="text-muted small mt-1">Extra cost of borrowing</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Repayment</div>
                        <div class="h2 mb-0"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($request['amount'] + $total_interest, 2)); ?></div>
                        <div class="text-muted small mt-1">Principal + all interest</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-deck row-cards">

            
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Our Recommendation</h3>
                    </div>
                    <div class="card-body">
                        <?php if($affordable): ?>
                        <div class="mb-3">
                            <div class="d-flex align-items-start mb-3">
                                <span class="badge bg-success-lt text-success me-2 mt-1">✓</span>
                                <span class="text-muted small">Make consistent monthly payments of <strong><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($monthly_payment, 2)); ?></strong> — your cash position supports this commitment.</span>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <span class="badge bg-success-lt text-success me-2 mt-1">✓</span>
                                <span class="text-muted small">When your business has a strong month, pay above the minimum. Even small overpayments chip away at the principal faster and reduce total interest.</span>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <span class="badge bg-success-lt text-success me-2 mt-1">✓</span>
                                <span class="text-muted small">Add this as a liability so StoqFlow can track your repayment progress alongside your live business performance.</span>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="mb-3">
                            <div class="d-flex align-items-start mb-3">
                                <span class="badge bg-danger-lt text-danger me-2 mt-1">✗</span>
                                <span class="text-muted small">Your current cash position does not comfortably absorb a monthly payment of <strong><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($monthly_payment, 2)); ?></strong>. Taking this loan now carries real financial risk.</span>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <span class="badge bg-warning-lt text-warning me-2 mt-1">→</span>
                                <span class="text-muted small">Try a <strong>smaller loan amount</strong> or a <strong>longer repayment term</strong> to bring the monthly payment down to a level your business can absorb.</span>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <span class="badge bg-warning-lt text-warning me-2 mt-1">→</span>
                                <span class="text-muted small">Focus on growing your monthly revenue or reducing existing costs first. Come back and re-run the calculator once your cash flow improves.</span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <div class="btn-list">
                            <a href="<?php echo e(route('loan.calculator')); ?>" class="btn btn-outline-secondary btn-sm">Recalculate</a>
                            <?php if($affordable): ?>
                            <a href="<?php echo e(route('liabilities.index')); ?>" class="btn btn-primary btn-sm">
                                Add as Liability
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Amortization Schedule</h3>
                        <div class="card-options">
                            <span class="text-muted small">First 6 months</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Principal</th>
                                    <th>Interest</th>
                                    <th>Remaining Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $schedule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary-lt">Month <?php echo e($row['month']); ?></span>
                                    </td>
                                    <td class="text-success fw-medium">
                                        <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($row['principal'], 2)); ?>

                                    </td>
                                    <td class="text-warning">
                                        <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($row['interest'], 2)); ?>

                                    </td>
                                    <td>
                                        <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($row['balance'], 2)); ?>

                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold table-light">
                                    <td>Totals (6 mo.)</td>
                                    <td class="text-success"><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format(collect($schedule)->sum('principal'), 2)); ?></td>
                                    <td class="text-warning"><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format(collect($schedule)->sum('interest'), 2)); ?></td>
                                    <td class="text-muted"><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format(collect($schedule)->last()['balance'] ?? 0, 2)); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="card-footer text-muted small">
                        Showing the first 6 months of a <?php echo e($request['term'] * 12); ?>-month repayment schedule.
                        Each payment reduces the principal while the interest portion decreases over time.
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\liabilities\calculator-result.blade.php ENDPATH**/ ?>