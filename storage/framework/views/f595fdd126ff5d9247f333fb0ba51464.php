<?php $__env->startSection('header'); ?>
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1"><?php echo e($title); ?></h2>
                <div class="text-muted">Website inquiries, demo requests, pricing leads, and manual sales leads.</div>
            </div>
            <a href="<?php echo e(backpack_url('website-leads/create')); ?>" class="btn btn-primary">Add manual lead</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <form method="GET" action="<?php echo e(backpack_url('website-leads')); ?>" class="row g-2 align-items-center">
                <div class="col-md-5"><input type="search" name="search" value="<?php echo e($search); ?>" class="form-control" placeholder="Search name, company, email, phone"></div>
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All statuses</option>
                        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php if($status === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-auto"><button class="btn btn-secondary">Filter</button></div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Lead</th><th>Contact</th><th>Source</th><th>Status</th><th>Message</th><th>Submitted</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $statusClass = match ($lead->status) {
                                'closed_deal' => 'success',
                                'qualified' => 'info',
                                'contacted' => 'primary',
                                'lost' => 'danger',
                                default => 'warning',
                            };
                        ?>
                        <tr>
                            <td><div class="fw-semibold"><?php echo e($lead->name ?: 'Website visitor'); ?></div><div class="text-muted small"><?php echo e($lead->company ?: 'No company'); ?></div></td>
                            <td><div><?php echo e($lead->email); ?></div><div class="text-muted small"><?php echo e($lead->phone ?: 'No phone'); ?></div></td>
                            <td><?php echo e(\Illuminate\Support\Str::headline($lead->source)); ?></td>
                            <td><span class="badge badge-<?php echo e($statusClass); ?>"><?php echo e($statuses[$lead->status] ?? \Illuminate\Support\Str::headline($lead->status)); ?></span></td>
                            <td><?php echo e(\Illuminate\Support\Str::limit($lead->message ?: 'No message', 70)); ?></td>
                            <td><?php echo e($lead->created_at?->format('Y-m-d H:i')); ?></td>
                            <td class="text-right"><a href="<?php echo e(backpack_url('website-leads/'.$lead->id)); ?>" class="btn btn-sm btn-link">Open</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">No website leads yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($leads->hasPages()): ?><div class="card-footer bg-white"><?php echo e($leads->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\website-leads\index.blade.php ENDPATH**/ ?>