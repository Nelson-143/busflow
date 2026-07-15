<?php $__env->startSection('title', 'Liability Management'); ?>

<?php $__env->startSection('content'); ?>


<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Debt &amp; Liability Manager</h2>
                <p class="text-muted mt-1 mb-0">Track, manage and clear your business debts — one payment at a time.</p>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="<?php echo e(route('loan.calculator')); ?>" class="btn btn-outline-primary d-none d-sm-inline-flex">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="3" width="16" height="18" rx="2"/><rect x="8" y="7" width="8" height="3" rx="1"/><line x1="8" y1="14" x2="8" y2="14.01"/><line x1="12" y1="14" x2="12" y2="14.01"/><line x1="16" y1="14" x2="16" y2="14.01"/><line x1="8" y1="17" x2="8" y2="17.01"/><line x1="12" y1="17" x2="12" y2="17.01"/><line x1="16" y1="17" x2="16" y2="17.01"/>
                        </svg>
                        Loan Calculator
                    </a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-liability">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Add Liability
                    </button>
                    <?php if(count($liabilities) > 1): ?>
                    <button class="btn btn-outline-secondary d-none d-sm-inline-flex" data-bs-toggle="modal" data-bs-target="#consolidate">
                        Consolidate Debts
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        
        <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible mb-4" role="alert">
            <div class="d-flex">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2l4 -4"/>
                    </svg>
                </div>
                <div><?php echo e(session('success')); ?></div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible mb-4" role="alert">
            <div class="d-flex">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>
                <div><?php echo e(session('error')); ?></div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        <?php endif; ?>

        
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Liabilities</div>
                        <div class="h1 mb-3"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($metrics['total_liabilities'], 2)); ?></div>
                        <div class="progress progress-sm mb-1">
                            <div class="progress-bar bg-danger" style="width: <?php echo e(min($progress, 100)); ?>%" role="progressbar"></div>
                        </div>
                        <div class="text-muted small"><?php echo e(number_format($progress, 0)); ?>% cleared so far</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">This Month's Revenue</div>
                        <div class="h1 mb-3"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($metrics['monthly_revenue'], 2)); ?></div>
                        <div class="text-muted small">Income from sales this month</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Monthly Cash Flow</div>
                        <div class="h1 mb-3 <?php echo e($metrics['cash_flow'] >= 0 ? 'text-success' : 'text-danger'); ?>">
                            <?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($metrics['cash_flow'], 2)); ?>

                        </div>
                        <div class="text-muted small">Revenue minus expenses</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Financial Risk</div>
                        <?php
                            $riskColor = $riskAnalysis['risk_level'] === 'High' ? 'danger' : ($riskAnalysis['risk_level'] === 'Moderate' ? 'warning' : 'success');
                        ?>
                        <div class="h1 mb-3">
                            <span class="badge bg-<?php echo e($riskColor); ?> fs-6 px-3 py-2"><?php echo e($riskAnalysis['risk_level']); ?> Risk</span>
                        </div>
                        <div class="text-muted small">DTI: <?php echo e(number_format($metrics['debt_to_income'], 1)); ?>%</div>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if(count($liabilities) > 0): ?>
        <?php
            $cashFlow           = max($metrics['cash_flow'], 0);
            $suggestedAlloc     = $cashFlow > 0 ? round($cashFlow * 0.25, 2) : round($metrics['monthly_revenue'] * 0.10, 2);
            $suggestedAlloc     = max($suggestedAlloc, 0);
            $totalRemaining     = $liabilities->sum('remaining_balance');
            $avalancheFirst     = $liabilities->sortByDesc('interest_rate')->first();
            $monthsToFreedom    = $suggestedAlloc > 0 ? (int) ceil($totalRemaining / $suggestedAlloc) : null;
            $debtFreeDate       = $monthsToFreedom ? \Carbon\Carbon::now()->addMonths($monthsToFreedom)->format('M Y') : null;
        ?>
        <div class="card border-primary mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M13 3l0 7l6 0l-8 11l0 -7l-6 0l8 -11"/>
                    </svg>
                    Smart Debt Advisor
                </h3>
                <div class="card-options">
                    <span class="badge bg-primary-lt text-primary">Powered by StoqFlow</span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 bg-primary-lt rounded h-100">
                            <div class="text-muted small fw-medium mb-1">Recommended Monthly Debt Payment</div>
                            <div class="h2 mb-1 text-primary"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($suggestedAlloc, 2)); ?></div>
                            <div class="text-muted small">
                                <?php if($cashFlow > 0): ?>
                                    25% of your positive cash flow (<?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($cashFlow, 2)); ?>)
                                <?php elseif($metrics['monthly_revenue'] > 0): ?>
                                    10% of monthly revenue — grow sales to boost this
                                <?php else: ?>
                                    Record sales to unlock your payment plan
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-success-lt rounded h-100">
                            <div class="text-muted small fw-medium mb-1">Estimated Debt-Free Date</div>
                            <div class="h2 mb-1 text-success"><?php echo e($debtFreeDate ?? 'N/A'); ?></div>
                            <div class="text-muted small">
                                <?php if($monthsToFreedom): ?>
                                    ~<?php echo e($monthsToFreedom); ?> months at suggested payments
                                <?php else: ?>
                                    Improve cash flow to see your projection
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-warning-lt rounded h-100">
                            <div class="text-muted small fw-medium mb-1">Pay This First (Avalanche Strategy)</div>
                            <?php if($avalancheFirst): ?>
                            <div class="h3 mb-1"><?php echo e($avalancheFirst->name); ?></div>
                            <div class="text-muted small"><?php echo e($avalancheFirst->interest_rate); ?>% interest — costs you the most over time</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if(count($riskAnalysis['recommendations']) > 0): ?>
                <div class="mt-3 pt-3 border-top">
                    <div class="text-muted small fw-bold mb-2">Recommendations:</div>
                    <?php $__currentLoopData = $riskAnalysis['recommendations']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex align-items-start mb-1">
                        <span class="me-2">⚡</span>
                        <span class="text-muted small"><?php echo e($rec); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if(count($liabilities) === 0): ?>
        <div class="card mb-4">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 10h.01"/><path d="M15 10h.01"/><path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>
                    </svg>
                </div>
                <h3 class="text-muted">No liabilities recorded yet</h3>
                <p class="text-muted mb-4">Add your first liability to start tracking loans and debts.<br>We'll help you clear them smarter — using your own sales data.</p>
                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#add-liability">
                    Add Your First Liability
                </button>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if(count($liabilities) > 0): ?>
        <div class="row row-deck row-cards">

            
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">All Liabilities</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Liability</th>
                                    <th>Balance</th>
                                    <th>Rate</th>
                                    <th>Due Date</th>
                                    <th style="min-width:120px">Progress</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $liabilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $liability): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $paidAmt     = $liability->amount - $liability->remaining_balance;
                                    $paidPct     = $liability->amount > 0 ? ($paidAmt / $liability->amount) * 100 : 0;
                                    $isOverdue   = $liability->due_date && \Carbon\Carbon::parse($liability->due_date)->isPast() && $liability->remaining_balance > 0;
                                    $isPaid      = $liability->remaining_balance <= 0;
                                    $priColor    = $liability->priority === 'high' ? 'danger' : ($liability->priority === 'medium' ? 'warning' : 'success');
                                    $statusColor = $isPaid ? 'success' : ($isOverdue ? 'danger' : 'warning');
                                    $statusLabel = $isPaid ? 'Paid' : ($isOverdue ? 'Overdue' : 'Active');
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo e($liability->name); ?></div>
                                        <div class="text-muted small mt-1">
                                            <?php echo e(ucfirst($liability->type)); ?>

                                            <span class="badge bg-<?php echo e($priColor); ?>-lt ms-1"><?php echo e(ucfirst($liability->priority)); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($liability->remaining_balance, 2)); ?></div>
                                        <div class="text-muted small">of <?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($liability->amount, 2)); ?></div>
                                    </td>
                                    <td><?php echo e($liability->interest_rate); ?>%</td>
                                    <td>
                                        <div class="<?php echo e($isOverdue ? 'text-danger fw-bold' : ''); ?>">
                                            <?php echo e(\Carbon\Carbon::parse($liability->due_date)->format('M d, Y')); ?>

                                        </div>
                                        <?php if($isOverdue): ?>
                                            <div class="text-danger small">Overdue!</div>
                                        <?php elseif(!$isPaid): ?>
                                            <div class="text-muted small"><?php echo e(\Carbon\Carbon::parse($liability->due_date)->diffForHumans()); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="progress progress-sm mb-1">
                                            <div class="progress-bar bg-success" style="width: <?php echo e(min($paidPct, 100)); ?>%" role="progressbar"></div>
                                        </div>
                                        <div class="text-muted small"><?php echo e(number_format($paidPct, 0)); ?>% paid</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($statusColor); ?>"><?php echo e($statusLabel); ?></span>
                                    </td>
                                    <td>
                                        <div class="btn-list flex-nowrap">
                                            <?php if(!$isPaid): ?>
                                            <button class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#payment-modal"
                                                data-liability-id="<?php echo e($liability->id); ?>"
                                                data-liability-name="<?php echo e($liability->name); ?>"
                                                data-liability-balance="<?php echo e($liability->remaining_balance); ?>">
                                                Pay
                                            </button>
                                            <?php endif; ?>
                                            <a href="<?php echo e(route('liabilities.history', $liability)); ?>" class="btn btn-sm btn-outline-secondary">History</a>
                                            <form action="<?php echo e(route('liabilities.destroy', $liability->id)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Delete <?php echo e(addslashes($liability->name)); ?>? This cannot be undone.')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Debt Breakdown</h3>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <canvas id="debtChart" height="220"></canvas>
                        <div class="mt-3">
                            <?php
                                $chartColors = ['#4299e1','#f56565','#ecc94b','#48bb78','#a0aec0','#9f7aea','#ed8936','#38b2ac'];
                            ?>
                            <?php $__currentLoopData = $liabilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $liability): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2 flex-shrink-0" style="width:12px;height:12px;border-radius:50%;background:<?php echo e($chartColors[$loop->index % count($chartColors)]); ?>;"></div>
                                <div class="flex-fill text-truncate small"><?php echo e($liability->name); ?></div>
                                <div class="text-muted small ms-2"><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($liability->remaining_balance, 0)); ?></div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <?php endif; ?>

    </div>
