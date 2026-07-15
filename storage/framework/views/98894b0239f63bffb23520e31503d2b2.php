<?php $__env->startSection('header'); ?>
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1"><?php echo e($title); ?></h2>
                <div class="text-muted">Core TruckFlow SaaS plans. Use edit to change pricing, limits, or active state.</div>
            </div>
            <a href="<?php echo e(backpack_url('subscription-plan/create')); ?>" class="btn btn-primary">Add plan</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Plan</th><th>Monthly</th><th>Annual</th><th>Users</th><th>Vehicles</th><th>Status</th><th>Features</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><div class="fw-semibold"><?php echo e($plan->name); ?></div><div class="text-muted small"><?php echo e($plan->key); ?></div><div class="small"><?php echo e($plan->description); ?></div></td>
                            <td>TZS <?php echo e(number_format((float) $plan->monthly_price, 2)); ?></td>
                            <td>TZS <?php echo e(number_format((float) $plan->annual_price, 2)); ?></td>
                            <td><?php echo e($plan->user_limit ?: 'Unlimited'); ?></td>
                            <td><?php echo e($plan->vehicle_limit ?: 'Unlimited'); ?></td>
                            <td><span class="badge badge-<?php echo e($plan->is_active ? 'success' : 'secondary'); ?>"><?php echo e($plan->is_active ? 'Active' : 'Inactive'); ?></span></td>
                            <td><?php echo e(\Illuminate\Support\Str::limit(implode(', ', $plan->features ?? []), 60)); ?></td>
                            <td class="text-right">
                                <a href="<?php echo e(backpack_url('subscription-plan/'.$plan->id.'/show')); ?>" class="btn btn-sm btn-link">View</a>
                                <a href="<?php echo e(backpack_url('subscription-plan/'.$plan->id.'/edit')); ?>" class="btn btn-sm btn-link">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No plans found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\subscription-plans\index.blade.php ENDPATH**/ ?>