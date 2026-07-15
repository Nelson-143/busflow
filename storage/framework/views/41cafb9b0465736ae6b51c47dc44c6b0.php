<?php $__env->startSection('title', 'Customer Debts'); ?>

<?php $__env->startSection('Debts'); ?>


<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Customer Debts</h2>
                <p class="text-muted mt-1 mb-0">Track what customers owe — and collect smarter.</p>
            </div>
            <div class="col-auto ms-auto">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-debtor-modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Add Debtor
                </button>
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

        <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible mb-4" role="alert">
            <div class="d-flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'Super Admin')): ?>
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Active Debts</div>
                        <div class="h1 mb-0"><?php echo e($totalCurrentDebts); ?></div>
                        <div class="text-muted small mt-1">Unpaid or partially paid</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Outstanding Balance</div>
                        <div class="h1 mb-0 text-danger"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($totalValueOfDebt, 2)); ?></div>
                        <div class="text-muted small mt-1">Sum of all remaining balances</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Collected</div>
                        <div class="h1 mb-0 text-success"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($totalAmountReceived, 2)); ?></div>
                        <div class="text-muted small mt-1">All payments received</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Overdue Debts</div>
                        <div class="h1 mb-0">
                            <span class="badge <?php echo e($overdueDebts > 0 ? 'bg-danger' : 'bg-success'); ?> fs-4 px-3 py-2"><?php echo e($overdueDebts); ?></span>
                        </div>
                        <div class="text-muted small mt-1">Past due date, unpaid</div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">All Customer Debts</h3>
                <div class="card-options">
                    <div class="input-group input-group-sm" style="width: 260px;">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7"/><line x1="21" y1="21" x2="15" y2="15"/>
                            </svg>
                        </span>
                        <input type="text" id="search-input" class="form-control" placeholder="Search by name, set or amount…">
                    </div>
                </div>
            </div>

            
            <div class="card-body p-0">
                <ul class="nav nav-tabs px-3 pt-2 border-bottom-0" id="debt-filter-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" data-filter="all">All <span class="badge bg-secondary-lt ms-1"><?php echo e(count($debtsData)); ?></span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-filter="pending">Pending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-filter="due soon">
                            Due Soon
                            <?php if($debtsDueSoon > 0): ?>
                            <span class="badge bg-warning-lt text-warning ms-1"><?php echo e($debtsDueSoon); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-filter="overdue">
                            Overdue
                            <?php if($overdueDebts > 0): ?>
                            <span class="badge bg-danger-lt text-danger ms-1"><?php echo e($overdueDebts); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-filter="paid">Paid <span class="badge bg-success-lt text-success ms-1"><?php echo e($totalPaidDebts); ?></span></a>
                    </li>
                </ul>

                <div class="table-responsive">
                    <table class="table table-vcenter card-table" id="debts-table">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Customer</th>
                                <th>Reference / Set</th>
                                <th>Debt Amount</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $debtsData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $debt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $isOverdueRow = strtolower($debt['status']) === 'overdue';
                                $isPaidRow    = strtolower($debt['status']) === 'paid';
                            ?>
                            <tr data-status="<?php echo e(strtolower($debt['status'])); ?>"
                                data-name="<?php echo e(strtolower($debt['customer_name'] . ' ' . $debt['customer_set'])); ?>">
                                <td class="text-muted"><?php echo e($debt['no']); ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo e($debt['customer_name']); ?></div>
                                    <div class="text-muted small"><?php echo e($debt['created_date']); ?></div>
                                </td>
                                <td class="text-muted"><?php echo e($debt['customer_set']); ?></td>
                                <td>
                                    <span class="fw-medium"><?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($debt['debts_amount'], 2)); ?></span>
                                </td>
                                <td class="text-success fw-medium">
                                    <?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($debt['received_amount'], 2)); ?>

                                </td>
                                <td>
                                    <span class="<?php echo e($debt['balance_amount'] > 0 ? 'text-danger fw-bold' : 'text-success fw-medium'); ?>">
                                        <?php echo e(auth()->user()->account->currency); ?> <?php echo e(number_format($debt['balance_amount'], 2)); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="<?php echo e($isOverdueRow ? 'text-danger fw-bold' : ''); ?>">
                                        <?php echo e(\Carbon\Carbon::parse($debt['due_date'])->format('M d, Y')); ?>

                                    </div>
                                    <?php if($isOverdueRow): ?>
                                        <div class="text-danger small">Overdue!</div>
                                    <?php elseif(!$isPaidRow): ?>
                                        <div class="text-muted small"><?php echo e(\Carbon\Carbon::parse($debt['due_date'])->diffForHumans()); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php switch(strtolower($debt['status'])):
                                        case ('paid'): ?>
                                            <span class="badge bg-success">Paid</span>
                                            <?php break; ?>
                                        <?php case ('overdue'): ?>
                                            <span class="badge bg-danger">Overdue</span>
                                            <?php break; ?>
                                        <?php case ('due soon'): ?>
                                            <span class="badge bg-warning text-dark">Due Soon</span>
                                            <?php break; ?>
                                        <?php default: ?>
                                            <span class="badge bg-secondary">Pending</span>
                                    <?php endswitch; ?>
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <?php if($debt['balance_amount'] > 0): ?>
                                        <button class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#paymentModal"
                                            data-debt-uuid="<?php echo e($debt['uuid']); ?>"
                                            data-debt-name="<?php echo e($debt['customer_name']); ?>"
                                            data-debt-balance="<?php echo e($debt['balance_amount']); ?>">
                                            Pay
                                        </button>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('debts.history', $debt['uuid'])); ?>" class="btn btn-sm btn-outline-secondary">
                                            History
                                        </a>
                                        <form action="<?php echo e(route('debts.destroy', $debt['uuid'])); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Delete this debt record for <?php echo e(addslashes($debt['customer_name'])); ?>? This cannot be undone.')">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9">
                                    <div class="text-center py-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-3" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 10h.01"/><path d="M15 10h.01"/><path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>
                                        </svg>
                                        <h3 class="text-muted">No debts found</h3>
                                        <p class="text-muted">Click "Add Debtor" to start tracking customer debts.</p>
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-debtor-modal">
                                            Add Your First Debtor
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted small">
                    Showing <strong id="visible-count"><?php echo e(count($debtsData)); ?></strong> of <strong><?php echo e(count($debtsData)); ?></strong> entries
                </p>
            </div>
        </div>

    </div>
