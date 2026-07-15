<?php $__env->startSection('title', 'Subscriptions'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $status = $tenant->subscription_status ?: 'trialing';
    $statusBadge = match ($status) {
        'active' => 'success',
        'trialing' => 'blue',
        'grace_period' => 'orange',
        'past_due', 'suspended', 'cancelled' => 'danger',
        default => 'secondary',
    };
    $deadline = match ($status) {
        'trialing' => $tenant->trial_ends_at,
        'active' => $tenant->subscription_expires_at,
        'grace_period', 'past_due' => $tenant->grace_ends_at,
        default => null,
    };
    $deadlineAlert = match ($status) {
        'active' => 'success',
        'trialing' => 'info',
        'grace_period' => 'warning',
        'past_due', 'suspended', 'cancelled' => 'danger',
        default => 'info',
    };
    $planColumn = $plans->count() >= 4 ? 'col-xl-3' : 'col-xl-4';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Billing</div>
                <h2 class="page-title">Subscription</h2>
                <div class="text-secondary">Choose a plan, submit payment proof, and keep operations active.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if(session('error')): ?><div class="alert alert-danger"><?php echo e(session('error')); ?></div><?php endif; ?>

        <div class="row row-cards mb-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-3 align-items-start">
                            <div>
                                <div class="subheader">Current plan</div>
                                <h2 class="mb-1"><?php echo e($tenant->custom_plan_name ?: \Illuminate\Support\Str::headline($tenant->subscription_plan)); ?></h2>
                                <div class="text-secondary"><?php echo e($tenant->billing_cycle === 'annual' ? 'Annual billing' : 'Monthly billing'); ?></div>
                            </div>
                            <span class="badge bg-<?php echo e($statusBadge); ?>-lt"><?php echo e($tenant->subscription_status_label); ?></span>
                        </div>
                        <div class="row g-3 mt-2">
                            <?php if($status === 'trialing'): ?>
                                <div class="col-md-6"><div class="subheader">Trial ends</div><?php echo e($tenant->trial_ends_at?->format('M d, Y') ?? 'Not set'); ?></div>
                                <div class="col-md-6"><div class="subheader">After trial</div><?php echo e($tenant->grace_days ?: 5); ?> day grace period</div>
                            <?php elseif($status === 'active'): ?>
                                <div class="col-md-6"><div class="subheader">Paid until</div><?php echo e($tenant->subscription_expires_at?->format('M d, Y') ?? 'Not active yet'); ?></div>
                                <div class="col-md-6"><div class="subheader">Next action</div>Renew before expiry to keep service smooth</div>
                            <?php elseif(in_array($status, ['grace_period', 'past_due'], true)): ?>
                                <div class="col-md-6"><div class="subheader">Grace ends</div><?php echo e($tenant->grace_ends_at?->format('M d, Y') ?? 'Not set'); ?></div>
                                <div class="col-md-6"><div class="subheader">Access</div>Full access until grace ends</div>
                            <?php else: ?>
                                <div class="col-md-6"><div class="subheader">Status</div><?php echo e($tenant->subscription_status_label); ?></div>
                                <div class="col-md-6"><div class="subheader">Access</div>Read-only until renewal</div>
                            <?php endif; ?>
                        </div>
                        <?php if($deadline): ?>
                            <div class="alert alert-<?php echo e($deadlineAlert); ?> mt-3 mb-0">
                                <?php echo e($tenant->subscription_status_label); ?> period ends <?php echo e($deadline->diffForHumans()); ?>.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="subheader">Operational access</div>
                        <?php if($tenant->subscription_blocks_operations): ?>
                            <div class="h3 text-warning">Operations paused</div>
                            <div class="text-secondary">You can view records and renew billing. Creating or updating operational records is blocked until renewal.</div>
                        <?php else: ?>
                            <div class="h3 text-success">Operations active</div>
                            <div class="text-secondary">Your team can continue normal dispatch, waybill, manifest, finance, and driver workflows.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cards">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $usesCustomPrice = $tenant->subscription_plan === $plan->key && ($tenant->custom_monthly_price !== null || $tenant->custom_annual_price !== null);
                    $monthlyPrice = $usesCustomPrice && $tenant->custom_monthly_price !== null ? $tenant->custom_monthly_price : $plan->monthly_price;
                    $planName = $tenant->subscription_plan === $plan->key && $tenant->custom_plan_name ? $tenant->custom_plan_name : $plan->name;
                    $isCurrentPlan = $tenant->subscription_plan === $plan->key;
                    $monthlyAction = $isCurrentPlan ? 'Renew monthly' : 'Upgrade monthly';
                    $annualAction = $isCurrentPlan ? 'Renew annual' : 'Upgrade annual';
                ?>
                <div class="col-md-6 <?php echo e($planColumn); ?>">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="subheader"><?php echo e($plan->key); ?></div>
                            <h3 class="card-title"><?php echo e($planName); ?></h3>
                            <div class="text-secondary mb-3"><?php echo e($plan->description); ?></div>
                            <div class="h1 mb-1">TZS <?php echo e(number_format((float) $monthlyPrice)); ?></div>
                            <div class="text-secondary mb-3">per month</div>
                            <div class="mb-3">
                                <div>Users: <?php echo e($plan->user_limit ?: 'Unlimited'); ?></div>
                                <div>Vehicles: <?php echo e($plan->vehicle_limit ?: 'Unlimited'); ?></div>
                            </div>
                            <div class="mt-auto btn-list">
                                <a href="<?php echo e(route('subscriptions.pay', ['subscriptionId' => $plan->id, 'cycle' => 'monthly'])); ?>" class="btn btn-primary w-100"><?php echo e($monthlyAction); ?></a>
                                <a href="<?php echo e(route('subscriptions.pay', ['subscriptionId' => $plan->id, 'cycle' => 'annual'])); ?>" class="btn w-100"><?php echo e($annualAction); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="card mt-3">
            <div class="card-header"><h3 class="card-title">Billing history</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Date</th><th>Plan</th><th>Cycle</th><th>Status</th><th class="text-end">Amount</th><th class="text-end">Document</th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($payment->created_at->format('M d, Y')); ?></td>
                            <td><?php echo e($payment->subscriptionPlan?->name ?? \Illuminate\Support\Str::headline($tenant->subscription_plan)); ?></td>
                            <td><?php echo e(ucfirst($payment->billing_cycle ?: 'monthly')); ?></td>
                            <td><span class="badge bg-<?php echo e($payment->status === 'completed' ? 'success' : ($payment->status === 'failed' ? 'danger' : 'warning')); ?>-lt"><?php echo e(ucfirst($payment->status)); ?></span></td>
                            <td class="text-end"><?php echo e($payment->currency); ?> <?php echo e(number_format((float) $payment->amount)); ?></td>
                            <td class="text-end">
                                <?php if($payment->status === 'completed'): ?>
                                    <a href="<?php echo e(route('subscriptions.payments.invoice', $payment)); ?>" target="_blank" class="btn btn-sm">Download invoice</a>
                                <?php else: ?>
                                    <span class="text-secondary">Waiting approval</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="text-center text-secondary py-4">No subscription payments yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\subscriptions\index.blade.php ENDPATH**/ ?>