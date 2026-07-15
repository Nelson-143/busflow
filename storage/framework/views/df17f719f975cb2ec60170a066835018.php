<?php $__env->startSection('title', 'Driver Advances'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Driver Advance Reconciliation</h2>
                <div class="text-secondary">Match issued cash against approved receipt-backed expenses and returned balance.</div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.finance.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>Trip</th>
                            <th>Advance</th>
                            <th>Receipt-backed spend</th>
                            <th>Status</th>
                            <th>Reconcile</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $advances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $advance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $suggestedUsed = $advance->approved_expense_total;
                                $suggestedReturned = max(0, (float) $advance->amount - $suggestedUsed);
                                $variance = (float) $advance->amount - $suggestedUsed - (float) $advance->balance_returned;
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?php echo e($advance->driver?->name); ?></div>
                                    <div class="text-secondary"><?php echo e(ucfirst(str_replace('_', ' ', $advance->purpose))); ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($advance->trip?->trip_number); ?></div>
                                    <div class="text-secondary"><?php echo e($advance->trip?->vehicle?->registration_number); ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($advance->currency); ?> <?php echo e(number_format((float)$advance->amount)); ?></div>
                                    <div class="text-secondary"><?php echo e($advance->issued_at->format('M d, Y')); ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($advance->currency); ?> <?php echo e(number_format($advance->approved_expense_total)); ?></div>
                                    <div class="text-secondary">With receipts: <?php echo e(number_format($advance->receipt_backed_expense_total)); ?></div>
                                    <?php if($suggestedUsed > (float) $advance->amount): ?>
                                        <span class="badge bg-danger-lt mt-1">Overused <?php echo e(number_format($suggestedUsed - (float) $advance->amount)); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success-lt mt-1">Expected return <?php echo e(number_format($suggestedReturned)); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($advance->status_badge); ?>-lt"><?php echo e(str_replace('_',' ',$advance->status)); ?></span>
                                    <?php if($advance->reconciled_at): ?>
                                        <div class="text-secondary small"><?php echo e($advance->reconciled_at->format('M d, H:i')); ?></div>
                                    <?php endif; ?>
                                    <?php if(abs($variance) > 0 && $advance->reconciled_at): ?>
                                        <div class="text-warning small">Variance: <?php echo e(number_format($variance)); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td style="min-width:340px">
                                    <form method="POST" action="<?php echo e(route('finance.advances.reconcile',$advance)); ?>" class="row g-2 align-items-end">
                                        <?php echo csrf_field(); ?>
                                        <div class="col">
                                            <label class="form-label">Used</label>
                                            <input type="number" step="0.01" name="reconciled_amount" value="<?php echo e(old('reconciled_amount', $advance->reconciled_amount ?: $suggestedUsed)); ?>" class="form-control">
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Returned</label>
                                            <input type="number" step="0.01" name="balance_returned" value="<?php echo e(old('balance_returned', $advance->balance_returned ?: $suggestedReturned)); ?>" class="form-control">
                                        </div>
                                        <div class="col-12"><input name="adjustment_reason" class="form-control" value="<?php echo e(old('adjustment_reason', $advance->adjustment_reason)); ?>" placeholder="Cash returned, overuse, or adjustment notes"></div>
                                        <div class="col-12"><button class="btn btn-sm btn-primary">Save reconciliation</button></div>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="text-center text-secondary py-4">No driver advances found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer"><?php echo e($advances->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\advances\index.blade.php ENDPATH**/ ?>