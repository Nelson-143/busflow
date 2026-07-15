<?php $__env->startSection('title', 'Budget Manager'); ?>

<?php $__env->startSection('content'); ?>


<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Budget Manager</h2>
                <p class="text-muted mt-1 mb-0">Plan your spending. Track it against real cash flow.</p>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/>
                        </svg>
                        Categories
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBudgetModal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        New Budget
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        <?php
            $currency       = auth()->user()->account->currency ?? 'TZS';
            $totalBudget    = $budgets->sum('amount');
            $totalSpent     = $budgets->sum('spent');    // uses model accessor — now safe
            $totalRemaining = $totalBudget - $totalSpent;
            $percentageUsed = $totalBudget > 0 ? ($totalSpent / $totalBudget) * 100 : 0;
        ?>

        
        <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible mb-4" role="alert">
            <div class="d-flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2l4 -4"/>
                </svg>
                <div><?php echo e(session('success')); ?></div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible mb-4" role="alert">
            <div class="d-flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div><?php echo e(session('error')); ?></div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        <?php endif; ?>

        
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    💡 Cash Flow Insight
                </h3>
                <div class="card-options">
                    <span class="badge bg-secondary-lt"><?php echo e(now()->format('F Y')); ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 rounded <?php echo e($cashFlow >= 0 ? 'bg-success-lt' : 'bg-danger-lt'); ?> h-100">
                            <div class="text-muted small fw-medium mb-1">Monthly Revenue</div>
                            <div class="h2 mb-1 <?php echo e($cashFlow >= 0 ? 'text-success' : 'text-danger'); ?>"><?php echo e($currency); ?> <?php echo e(number_format($monthlyRevenue, 2)); ?></div>
                            <div class="text-muted small">From sales this month</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded bg-warning-lt h-100">
                            <div class="text-muted small fw-medium mb-1">Budgeted Expenses (Spent)</div>
                            <div class="h2 mb-1 text-warning"><?php echo e($currency); ?> <?php echo e(number_format($totalSpent, 2)); ?></div>
                            <div class="text-muted small">Tracked across all budgets</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded <?php echo e($cashFlow >= 0 ? 'bg-success-lt' : 'bg-danger-lt'); ?> h-100">
                            <div class="text-muted small fw-medium mb-1">Net Cash Flow</div>
                            <div class="h2 mb-1 <?php echo e($cashFlow >= 0 ? 'text-success' : 'text-danger'); ?>"><?php echo e($currency); ?> <?php echo e(number_format($cashFlow, 2)); ?></div>
                            <div class="text-muted small">Revenue minus all expenses</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <?php if($cashFlow < 0): ?>
                    <div class="alert alert-danger mb-0">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01"/><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"/>
                            </svg>
                            <div>⚠ <strong>Expenses are exceeding revenue.</strong> Review your budgets and cut non-essential spending immediately.</div>
                        </div>
                    </div>
                    <?php elseif($monthlyExpenses > $monthlyRevenue * 0.8): ?>
                    <div class="alert alert-warning mb-0">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <div>⚡ <strong>You're using over 80% of revenue on expenses.</strong> Be cautious with new spending commitments.</div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-success mb-0">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2l4 -4"/>
                            </svg>
                            <div>✅ <strong>Cash flow is healthy.</strong> You have <strong><?php echo e($currency); ?> <?php echo e(number_format(max($cashFlow, 0), 2)); ?></strong> available after expenses this month.</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Budget Allocated</div>
                        <div class="h1 mb-0 text-primary"><?php echo e($currency); ?> <?php echo e(number_format($totalBudget, 2)); ?></div>
                        <div class="text-muted small mt-1"><?php echo e($budgets->count()); ?> active budget<?php echo e($budgets->count() !== 1 ? 's' : ''); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Spent</div>
                        <?php
                            $spentColor = $percentageUsed > 80 ? 'text-danger' : ($percentageUsed > 50 ? 'text-warning' : 'text-success');
                        ?>
                        <div class="h1 mb-0 <?php echo e($spentColor); ?>"><?php echo e($currency); ?> <?php echo e(number_format($totalSpent, 2)); ?></div>
                        <div class="text-muted small mt-1"><?php echo e(number_format($percentageUsed, 1)); ?>% of total budget used</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Remaining Budget</div>
                        <div class="h1 mb-0 <?php echo e($totalRemaining >= 0 ? 'text-success' : 'text-danger'); ?>">
                            <?php if($totalRemaining < 0): ?>–<?php endif; ?><?php echo e($currency); ?> <?php echo e(number_format(abs($totalRemaining), 2)); ?>

                        </div>
                        <div class="text-muted small mt-1">
                            <?php if($totalRemaining < 0): ?>
                                <span class="badge bg-danger-lt text-danger">OVER BUDGET</span>
                            <?php else: ?>
                                Available to spend
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row row-deck row-cards mb-4">

            
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Budget Utilization</h3>
                    </div>
                    <div class="card-body">
                        
                        <?php
                            $overallColor = $percentageUsed > 90 ? 'danger' : ($percentageUsed > 70 ? 'warning' : 'success');
                        ?>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-medium">Overall Budget Usage</span>
                                <span class="badge bg-<?php echo e($overallColor); ?>"><?php echo e(number_format($percentageUsed, 1)); ?>%</span>
                            </div>
                            <div class="progress" style="height: 1rem;">
                                <div class="progress-bar bg-<?php echo e($overallColor); ?>"
                                    style="width: <?php echo e(min($percentageUsed, 100)); ?>%"
                                    role="progressbar"
                                    aria-valuenow="<?php echo e($percentageUsed); ?>"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between text-muted small mt-1">
                                <span><?php echo e($currency); ?> 0</span>
                                <span><?php echo e($currency); ?> <?php echo e(number_format($totalBudget / 2, 0)); ?></span>
                                <span><?php echo e($currency); ?> <?php echo e(number_format($totalBudget, 0)); ?></span>
                            </div>
                        </div>

                        
                        <h4 class="fs-6 fw-bold mb-3">By Category</h4>
                        <?php $__empty_1 = true; $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $budget): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $budgetPct     = $budget->amount > 0 ? min(($budget->spent / $budget->amount) * 100, 150) : 0;
                            $displayPct    = min($budgetPct, 100);
                            $budgetStatus  = $budgetPct > 100 ? 'danger' : ($budgetPct > 80 ? 'warning' : 'success');
                            $budgetRemain  = $budget->amount - $budget->spent;
                        ?>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-xs bg-<?php echo e($budgetStatus); ?>-lt text-<?php echo e($budgetStatus); ?> me-2">
                                        <?php echo e(strtoupper(substr($budget->category->name ?? 'B', 0, 2))); ?>

                                    </span>
                                    <div>
                                        <div class="fw-medium"><?php echo e($budget->category->name ?? 'Unknown'); ?></div>
                                        <div class="text-muted small">
                                            <?php echo e(\Carbon\Carbon::parse($budget->start_date)->format('M d')); ?> – <?php echo e(\Carbon\Carbon::parse($budget->end_date)->format('M d, Y')); ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="small fw-medium"><?php echo e($currency); ?> <?php echo e(number_format($budget->spent, 2)); ?> <span class="text-muted">/ <?php echo e(number_format($budget->amount, 2)); ?></span></div>
                                    <?php if($budgetPct > 100): ?>
                                    <span class="badge bg-danger-lt text-danger small">Over Budget!</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-<?php echo e($budgetStatus); ?>"
                                    style="width: <?php echo e($displayPct); ?>%"
                                    role="progressbar"></div>
                            </div>
                            <div class="d-flex justify-content-between text-muted small mt-1">
                                <span><?php echo e(number_format($budgetPct, 1)); ?>% used</span>
                                <span class="<?php echo e($budgetRemain < 0 ? 'text-danger' : 'text-success'); ?>">
                                    <?php if($budgetRemain < 0): ?>–<?php endif; ?><?php echo e($currency); ?> <?php echo e(number_format(abs($budgetRemain), 2)); ?> <?php echo e($budgetRemain < 0 ? 'over' : 'left'); ?>

                                </span>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty">
                            <div class="empty-img">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/>
                                </svg>
                            </div>
                            <p class="empty-title">No budgets created yet</p>
                            <p class="empty-subtitle text-muted">Create a budget to start tracking your spending.</p>
                            <div class="empty-action">
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createBudgetModal">Create First Budget</button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Spending Trend</h3>
                    </div>
                    <div class="card-body">
                        <div style="position:relative; height:200px;">
                            <canvas id="growthChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header py-2">
                        <h4 class="card-title fs-6 mb-0">Quick Stats</h4>
                    </div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <span class="text-muted small">Active Budgets</span>
                            <span class="badge bg-primary rounded-pill"><?php echo e($budgets->count()); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <span class="text-muted small">Categories</span>
                            <span class="badge bg-info rounded-pill"><?php echo e($budgetCategories->count()); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <span class="text-muted small">Avg. Usage</span>
                            <span class="badge <?php echo e($percentageUsed > 75 ? 'bg-warning' : 'bg-success'); ?> rounded-pill"><?php echo e(number_format($percentageUsed, 0)); ?>%</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <span class="text-muted small">Monthly Revenue</span>
                            <span class="text-success small fw-bold"><?php echo e($currency); ?> <?php echo e(number_format($monthlyRevenue, 2)); ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Budget Details</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th style="width:40px">#</th>
                            <th>Category</th>
                            <th>Period</th>
                            <th class="text-end">Allocated</th>
                            <th class="text-end">Spent</th>
                            <th class="text-end">Remaining</th>
                            <th class="text-center" style="width:120px">Usage</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $budget): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $pct       = $budget->amount > 0 ? min(($budget->spent / $budget->amount) * 100, 150) : 0;
                            $dpct      = min($pct, 100);
                            $status    = $pct > 100 ? 'danger' : ($pct > 80 ? 'warning' : 'success');
                            $remaining = $budget->amount - $budget->spent;
                            $now       = \Carbon\Carbon::now();
                            $endDate   = \Carbon\Carbon::parse($budget->end_date);
                            $isPeriodActive = $now->between(\Carbon\Carbon::parse($budget->start_date), $endDate);
                            $isExpired      = $endDate->isPast();
                            $endsSoon       = !$isExpired && $endDate->diffInDays($now) <= 7;
                        ?>
                        <tr>
                            <td class="text-muted"><?php echo e($index + 1); ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-xs bg-<?php echo e($status); ?>-lt text-<?php echo e($status); ?> me-2">
                                        <?php echo e(strtoupper(substr($budget->category->name ?? 'B', 0, 2))); ?>

                                    </span>
                                    <div class="fw-medium"><?php echo e($budget->category->name ?? 'Unknown'); ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="small"><?php echo e(\Carbon\Carbon::parse($budget->start_date)->format('M d, Y')); ?></div>
                                <div class="small text-muted">→ <?php echo e(\Carbon\Carbon::parse($budget->end_date)->format('M d, Y')); ?></div>
                                <div class="mt-1">
                                    <?php if($isExpired): ?>
                                        <span class="badge bg-secondary-lt text-muted">Expired</span>
                                    <?php elseif($endsSoon): ?>
                                        <span class="badge bg-warning-lt text-warning">Ends Soon</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-lt text-success">Active</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-end fw-medium"><?php echo e($currency); ?> <?php echo e(number_format($budget->amount, 2)); ?></td>
                            <td class="text-end <?php echo e($pct > 100 ? 'text-danger fw-bold' : ''); ?>"><?php echo e($currency); ?> <?php echo e(number_format($budget->spent, 2)); ?></td>
                            <td class="text-end fw-bold <?php echo e($remaining >= 0 ? 'text-success' : 'text-danger'); ?>">
                                <?php if($remaining < 0): ?>–<?php endif; ?><?php echo e($currency); ?> <?php echo e(number_format(abs($remaining), 2)); ?>

                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <div class="progress progress-sm flex-grow-1" style="max-width:70px;">
                                        <div class="progress-bar bg-<?php echo e($status); ?>" style="width: <?php echo e($dpct); ?>%"></div>
                                    </div>
                                    <span class="small text-muted"><?php echo e(number_format($pct, 0)); ?>%</span>
                                </div>
                            </td>
                            <td>
                                <form action="<?php echo e(route('budgets.destroy', $budget->id)); ?>" method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete this budget? This cannot be undone.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="tooltip" title="Delete budget">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty py-5">
                                    <div class="empty-img">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/><path d="M7 15h2"/><path d="M11 15h4"/>
                                        </svg>
                                    </div>
                                    <p class="empty-title">No budgets found</p>
                                    <p class="empty-subtitle text-muted">Create your first budget to start tracking expenses against your revenue.</p>
                                    <div class="empty-action">
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBudgetModal">
                                            Create Budget
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>



