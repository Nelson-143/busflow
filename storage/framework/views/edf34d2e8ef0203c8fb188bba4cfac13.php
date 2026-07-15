<?php $__env->startSection('header'); ?>
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1"><?php echo e($title); ?></h2>
                <div class="text-muted">Tenant accounts, plans, subscription state, and pending payment proofs.</div>
            </div>
            <a href="<?php echo e(backpack_url('tenant/create')); ?>" class="btn btn-primary">Add tenant</a>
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
            <form method="GET" action="<?php echo e(backpack_url('tenants')); ?>" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <h3 class="card-title mb-0">All Tenants</h3>
                </div>
                <div class="col-md-4">
                    <input type="search" name="search" value="<?php echo e($search); ?>" class="form-control" placeholder="Search company, plan, status">
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Plan</th>
                        <th>Subscription</th>
                        <th>Users</th>
                        <th>Vehicles</th>
                        <th>Pending Proofs</th>
                        <th>Latest Payment</th>
                        <th>Paid Until</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $latestPayment = $tenant->subscriptionPayments->first();
                            $planName = $tenant->custom_plan_name ?: ($planOptions[$tenant->subscription_plan] ?? \Illuminate\Support\Str::headline($tenant->subscription_plan ?: 'Flow Start'));
                            $statusClass = match ($tenant->subscription_status) {
                                'active', 'trialing' => 'success',
                                'grace_period', 'past_due' => 'warning',
                                'suspended', 'cancelled' => 'danger',
                                default => 'secondary',
                            };
                            $pendingCount = (int) ($tenant->pending_subscription_payments_count ?? 0);
                            $proof = $latestPayment ? data_get($latestPayment->provider_payload, 'proof_path') : null;
                        ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?php echo e($tenant->name); ?></div>
                                <div class="text-muted small"><?php echo e($tenant->email ?: $tenant->phone ?: $tenant->slug); ?></div>
                            </td>
                            <td>
                                <div><?php echo e($planName); ?></div>
                                <?php if($tenant->subscription_plan === 'flow_custom'): ?>
                                    <div class="text-muted small">
                                        Monthly <?php echo e(number_format((float) $tenant->custom_monthly_price, 2)); ?> /
                                        Annual <?php echo e(number_format((float) $tenant->custom_annual_price, 2)); ?>

                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-<?php echo e($statusClass); ?>"><?php echo e($tenant->subscription_status_label); ?></span></td>
                            <td><?php echo e(number_format((int) $tenant->users_count)); ?></td>
                            <td><?php echo e(number_format((int) $tenant->vehicles_count)); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($pendingCount > 0 ? 'warning' : 'secondary'); ?>"><?php echo e($pendingCount); ?></span>
                            </td>
                            <td>
                                <?php if($latestPayment): ?>
                                    <div><?php echo e($latestPayment->subscriptionPlan?->name ?? $planName); ?></div>
                                    <div class="text-muted small">
                                        <?php echo e($latestPayment->currency); ?> <?php echo e(number_format((float) $latestPayment->amount, 2)); ?>

                                        · <?php echo e(\Illuminate\Support\Str::headline($latestPayment->status)); ?>

                                    </div>
                                    <?php if($proof): ?>
                                        <a href="<?php echo e(route('admin.subscription-payment.proof', $latestPayment)); ?>" target="_blank" class="small">Open proof</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">No payments</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($tenant->subscription_expires_at?->format('Y-m-d') ?? 'Trial / unpaid'); ?></td>
                            <td class="text-right">
                                <a href="<?php echo e(backpack_url('tenant/'.$tenant->id.'/show')); ?>" class="btn btn-sm btn-link">View</a>
                                <a href="<?php echo e(backpack_url('tenant/'.$tenant->id.'/edit')); ?>" class="btn btn-sm btn-link">Edit</a>
                                <?php if($latestPayment): ?>
                                    <a href="<?php echo e(backpack_url('subscription-payments/'.$latestPayment->id.'/review')); ?>" class="btn btn-sm btn-link">Payment</a>
                                    <?php if($latestPayment->status === 'pending'): ?>
                                        <form method="POST" action="<?php echo e(backpack_url('subscription-payment/'.$latestPayment->id.'/approve')); ?>" class="d-inline" onsubmit="return confirm('Approve this subscription payment and activate the tenant?')">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No tenants found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($tenants->hasPages()): ?>
            <div class="card-footer bg-white">
                <?php echo e($tenants->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\tenants\index.blade.php ENDPATH**/ ?>