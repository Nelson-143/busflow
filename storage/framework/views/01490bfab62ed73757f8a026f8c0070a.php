<?php $__env->startSection('title', 'Dispatcher Expenses'); ?>

<?php $__env->startSection('content'); ?>
<?php ($currency = auth()->user()->tenant?->settings['currency'] ?? 'TZS'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">Expense Approval</h2><div class="text-secondary">Approval limit: <?php echo e($currency); ?> <?php echo e(number_format($approvalLimit)); ?> per expense</div></div><div class="col-auto"><a href="<?php echo e($createRoute); ?>" class="btn btn-primary">New expense</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <?php echo $__env->make('company.dispatcher.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="card"><div class="table-responsive"><table class="table table-vcenter card-table">
        <thead><tr><th>Expense</th><th>Trip</th><th>Driver</th><th>Receipt check</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <a class="fw-semibold text-reset" href="<?php echo e(route('dispatcher.expenses.show', $expense)); ?>"><?php echo e($expense->category_label); ?></a>
                        <div class="d-flex gap-1 flex-wrap my-1">
                            <span class="badge bg-blue-lt"><?php echo e($expense->expense_method_label); ?></span>
                            <span class="badge bg-secondary-lt"><?php echo e($expense->approval_workflow_label); ?> approval</span>
                            <?php if($expense->status === 'pending'): ?>
                                <span class="badge bg-orange-lt">Waiting for <?php echo e($expense->current_approval_step_label); ?></span>
                            <?php endif; ?>
                            <span class="badge bg-green-lt"><?php echo e(ucwords(str_replace('_', ' ', $expense->source_role ?? 'staff'))); ?></span>
                        </div>
                        <?php if($expense->supplier_name): ?><div class="text-secondary small">Supplier: <?php echo e($expense->supplier_name); ?></div><?php endif; ?>
                        <div class="text-secondary"><?php echo e($expense->description ?: 'No description'); ?></div>
                    </td>
                    <td><?php echo e($expense->trip?->trip_number ?: 'No trip'); ?><br><span class="text-secondary"><?php echo e($expense->vehicle?->registration_number ?: $expense->trip?->vehicle?->registration_number); ?></span><?php if($expense->maintenanceLog): ?><div class="text-secondary small"><?php echo e(ucwords(str_replace('_', ' ', $expense->maintenanceLog->service_type))); ?></div><?php endif; ?></td>
                    <td><?php echo e($expense->driver?->name); ?></td>
                    <td style="min-width: 260px;">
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
                            </div>
                        </div>
                    </td>
                    <td>
                        <?php echo e($expense->currency); ?> <?php echo e(number_format((float) $expense->amount, 2)); ?>

                        <?php if($expense->trip_advance): ?>
                            <div class="text-secondary small">Advance: <?php echo e($expense->trip_advance->currency); ?> <?php echo e(number_format((float) $expense->trip_advance->amount)); ?></div>
                            <div class="text-secondary small">Approved used: <?php echo e(number_format((float) $expense->trip_approved_expense_total)); ?></div>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-<?php echo e($expense->status_badge); ?>-lt"><?php echo e($expense->status); ?></span><?php if($expense->fraud_flag): ?><span class="badge bg-danger-lt ms-1">flagged</span><?php endif; ?></td>
                    <td style="min-width: 260px;">
                        <?php if($expense->status === 'pending'): ?>
                            <div class="d-flex gap-2 flex-wrap">
                                <a class="btn btn-sm" href="<?php echo e(route('dispatcher.expenses.show', $expense)); ?>">Details</a>
                                <form method="POST" action="<?php echo e(route('dispatcher.expenses.approve', $expense)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm btn-primary" <?php if((float) $expense->amount > $approvalLimit || in_array($expense->receipt_reconciliation_status, ['missing', 'review'], true)): echo 'disabled'; endif; ?>>Approve</button></form>
                                <button class="btn btn-sm" data-bs-toggle="collapse" data-bs-target="#reject-<?php echo e($expense->id); ?>">Reject</button>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#flag-<?php echo e($expense->id); ?>">Flag</button>
                            </div>
                            <div class="collapse mt-2" id="reject-<?php echo e($expense->id); ?>"><form method="POST" action="<?php echo e(route('dispatcher.expenses.reject', $expense)); ?>"><?php echo csrf_field(); ?><textarea name="fraud_reason" class="form-control mb-2" rows="2" placeholder="Reason for rejection" required></textarea><button class="btn btn-sm btn-danger">Confirm reject</button></form></div>
                            <div class="collapse mt-2" id="flag-<?php echo e($expense->id); ?>"><form method="POST" action="<?php echo e(route('dispatcher.expenses.flag', $expense)); ?>"><?php echo csrf_field(); ?><textarea name="fraud_reason" class="form-control mb-2" rows="2" placeholder="Why this needs review" required></textarea><button class="btn btn-sm btn-outline-danger">Escalate</button></form></div>
                        <?php else: ?>
                            <span class="text-secondary">Closed</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-secondary py-4">No expenses submitted.</td></tr>
            <?php endif; ?>
        </tbody>
    </table></div><div class="card-footer"><?php echo e($expenses->links()); ?></div></div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\expenses\index.blade.php ENDPATH**/ ?>