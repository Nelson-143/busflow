<?php $__env->startSection('title', 'Expense Reconciliation'); ?>

<?php $__env->startSection('content'); ?>
<?php ($expenseRoutePrefix = request()->routeIs('owner.*') ? 'owner' : (request()->routeIs('dispatcher.*') ? 'dispatcher' : 'finance')); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Expense Approval and Reimbursement</h2>
                <div class="text-secondary">Compare uploaded receipts with driver-entered expenses before approval.</div>
            </div>
            <div class="col-auto">
                <a href="<?php echo e($createRoute); ?>" class="btn btn-primary">New expense</a>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.finance.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <form class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <?php $__currentLoopData = ['pending','approved','rejected','reimbursed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php if(request('status')===$status): echo 'selected'; endif; ?>><?php echo e(ucfirst($status)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-auto"><button class="btn">Filter</button></div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Expense</th>
                            <th>Trip</th>
                            <th>Receipt reconciliation</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <a class="fw-semibold text-reset" href="<?php echo e(route($expenseRoutePrefix.'.expenses.show', $expense)); ?>"><?php echo e($expense->category_label); ?></a>
                                    <div class="text-secondary"><?php echo e($expense->driver?->name ?: ($expense->createdBy?->name ?: 'Company expense')); ?></div>
                                    <div class="d-flex gap-1 flex-wrap my-1">
                                        <span class="badge bg-blue-lt"><?php echo e($expense->expense_method_label); ?></span>
                                        <span class="badge bg-secondary-lt"><?php echo e($expense->approval_workflow_label); ?> approval</span>
                                        <?php if($expense->status === 'pending'): ?>
                                            <span class="badge bg-orange-lt">Waiting for <?php echo e($expense->current_approval_step_label); ?></span>
                                        <?php endif; ?>
                                        <span class="badge bg-green-lt"><?php echo e(ucwords(str_replace('_', ' ', $expense->source_role ?? 'staff'))); ?></span>
                                    </div>
                                    <?php if($expense->supplier_name): ?><div class="text-secondary small">Supplier: <?php echo e($expense->supplier_name); ?></div><?php endif; ?>
                                    <div class="text-secondary small"><?php echo e($expense->description ?: 'No description'); ?></div>
                                    <?php if($expense->fraud_flag): ?>
                                        <div class="text-danger small"><?php echo e($expense->fraud_reason); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($expense->trip?->trip_number ?: 'No trip'); ?></div>
                                    <div class="text-secondary"><?php echo e($expense->vehicle?->registration_number ?: $expense->trip?->vehicle?->registration_number); ?></div>
                                    <?php if($expense->maintenanceLog): ?>
                                        <div class="text-secondary small"><?php echo e(ucwords(str_replace('_', ' ', $expense->maintenanceLog->service_type))); ?></div>
                                    <?php endif; ?>
                                    <div class="text-secondary small"><?php echo e($expense->expense_date?->format('M d, Y')); ?></div>
                                </td>
                                <td style="min-width: 300px;">
                                    <div class="d-flex gap-2 align-items-start">
                                        <?php if($expense->receipt_photo_url): ?>
                                            <a href="<?php echo e(asset($expense->receipt_photo_url)); ?>" target="_blank" class="avatar rounded" style="background-image:url('<?php echo e(asset($expense->receipt_photo_url)); ?>')" aria-label="Open receipt"></a>
                                        <?php else: ?>
                                            <span class="avatar rounded bg-secondary-lt">NO</span>
                                        <?php endif; ?>
                                        <div>
                                            <span class="badge bg-<?php echo e($expense->receipt_reconciliation_badge); ?>-lt"><?php echo e(str_replace('_', ' ', $expense->receipt_reconciliation_status)); ?></span>
                                            <div class="text-secondary small">Receipt: <?php echo e($expense->receipt_number ?: 'not entered'); ?></div>
                                            <?php $__currentLoopData = $expense->receipt_reconciliation_notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="text-danger small"><?php echo e($note); ?></div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($expense->trip_advance): ?>
                                                <div class="text-secondary small mt-1">Advance: <?php echo e($expense->trip_advance->currency); ?> <?php echo e(number_format((float) $expense->trip_advance->amount)); ?></div>
                                                <div class="text-secondary small">Approved used: <?php echo e(number_format((float) $expense->trip_approved_expense_total)); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="fw-semibold"><?php echo e($expense->currency); ?> <?php echo e(number_format((float)$expense->amount)); ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($expense->status_badge); ?>-lt"><?php echo e($expense->status); ?></span>
                                </td>
                                <td style="min-width:300px">
                                    <div class="d-flex gap-2 flex-wrap mb-2">
                                        <a class="btn btn-sm" href="<?php echo e(route($expenseRoutePrefix.'.expenses.show', $expense)); ?>">Details</a>
                                        <a class="btn btn-sm" href="<?php echo e(route($expenseRoutePrefix.'.expenses.edit', $expense)); ?>">Edit</a>
                                        <a class="btn btn-sm" target="_blank" href="<?php echo e(route('finance.expenses.print', [$expense, 'thermal'])); ?>">Thermal</a>
                                        <a class="btn btn-sm" target="_blank" href="<?php echo e(route('finance.expenses.print', [$expense, 'full'])); ?>">PDF</a>
                                        <?php if($expense->status !== 'reimbursed'): ?>
                                            <form method="POST" action="<?php echo e(route($expenseRoutePrefix.'.expenses.destroy', $expense)); ?>" onsubmit="return confirm('Delete this expense record?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($expense->status === 'pending'): ?>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <form method="POST" action="<?php echo e(route('finance.expenses.approve',$expense)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <button class="btn btn-sm btn-primary" <?php if((float)$expense->amount > $approvalLimit || in_array($expense->receipt_reconciliation_status, ['missing', 'review'], true)): echo 'disabled'; endif; ?>>Approve</button>
                                            </form>
                                            <button class="btn btn-sm" data-bs-toggle="collapse" data-bs-target="#reject-<?php echo e($expense->id); ?>">Reject</button>
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#escalate-<?php echo e($expense->id); ?>">Escalate</button>
                                        </div>
                                        <div class="collapse mt-2" id="reject-<?php echo e($expense->id); ?>">
                                            <form method="POST" action="<?php echo e(route('finance.expenses.reject',$expense)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <textarea name="reason" class="form-control mb-2" rows="2" required placeholder="Rejection reason"></textarea>
                                                <button class="btn btn-sm btn-danger">Confirm reject</button>
                                            </form>
                                        </div>
                                        <div class="collapse mt-2" id="escalate-<?php echo e($expense->id); ?>">
                                            <form method="POST" action="<?php echo e(route('finance.expenses.escalate',$expense)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <textarea name="recommendation" class="form-control mb-2" rows="2" required placeholder="Recommendation for owner"></textarea>
                                                <button class="btn btn-sm btn-outline-danger">Send to owner</button>
                                            </form>
                                        </div>
                                    <?php elseif($expense->status === 'approved'): ?>
                                        <form method="POST" action="<?php echo e(route('finance.expenses.reimburse',$expense)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button class="btn btn-sm">Mark reimbursed</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-secondary">Closed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="text-center text-secondary py-4">No expenses found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer"><?php echo e($expenses->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\expenses\index.blade.php ENDPATH**/ ?>