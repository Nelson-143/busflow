<?php
    $planLabels = collect($plans ?? [])->keys();
    $planTotal = max(array_sum($plans ?? []), 1);
    $growthMax = max($growth['values'] ?? [1]);
?>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col">
            <h2 class="mb-1">TruckFlow Platform Overview</h2>
            <div class="text-muted">Developer-side control for tenants, subscriptions, access, and system health.</div>
        </div>
        <div class="col-auto">
            <a href="<?php echo e(backpack_url('tenant/create')); ?>" class="btn btn-primary">
                <i class="la la-plus"></i> Add Tenant
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-6 col-xl-2 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Tenants</div>
                    <div class="h2 mb-0"><?php echo e(number_format($platform['total_tenants'] ?? 0)); ?></div>
                    <div class="small text-success"><?php echo e(number_format($platform['active_tenants'] ?? 0)); ?> active</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-2 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Trial Tenants</div>
                    <div class="h2 mb-0"><?php echo e(number_format($platform['trial_tenants'] ?? 0)); ?></div>
                    <div class="small text-muted">First 14 days</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-2 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Users</div>
                    <div class="h2 mb-0"><?php echo e(number_format($platform['total_users'] ?? 0)); ?></div>
                    <div class="small text-muted">Across all tenants</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-2 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Vehicles</div>
                    <div class="h2 mb-0"><?php echo e(number_format($platform['total_vehicles'] ?? 0)); ?></div>
                    <div class="small text-muted">Platform usage</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Estimated MRR</div>
                    <div class="h2 mb-0">TZS <?php echo e(number_format($platform['mrr'] ?? 0)); ?></div>
                    <div class="small text-muted">Based on active subscription plans only.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <strong>Platform Growth</strong>
                </div>
                <div class="card-body">
                    <?php $__currentLoopData = ($growth['labels'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $value = $growth['values'][$index] ?? 0;
                            $width = ($value / max($growthMax, 1)) * 100;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span><?php echo e($label); ?></span>
                                <span><?php echo e($value); ?> tenant<?php echo e($value === 1 ? '' : 's'); ?></span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar" style="width: <?php echo e($width); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <strong>Revenue by Plan</strong>
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $plans ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-capitalize"><?php echo e(str_replace('_', ' ', $plan)); ?></span>
                                <span><?php echo e($count); ?></span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-success" style="width: <?php echo e(($count / $planTotal) * 100); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-muted">No subscription data yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between">
                    <strong>Expiring Subscriptions</strong>
                    <a href="<?php echo e(backpack_url('tenant')); ?>" class="small">Open tenants</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Plan</th>
                                <th>Subdomain</th>
                                <th class="text-right">Expiry</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $expiringTenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($tenant->name); ?></td>
                                    <td><span class="badge badge-primary text-capitalize"><?php echo e($tenant->subscription_plan); ?></span></td>
                                    <td><?php echo e($tenant->slug); ?></td>
                                    <td class="text-right"><?php echo e($tenant->subscription_expires_at?->format('M d, Y')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No subscriptions expiring in the next 30 days.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-3" id="system">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between">
                    <strong>System Health</strong>
                    <a href="<?php echo e(route('admin.clear.cache')); ?>" class="btn btn-sm btn-outline-primary">
                        Clear Cache
                    </a>
                </div>
                <div class="card-body">
                    <?php $__currentLoopData = $system ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span class="text-muted"><?php echo e(\Illuminate\Support\Str::headline($label)); ?></span>
                            <strong><?php echo e($value); ?></strong>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row" id="support">
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <strong>Support Desk</strong>
                </div>
                <div class="card-body">
                    <div class="text-muted">Support tickets, impersonation logs, and internal notes will live here in the next cycle.</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3" id="reports">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <strong>Platform Reports</strong>
                </div>
                <div class="card-body">
                    <div class="text-muted">Platform revenue, tenant activity, and system health exports will live here. Tenant business finance and trip details stay inside the tenant portal.</div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\backpack\ui\platform-dashboard.blade.php ENDPATH**/ ?>