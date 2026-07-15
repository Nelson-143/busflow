<?php $__env->startSection('header'); ?>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?php echo e($title); ?></h2>
            <a href="<?php echo e(route('admin.custom-users.create')); ?>" class="btn btn-primary">Invite user</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h3 class="card-title mb-0">All Platform Users</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Company</th>
                        <th>Tenant Plan</th>
                        <th>Tenant Subscription</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($user->name); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td><?php echo e($user->phone ?? 'Not set'); ?></td>
                            <td><span class="badge badge-info"><?php echo e(\Illuminate\Support\Str::headline($user->role)); ?></span></td>
                            <td><?php echo e($user->tenant->name ?? 'Platform'); ?></td>
                            <td><?php echo e($user->tenant?->custom_plan_name ?: \Illuminate\Support\Str::headline($user->tenant?->subscription_plan ?? 'No plan')); ?></td>
                            <td><span class="badge badge-secondary"><?php echo e($user->tenant?->subscription_status_label ?? 'No tenant'); ?></span></td>
                            <td>
                                <span class="badge badge-<?php echo e($user->is_active ? 'success' : 'danger'); ?>">
                                    <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                                </span>
                            </td>
                            <td><?php echo e($user->last_login_at?->format('Y-m-d H:i') ?? 'Never'); ?></td>
                            <td class="text-right">
                                <a href="<?php echo e(url(config('backpack.base.route_prefix').'/custom-users/'.$user->id)); ?>" class="btn btn-sm btn-link">
                                    View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\users\index.blade.php ENDPATH**/ ?>