<div class="modal modal-blur fade" id="categoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <form action="<?php echo e(route('budget-categories.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Add Budget Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Category Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g., Marketing, Operations, Salaries" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="createBudgetModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="<?php echo e(route('budgets.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Create New Budget</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <div class="d-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12.01" y2="8"/><polyline points="11 12 12 12 12 16 13 16"/>
                            </svg>
                            <div class="small">Set start/end dates to define the budget period. Expenses in this category during this period will be tracked automatically.</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Category</label>
                        <select name="budget_category_id" class="form-select" required>
                            <option value="" disabled selected>Select category</option>
                            <?php $__currentLoopData = $budgetCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php if($budgetCategories->isEmpty()): ?>
                        <div class="form-hint text-warning">No categories yet. Create one first using the "Categories" button.</div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Allocated Amount</label>
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e($currency); ?></span>
                            <input type="number" name="amount" class="form-control" min="0.01" step="0.01" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label required">Start Date</label>
                            <input type="date" name="start_date" class="form-control"
                                value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label required">End Date</label>
                            <input type="date" name="end_date" class="form-control"
                                value="<?php echo e(now()->endOfMonth()->format('Y-m-d')); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Create Budget
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // ── Spending Trend Chart ──
    var ctx = document.getElementById('growthChart');
    if (ctx) {
        <?php if(!empty($growthData['values']) && count(array_filter($growthData['values'])) > 0): ?>
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($growthData['dates']); ?>,
                datasets: [{
                    label: 'Budget Amount',
                    data: <?php echo json_encode($growthData['values']); ?>,
                    borderColor: '#7ed957',
                    backgroundColor: 'rgba(126,217,87,0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#7ed957'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (v) {
                                return '<?php echo e($currency); ?> ' + v.toLocaleString();
                            }
                        },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    }
                }
            }
        });
        <?php else: ?>
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    data: [0, 0, 0, 0, 0, 0],
                    borderColor: '#e2e8f0',
                    borderDash: [5, 5],
                    borderWidth: 2,
                    pointRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { display: false }, y: { display: false } }
            }
        });
        <?php endif; ?>
    }

});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\budgets\index.blade.php ENDPATH**/ ?>