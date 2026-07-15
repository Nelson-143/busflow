<?php $__env->startSection('title', 'Expense Management'); ?>

<?php $__env->startSection('matumizi'); ?>


<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Expense Management</h2>
                <p class="text-muted mt-1 mb-0">Track every shilling you spend — know when it hurts.</p>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/>
                        </svg>
                        Manage Categories
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Add Expense
                    </button>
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

        
        <?php if($cashFlow < 0): ?>
        <div class="alert alert-danger alert-dismissible mb-4" role="alert">
            <div class="d-flex align-items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01"/><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"/>
                </svg>
                <div>
                    <strong>⚠ You're spending MORE than you're earning this month!</strong>
                    <div class="mt-1 small d-flex flex-wrap gap-3">
                        <span>Revenue: <strong><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($monthlyRevenue, 2)); ?></strong></span>
                        <span>Expenses: <strong><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($thisMonthExpenses, 2)); ?></strong></span>
                        <span class="text-danger">Deficit: <strong><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format(abs($cashFlow), 2)); ?></strong></span>
                    </div>
                    <div class="mt-1 small text-muted">Review your largest expense categories and reduce where possible.</div>
                </div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        <?php elseif($thisMonthExpenses > 0 && $monthlyRevenue > 0 && ($thisMonthExpenses / $monthlyRevenue) > 0.7): ?>
        <div class="alert alert-warning alert-dismissible mb-4" role="alert">
            <div class="d-flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>⚡ <strong>Expenses are over 70% of this month's revenue.</strong> Consider reviewing your spending to improve cash flow.</div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        <?php endif; ?>

        
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">This Month's Expenses</div>
                        <div class="h1 mb-0 text-danger"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($thisMonthExpenses, 2)); ?></div>
                        <div class="text-muted small mt-1">Spent in <?php echo e(now()->format('F Y')); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Monthly Revenue</div>
                        <div class="h1 mb-0 text-success"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($monthlyRevenue, 2)); ?></div>
                        <div class="text-muted small mt-1">From sales this month</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Net Cash Flow</div>
                        <div class="h1 mb-0 <?php echo e($cashFlow >= 0 ? 'text-success' : 'text-danger'); ?>">
                            <?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($cashFlow, 2)); ?>

                        </div>
                        <div class="text-muted small mt-1">Revenue minus expenses</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Active Budgets</div>
                        <div class="h1 mb-0"><?php echo e($budgets->count()); ?></div>
                        <div class="text-muted small mt-1">Budgets tracking expenses</div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row row-deck row-cards mb-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">30-Day Expense Trend</h3>
                    </div>
                    <div class="card-body">
                        <div style="position:relative; height:160px;">
                            <?php if($expenseTrendsData->count() > 0): ?>
                            <canvas id="expenseTrendsChart"></canvas>
                            <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                <div class="text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2" width="48" height="48" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="19" x2="20" y2="19"/><polyline points="4 15 8 9 12 11 16 6 20 10"/>
                                    </svg>
                                    <p class="small mb-0">No expense data in the last 30 days</p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">By Category</h3>
                    </div>
                    <div class="card-body">
                        <?php if($expenseCategoryNames->count() > 0): ?>
                        <?php $catColors = ['#4299e1','#f56565','#ecc94b','#48bb78','#a0aec0','#9f7aea','#ed8936','#38b2ac']; ?>
                        <canvas id="categoryChart" height="180"></canvas>
                        <div class="mt-3">
                            <?php $__currentLoopData = $expenseCategoryNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $catName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2 flex-shrink-0" style="width:10px;height:10px;border-radius:50%;background:<?php echo e($catColors[$i % count($catColors)]); ?>;"></div>
                                <div class="flex-fill text-truncate small"><?php echo e($catName); ?></div>
                                <div class="text-muted small ms-2"><?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($expenseTotals[$i] ?? 0, 0)); ?></div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <p class="small">No category data yet</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.414 4.414v7l-6 2v-8.5l-4.48 -4.928a2 2 0 0 1 -.52 -1.345v-2.227z"/>
                    </svg>
                    Filter Expenses
                </h3>
            </div>
            <div class="card-body">
                <form method="GET" action="<?php echo e(route('expenses.index')); ?>">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select name="expense_category_id" class="form-select">
                                <option value="">All Categories</option>
                                <?php $__currentLoopData = $expenseCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>" <?php echo e(request('expense_category_id') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Budget</label>
                            <select name="budget_id" class="form-select">
                                <option value="">All Budgets</option>
                                <option value="none" <?php echo e(request('budget_id') == 'none' ? 'selected' : ''); ?>>Unlinked</option>
                                <?php $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bgt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($bgt->id); ?>" <?php echo e(request('budget_id') == $bgt->id ? 'selected' : ''); ?>>
                                    <?php echo e($bgt->category->name ?? 'Budget'); ?> (ends <?php echo e(\Carbon\Carbon::parse($bgt->end_date)->format('M Y')); ?>)
                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">From</label>
                            <input type="date" name="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">To</label>
                            <input type="date" name="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">Apply</button>
                            <a href="<?php echo e(route('expenses.index')); ?>" class="btn btn-outline-secondary">Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'Super Admin')): ?>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Expense Records</h3>
                <div class="card-options">
                    <span class="badge bg-secondary-lt"><?php echo e($expenses->total()); ?> record<?php echo e($expenses->total() !== 1 ? 's' : ''); ?></span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th style="width:40px">#</th>
                            <th>Category</th>
                            <th>Linked Budget</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Receipt</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-muted"><?php echo e($loop->iteration + ($expenses->currentPage() - 1) * $expenses->perPage()); ?></td>
                            <td>
                                <span class="badge bg-blue-lt"><?php echo e($expense->category->name ?? '—'); ?></span>
                            </td>
                            <td>
                                <?php if($expense->budget && $expense->budget->category): ?>
                                    <span class="badge bg-primary-lt text-primary small"><?php echo e($expense->budget->category->name); ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($expense->amount, 2)); ?></td>
                            <td>
                                <?php if($expense->description): ?>
                                <span data-bs-toggle="tooltip" title="<?php echo e($expense->description); ?>">
                                    <?php echo e(\Illuminate\Support\Str::limit($expense->description, 40)); ?>

                                </span>
                                <?php else: ?>
                                <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div><?php echo e(\Carbon\Carbon::parse($expense->expense_date)->format('M d, Y')); ?></div>
                                <div class="text-muted small"><?php echo e(\Carbon\Carbon::parse($expense->expense_date)->diffForHumans()); ?></div>
                            </td>
                            <td>
                                <?php if($expense->attachment): ?>
                                <a href="<?php echo e(asset('storage/' . $expense->attachment)); ?>" class="btn btn-sm btn-outline-secondary" target="_blank">View</a>
                                <?php else: ?>
                                <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteExpense('<?php echo e($expense->id); ?>')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty py-5">
                                    <div class="empty-img">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="5" y="3" width="14" height="18" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="13" y2="15"/>
                                        </svg>
                                    </div>
                                    <p class="empty-title">No expenses found</p>
                                    <p class="empty-subtitle text-muted">Try adjusting your filters or add a new expense.</p>
                                    <div class="empty-action">
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">Add Expense</button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($expenses->hasPages()): ?>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted small">Showing <?php echo e($expenses->firstItem()); ?>–<?php echo e($expenses->lastItem()); ?> of <?php echo e($expenses->total()); ?> expenses</p>
                <div class="ms-auto"><?php echo e($expenses->appends(request()->query())->links()); ?></div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</div>



