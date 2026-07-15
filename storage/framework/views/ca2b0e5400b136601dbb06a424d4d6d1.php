<?php $__env->startSection('title', 'Expense Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Expense details</div>
                <h2 class="page-title"><?php echo e($expense->category_label); ?></h2>
                <div class="text-secondary"><?php echo e($expense->currency); ?> <?php echo e(number_format((float) $expense->amount, 2)); ?> · <?php echo e($expense->expense_date?->format('M d, Y')); ?></div>
            </div>
            <div class="col-auto">
                <div class="btn-list">
                    <a href="<?php echo e($backRoute); ?>" class="btn">Back</a>
                    <a href="<?php echo e($editRoute); ?>" class="btn">Edit</a>
                    <?php if($expense->status !== 'reimbursed'): ?>
                        <form method="POST" action="<?php echo e($deleteRoute); ?>" onsubmit="return confirm('Delete this expense record?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-outline-danger">Delete</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Expense record</h3></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4"><div class="subheader">Status</div><span class="badge bg-<?php echo e($expense->status_badge); ?>-lt"><?php echo e(ucfirst($expense->status)); ?></span></div>
                            <div class="col-md-4"><div class="subheader">Method</div><?php echo e($expense->expense_method_label); ?></div>
                            <div class="col-md-4">
                                <div class="subheader">Approval</div>
                                <?php echo e($expense->approval_workflow_label); ?>

                                <?php if($expense->status === 'pending'): ?>
                                    <div class="text-secondary">Waiting for <?php echo e($expense->current_approval_step_label); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4"><div class="subheader">Created by</div><?php echo e($expense->createdBy?->name ?: 'System'); ?><div class="text-secondary"><?php echo e(ucwords(str_replace('_', ' ', $expense->source_role ?? 'staff'))); ?></div></div>
                            <div class="col-md-4"><div class="subheader">Approved by</div><?php echo e($expense->approvedBy?->name ?: 'Not approved'); ?><div class="text-secondary"><?php echo e($expense->approved_at?->format('M d, Y H:i')); ?></div></div>
                            <div class="col-md-4"><div class="subheader">Supplier / station</div><?php echo e($expense->supplier_name ?: 'Not recorded'); ?></div>
                            <div class="col-12"><div class="subheader">Notes</div><div class="text-secondary" style="white-space: pre-line;"><?php echo e($expense->description ?: 'No notes recorded.'); ?></div></div>
                            <?php if($expense->fraud_flag || $expense->fraud_reason): ?>
                                <div class="col-12"><div class="alert alert-warning mb-0"><?php echo e($expense->fraud_reason ?: 'This expense needs review.'); ?></div></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header"><h3 class="card-title">Linked operations</h3></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="subheader">Vehicle</div>
                                <div class="fw-semibold"><?php echo e($expense->vehicle?->registration_number ?: $expense->trip?->vehicle?->registration_number ?: 'No vehicle linked'); ?></div>
                                <div class="text-secondary"><?php echo e($expense->vehicle?->type ?: $expense->trip?->vehicle?->type); ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Trip</div>
                                <div class="fw-semibold"><?php echo e($expense->trip?->trip_number ?: 'Not trip-specific'); ?></div>
                                <div class="text-secondary"><?php echo e($expense->trip?->origin_location); ?><?php echo e($expense->trip ? ' to '.$expense->trip?->destination_location : ''); ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Driver</div>
                                <div class="fw-semibold"><?php echo e($expense->driver?->name ?: $expense->trip?->driver?->name ?: 'No driver linked'); ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Maintenance</div>
                                <div class="fw-semibold"><?php echo e($expense->maintenanceLog ? ucwords(str_replace('_', ' ', $expense->maintenanceLog->service_type)) : 'No maintenance job linked'); ?></div>
                                <div class="text-secondary"><?php echo e($expense->maintenanceLog?->status); ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Workshop request</div>
                                <div class="fw-semibold"><?php echo e($expense->workshopRequest?->request_number ?: 'No workshop request linked'); ?></div>
                                <div class="text-secondary"><?php echo e($expense->workshopRequest?->status); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Receipt check</h3></div>
                    <div class="card-body">
                        <span class="badge bg-<?php echo e($expense->receipt_reconciliation_badge); ?>-lt mb-2"><?php echo e(str_replace('_', ' ', $expense->receipt_reconciliation_status)); ?></span>
                        <div class="text-secondary mb-3">Receipt number: <?php echo e($expense->receipt_number ?: 'not entered'); ?></div>
                        <?php $__currentLoopData = $expense->receipt_reconciliation_notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="text-danger small"><?php echo e($note); ?></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($expense->receipt_photo_url): ?>
                            <a href="<?php echo e(asset($expense->receipt_photo_url)); ?>" target="_blank">
                                <img src="<?php echo e(asset($expense->receipt_photo_url)); ?>" alt="Receipt" class="img-fluid rounded border mt-3">
                            </a>
                        <?php else: ?>
                            <div class="empty mt-3"><div class="empty-title">No receipt photo</div></div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if($expense->trip_advance): ?>
                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">Advance position</h3></div>
                        <div class="card-body">
                            <div class="subheader">Advance</div>
                            <div class="h3"><?php echo e($expense->trip_advance->currency); ?> <?php echo e(number_format((float) $expense->trip_advance->amount)); ?></div>
                            <div class="text-secondary">Approved used: <?php echo e(number_format((float) $expense->trip_approved_expense_total)); ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\expenses\show.blade.php ENDPATH**/ ?>