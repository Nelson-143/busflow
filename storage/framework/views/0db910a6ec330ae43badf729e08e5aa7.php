<?php $__env->startSection('header'); ?>
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1"><?php echo e($title); ?></h2>
                <div class="text-muted">Review tenant subscription receipts and activate accounts.</div>
            </div>
            <a href="<?php echo e(backpack_url('subscription-payment/create')); ?>" class="btn btn-primary">Add manual payment</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <form method="GET" action="<?php echo e(backpack_url('subscription-payments')); ?>" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <h3 class="card-title mb-0">Submitted Payments</h3>
                </div>
                <div class="col-md-4">
                    <input type="search" name="search" value="<?php echo e($search); ?>" class="form-control" placeholder="Search tenant, plan, phone, status">
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Submitted</th>
                        <th>Tenant</th>
                        <th>Plan</th>
                        <th>Cycle</th>
                        <th>Amount</th>
                        <th>Phone / Ref</th>
                        <th>Status</th>
                        <th>Proof</th>
                        <th>Paid Until</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $proof = data_get($payment->provider_payload, 'proof_path');
                            $message = data_get($payment->provider_payload, 'payment_message');
                            $statusClass = match ($payment->status) {
                                'completed' => 'success',
                                'failed', 'refunded' => 'danger',
                                default => 'warning',
                            };
                        ?>
                        <tr>
                            <td><?php echo e($payment->created_at?->format('Y-m-d H:i') ?? 'Not set'); ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo e($payment->tenant?->name ?? 'Missing tenant'); ?></div>
                                <div class="text-muted small"><?php echo e($payment->tenant?->email ?? $payment->tenant?->phone); ?></div>
                            </td>
                            <td><?php echo e($payment->subscriptionPlan?->name ?? 'Missing plan'); ?></td>
                            <td><?php echo e(\Illuminate\Support\Str::headline($payment->billing_cycle ?: 'monthly')); ?></td>
                            <td><?php echo e($payment->currency); ?> <?php echo e(number_format((float) $payment->amount, 2)); ?></td>
                            <td><?php echo e($payment->transaction_reference ?: 'Not provided'); ?></td>
                            <td><span class="badge badge-<?php echo e($statusClass); ?>"><?php echo e(\Illuminate\Support\Str::headline($payment->status)); ?></span></td>
                            <td>
                                <?php if($proof): ?>
                                    <a href="<?php echo e(route('admin.subscription-payment.proof', $payment)); ?>" target="_blank">Open proof</a>
                                <?php else: ?>
                                    <span class="text-muted">No file</span>
                                <?php endif; ?>
                                <?php if($message): ?>
                                    <div class="text-muted small"><?php echo e(\Illuminate\Support\Str::limit($message, 44)); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($payment->period_ends_at?->format('Y-m-d') ?? 'After approval'); ?></td>
                            <td class="text-right">
                                <a href="<?php echo e(backpack_url('subscription-payments/'.$payment->id.'/review')); ?>" class="btn btn-sm btn-link">Review</a>
                                <a href="<?php echo e(backpack_url('subscription-payment/'.$payment->id.'/edit')); ?>" class="btn btn-sm btn-link">Edit</a>
                                <?php if($payment->status === 'pending'): ?>
                                    <form method="POST" action="<?php echo e(backpack_url('subscription-payment/'.$payment->id.'/approve')); ?>" class="d-inline" onsubmit="return confirm('Approve this subscription payment and activate the tenant?')">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No subscription payments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($payments->hasPages()): ?>
            <div class="card-footer bg-white">
                <?php echo e($payments->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\subscription-payments\index.blade.php ENDPATH**/ ?>