</div>



<div class="modal modal-blur fade" id="add-debtor-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="<?php echo e(route('debts.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Create Debt Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <div class="d-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12.01" y2="8"/><polyline points="11 12 12 12 12 16 13 16"/>
                            </svg>
                            <div>Create a new debt record for a customer who owes money. Use the reference field to describe what the debt is for.</div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Customer</label>
                            <select name="customer_id" class="form-select">
                                <option value="">— Personal / Walk-in Debt —</option>
                                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($customer->id); ?>"><?php echo e($customer->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="form-hint">Leave blank if no customer profile exists</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Reference / Set</label>
                            <input type="text" name="customer_set" class="form-control <?php $__errorArgs = ['customer_set'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="e.g., Invoice #123, Shop goods, Monthly tab" required>
                            <?php $__errorArgs = ['customer_set'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-hint">A brief description of what this debt is for</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Amount Owed</label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo e(auth()->user()->account->currency); ?></span>
                                <input type="number" name="amount" step="0.01" min="1"
                                    class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="0.00" required>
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
                            <label class="form-label required">Due Date</label>
                            <input type="date" name="due_date"
                                class="form-control <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-hint">When you expect to receive full payment</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Create Debt Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="paymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <form id="paymentForm" method="POST" action="<?php echo e(route('debts.pay')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Record Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="text-muted small">Customer</div>
                        <div class="fw-bold fs-5" id="pay-modal-customer"></div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Remaining Balance</div>
                        <div class="h4 text-danger mb-0" id="pay-modal-balance"></div>
                    </div>
                    <input type="hidden" name="debt_uuid" id="debt_uuid" value="">
                    <div class="mb-3">
                        <label class="form-label required">Amount Paid</label>
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e(auth()->user()->account->currency); ?></span>
                            <input type="number" name="amount_paid" id="amount_paid_input"
                                class="form-control" step="0.01" min="0.01"
                                placeholder="0.00" required>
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


<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Payment Modal ──
    var paymentModal = document.getElementById('paymentModal');
    if (paymentModal) {
        paymentModal.addEventListener('show.bs.modal', function (event) {
            var btn     = event.relatedTarget;
            var uuid    = btn.getAttribute('data-debt-uuid');
            var name    = btn.getAttribute('data-debt-name');
            var balance = parseFloat(btn.getAttribute('data-debt-balance'));

            document.getElementById('debt_uuid').value = uuid;
            document.getElementById('pay-modal-customer').textContent = name;
            document.getElementById('pay-modal-balance').textContent  =
                '<?php echo e(auth()->user()->account->currency); ?>' +
                balance.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            // Cap max at remaining balance
            var input = document.getElementById('amount_paid_input');
            if (input) input.max = balance;
        });
    }

    // ── Combined Search + Filter Tab Logic ──
    function applyFilters() {
        var query        = (document.getElementById('search-input').value || '').trim().toLowerCase();
        var activeTab    = document.querySelector('#debt-filter-tabs .nav-link.active');
        var activeFilter = activeTab ? (activeTab.getAttribute('data-filter') || 'all') : 'all';

        var rows    = document.querySelectorAll('#debts-table tbody tr[data-status]');
        var visible = 0;

        rows.forEach(function (row) {
            var rowName   = row.getAttribute('data-name') || '';
            var rowText   = row.textContent.toLowerCase();
            var rowStatus = row.getAttribute('data-status') || '';

            var matchSearch = query === '' || rowName.includes(query) || rowText.includes(query);
            var matchFilter = activeFilter === 'all' || rowStatus === activeFilter;

            var show = matchSearch && matchFilter;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        var countEl = document.getElementById('visible-count');
        if (countEl) countEl.textContent = visible;
    }

    // Search input
    var searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    // Filter tabs
    document.querySelectorAll('#debt-filter-tabs .nav-link[data-filter]').forEach(function (tab) {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelectorAll('#debt-filter-tabs .nav-link').forEach(function (t) {
                t.classList.remove('active');
            });
            this.classList.add('active');
            applyFilters();
        });
    });

});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\debts\index.blade.php ENDPATH**/ ?>