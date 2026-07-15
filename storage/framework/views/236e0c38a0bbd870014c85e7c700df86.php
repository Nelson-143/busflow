<?php $__env->startSection('title', 'Customers'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">Commercial</div>
                <h2 class="page-title">Customers</h2>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('owner.customers.create')); ?>" class="btn btn-primary">Add customer</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <form class="row g-2 mb-3">
            <div class="col-md">
                <input class="form-control" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search customer, email or phone">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="type">
                    <option value="">All customer types</option>
                    <option value="company" <?php if(request('type') === 'company'): echo 'selected'; endif; ?>>B2B corporate</option>
                    <option value="individual" <?php if(request('type') === 'individual'): echo 'selected'; endif; ?>>B2C individual</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">Filter</button>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Segment</th>
                            <th>Shipments</th>
                            <th>Credit position</th>
                            <th>Portal</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <a class="fw-semibold text-reset" href="<?php echo e(route('owner.customers.show', $customer)); ?>"><?php echo e($customer->name); ?></a>
                                    <div class="text-muted"><?php echo e($customer->phone ?: $customer->email ?: 'No contact set'); ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($customer->type === 'company' ? 'blue' : 'green'); ?>-lt">
                                        <?php echo e($customer->type === 'company' ? 'B2B Corporate' : 'B2C Individual'); ?>

                                    </span>
                                </td>
                                <td><?php echo e($customer->shipment_orders_count); ?></td>
                                <td>
                                    <div><?php echo e(number_format($customer->outstanding_balance, 2)); ?> outstanding</div>
                                    <div class="text-muted"><?php echo e(number_format($customer->credit_available, 2)); ?> available</div>
                                </td>
                                <td><?php echo e($customer->portal_access ? 'Enabled' : 'Not enabled'); ?></td>
                                <td class="text-end">
                                    <div class="btn-list justify-content-end flex-nowrap">
                                        <a href="<?php echo e(route('owner.customers.show', $customer)); ?>" class="btn btn-sm">View</a>
                                        <a href="<?php echo e(route('owner.customers.edit', $customer)); ?>" class="btn btn-sm">Edit</a>
                                        <form method="POST" action="<?php echo e(route('owner.customers.destroy', $customer)); ?>" onsubmit="return confirm('Archive this customer account? Existing records stay linked, but the customer will leave the active list.')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-sm btn-outline-danger">Archive</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">No customers match this view.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($customers->hasPages()): ?>
                <div class="card-footer"><?php echo e($customers->links()); ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\customers\index.blade.php ENDPATH**/ ?>