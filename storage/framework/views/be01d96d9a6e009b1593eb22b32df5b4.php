<?php $__env->startSection('header'); ?>
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1"><?php echo e($title); ?></h2>
                <div class="text-muted"><?php echo e($payment->tenant?->name ?? 'Missing tenant'); ?> payment review</div>
            </div>
            <div class="btn-group">
                <a href="<?php echo e(backpack_url('subscription-payment/'.$payment->id.'/edit')); ?>" class="btn btn-primary">Edit payment</a>
                <a href="<?php echo e(backpack_url('subscription-payments')); ?>" class="btn btn-secondary">Back to payments</a>
            </div>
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

    <?php
        $proof = data_get($payment->provider_payload, 'proof_path');
        $message = data_get($payment->provider_payload, 'payment_message');
        $statusClass = match ($payment->status) {
            'completed' => 'success',
            'failed', 'refunded' => 'danger',
            default => 'warning',
        };
    ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="card-title mb-0">Payment Details</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Tenant</div>
                            <div class="fw-semibold"><?php echo e($payment->tenant?->name ?? 'Missing tenant'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Plan</div>
                            <div class="fw-semibold"><?php echo e($payment->subscriptionPlan?->name ?? 'Missing plan'); ?></div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Amount</div>
                            <div><?php echo e($payment->currency); ?> <?php echo e(number_format((float) $payment->amount, 2)); ?></div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Billing cycle</div>
                            <div><?php echo e(\Illuminate\Support\Str::headline($payment->billing_cycle ?: 'monthly')); ?></div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Status</div>
                            <span class="badge badge-<?php echo e($statusClass); ?>"><?php echo e(\Illuminate\Support\Str::headline($payment->status)); ?></span>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Payer phone / reference</div>
                            <div><?php echo e($payment->transaction_reference ?: 'Not provided'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Submitted</div>
                            <div><?php echo e($payment->created_at?->format('Y-m-d H:i') ?? 'Not set'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Paid at</div>
                            <div><?php echo e($payment->paid_at?->format('Y-m-d H:i') ?? 'After approval'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Paid until</div>
                            <div><?php echo e($payment->period_ends_at?->format('Y-m-d') ?? 'Calculated on approval'); ?></div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Payment message</div>
                            <div><?php echo e($message ?: 'No message provided.'); ?></div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small">Admin notes</div>
                            <div><?php echo e($payment->admin_notes ?: 'No admin notes.'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="card-title mb-0">Proof & Action</h3>
                </div>
                <div class="card-body">
                    <?php if($proof): ?>
                        <a href="<?php echo e(route('admin.subscription-payment.proof', $payment)); ?>" target="_blank" class="btn btn-outline-primary w-100 mb-3">Open uploaded proof</a>
                    <?php else: ?>
                        <div class="alert alert-warning">No proof file was uploaded for this payment.</div>
                    <?php endif; ?>

                    <?php if($payment->status === 'pending'): ?>
                        <form method="POST" action="<?php echo e(backpack_url('subscription-payment/'.$payment->id.'/approve')); ?>" onsubmit="return confirm('Approve this subscription payment and activate the tenant?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-success w-100">Approve and activate tenant</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info mb-0">This payment has already been reviewed.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\subscription-payments\show.blade.php ENDPATH**/ ?>