<div class="modal modal-blur fade" id="addExpenseModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="<?php echo e(route('expenses.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Add Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if($budgets->count() > 0): ?>
                    <div class="alert alert-info mb-4">
                        <div class="d-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12.01" y2="8"/><polyline points="11 12 12 12 12 16 13 16"/>
                            </svg>
                            <div>Link this expense to a budget to automatically track your budget usage.</div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Category</label>
                            <select name="expense_category_id" class="form-select <?php $__errorArgs = ['expense_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="" disabled selected>Select category</option>
                                <?php $__currentLoopData = $expenseCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>" <?php echo e(old('expense_category_id') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['expense_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link to Budget <span class="text-muted">(optional)</span></label>
                            <select name="budget_id" class="form-select">
                                <option value="">— No Budget —</option>
                                <?php $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bgt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($bgt->id); ?>">
                                    <?php echo e($bgt->category->name ?? 'Budget'); ?> — <?php echo e(auth()->user()->account->currency); ?><?php echo e(number_format($bgt->amount, 0)); ?> (ends <?php echo e(\Carbon\Carbon::parse($bgt->end_date)->format('M d, Y')); ?>)
                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="form-hint">Only active budgets shown</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo e(auth()->user()->account->currency); ?></span>
                                <input type="number" name="amount" step="0.01" min="0.01"
                                    class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="0.00" value="<?php echo e(old('amount')); ?>" required>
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
                            <label class="form-label required">Expense Date</label>
                            <input type="date" name="expense_date"
                                class="form-control <?php $__errorArgs = ['expense_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                value="<?php echo e(old('expense_date', now()->format('Y-m-d'))); ?>" required>
                            <?php $__errorArgs = ['expense_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description <span class="text-muted">(optional)</span></label>
                            <textarea name="description" class="form-control" rows="2"
                                placeholder="What was this expense for?"><?php echo e(old('description')); ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Receipt / Attachment <span class="text-muted">(optional)</span></label>
                            <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                            <div class="form-hint">JPG, PNG or PDF, max 2MB</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Save Expense
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="categoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <form action="<?php echo e(route('expense-categories.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Add Expense Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Category Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g., Rent, Utilities, Salaries" required>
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


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // ── 30-Day Expense Trend Chart ──
    var trendCtx = document.getElementById('expenseTrendsChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($expenseTrendsData->pluck('date')); ?>,
                datasets: [{
                    label: 'Expenses',
                    data: <?php echo json_encode($expenseTrendsData->pluck('total')->map(fn($v) => round($v, 2))); ?>,
                    borderColor: '#f56565',
                    backgroundColor: 'rgba(245,101,101,0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 3,
                    pointBackgroundColor: '#f56565'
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
                                return '<?php echo e(auth()->user()->account->currency); ?>' + v.toLocaleString();
                            }
                        },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    }
                }
            }
        });
    }

    // ── Category Doughnut Chart ──
    var catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        var catColors = ['#4299e1','#f56565','#ecc94b','#48bb78','#a0aec0','#9f7aea','#ed8936','#38b2ac'];
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($expenseCategoryNames); ?>,
                datasets: [{
                    data: <?php echo json_encode($expenseTotals->map(fn($v) => round($v, 2))); ?>,
                    backgroundColor: catColors.slice(0, <?php echo e($expenseCategoryNames->count()); ?>),
                    borderWidth: 2,
                    borderColor: 'transparent'
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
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

    // ── Delete expense via fetch ──
    window.deleteExpense = function (id) {
        if (!confirm('Delete this expense? This cannot be undone.')) return;
        fetch('/expenses/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        }).then(function (r) {
            if (r.ok) { location.reload(); }
            else { alert('Failed to delete expense. Please try again.'); }
        });
    };

});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\expenses\index.blade.php ENDPATH**/ ?>