</div>



<div class="modal modal-blur fade" id="add-liability" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="<?php echo e(route('liabilities.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Add Liability</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <div class="d-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12.01" y2="8"/><polyline points="11 12 12 12 12 16 13 16"/>
                            </svg>
                            <div><strong>Already have an existing loan?</strong> Enter the full original loan amount and how much you've already paid — we'll calculate your real remaining balance automatically.</div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Liability Name</label>
                            <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="name" placeholder="e.g., Bank Loan, Supplier Credit" required>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Type</label>
                            <select class="form-select <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="type">
                                <option value="formal">Formal (Bank / Institution)</option>
                                <option value="informal">Informal (Supplier / Person)</option>
                            </select>
                            <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Total Loan Amount</label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo e(auth()->user()->account->currency); ?></span>
                                <input type="number" step="0.01" min="1" class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="amount" placeholder="0.00" required>
                                <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Already Paid <span class="text-muted">(optional — for existing loans)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo e(auth()->user()->account->currency); ?></span>
                                <input type="number" step="0.01" min="0" class="form-control" name="already_paid" placeholder="0.00" value="0">
                            </div>
                            <div class="form-hint">Leave as 0 for brand-new loans</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">Interest Rate</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" class="form-control <?php $__errorArgs = ['interest_rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="interest_rate" placeholder="e.g., 12.5" required>
                                <span class="input-group-text">%</span>
                                <?php $__errorArgs = ['interest_rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">Due Date</label>
                            <input type="date" class="form-control <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="due_date" required>
                            <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">Priority</label>
                            <select class="form-select <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="priority">
                                <option value="high">High (Urgent)</option>
                                <option value="medium" selected>Medium</option>
                                <option value="low">Low</option>
                            </select>
                            <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Add Liability
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="payment-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <form id="payment-form" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Make Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="text-muted small">Liability</div>
                        <div class="fw-bold fs-5" id="payment-modal-name"></div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Remaining Balance</div>
                        <div class="h4 text-danger mb-0" id="payment-modal-balance"></div>
                    </div>
                    <input type="hidden" name="liability_id" id="liability-id">
                    <div class="mb-3">
                        <label class="form-label required">Payment Amount</label>
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e(auth()->user()->account->currency); ?></span>
                            <input type="number" step="0.01" min="0.01" class="form-control" name="amount" placeholder="0.00" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="consolidate" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?php echo e(route('liabilities.consolidate')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Consolidate Debts</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <div class="d-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01"/><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"/>
                            </svg>
                            <div><strong>Warning:</strong> This will merge all active liabilities into one consolidated debt and remove all existing entries.</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Total Consolidation Amount</label>
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e(auth()->user()->account->currency); ?></span>
                            <input type="number" step="0.01" min="1" class="form-control" name="amount" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">New Interest Rate</label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" class="form-control" name="interest_rate" placeholder="e.g., 8.5" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Repayment Term</label>
                        <div class="input-group">
                            <input type="number" min="1" class="form-control" name="term" placeholder="e.g., 3" required>
                            <span class="input-group-text">Years</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Consolidate All Debts</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Payment Modal (plain Bootstrap 5 events — no jQuery) ──
    var paymentModal = document.getElementById('payment-modal');
    if (paymentModal) {
        paymentModal.addEventListener('show.bs.modal', function (event) {
            var btn          = event.relatedTarget;
            var liabilityId  = btn.getAttribute('data-liability-id');
            var liabilityName    = btn.getAttribute('data-liability-name');
            var liabilityBalance = parseFloat(btn.getAttribute('data-liability-balance'));

            document.getElementById('payment-form').action = '/liabilities/' + liabilityId + '/pay';
            document.getElementById('liability-id').value  = liabilityId;
            document.getElementById('payment-modal-name').textContent    = liabilityName;
            document.getElementById('payment-modal-balance').textContent =
                '<?php echo e(auth()->user()->account->currency); ?>' +
                liabilityBalance.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        });
    }

    <?php if(count($liabilities) > 0): ?>
    // ── Debt Breakdown Doughnut Chart ──
    var debtCtx = document.getElementById('debtChart');
    if (debtCtx) {
        var chartColors = ['#4299e1','#f56565','#ecc94b','#48bb78','#a0aec0','#9f7aea','#ed8936','#38b2ac'];
        new Chart(debtCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($liabilities->pluck('name')); ?>,
                datasets: [{
                    data: <?php echo json_encode($liabilities->pluck('remaining_balance')->map(fn($v) => round($v, 2))->values()); ?>,
                    backgroundColor: chartColors.slice(0, <?php echo e(count($liabilities)); ?>),
                    borderWidth: 3,
                    borderColor: 'transparent',
                    hoverBorderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ' ' + ctx.label + ': <?php echo e(auth()->user()->account->currency); ?>' +
                                    ctx.raw.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            }
                        }
                    }
                }
            }
        });
    }
    <?php endif; ?>

});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\liabilities\index.blade.php ENDPATH**/ ?>