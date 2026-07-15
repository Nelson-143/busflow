<?php $__env->startSection('title', 'Invoices'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statusOptions = ['draft','sent','viewed','paid','overdue','cancelled','written_off'];
?>
<style>
    .status-pills .btn{border-radius:30px;}
</style>

<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Finance</div><div class="d-flex align-items-center gap-2"><h2 class="page-title mb-0">Invoices Management</h2><span class="badge bg-secondary-lt"><?php echo e($invoices->total()); ?></span></div></div><div class="col-auto"><a href="<?php echo e(route('finance.invoices.create')); ?>" class="btn btn-primary">Create invoice</a></div></div></div></div>

<div class="page-body"><div class="container-xl">
    <?php echo $__env->make('company.finance.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-center mb-3">
                <div class="col-md"><input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search invoice or customer"></div>
                <?php if(request('status')): ?>
                    <input type="hidden" name="status" value="<?php echo e(request('status')); ?>">
                <?php endif; ?>
                <div class="col-auto"><button class="btn">Search</button></div>
            </form>
            <div class="btn-group status-pills flex-wrap" role="group">
                <a href="<?php echo e(request()->fullUrlWithoutQuery('status')); ?>" class="btn btn-sm <?php echo e(request('status') ? '' : 'btn-primary'); ?>">All</a>
                <?php $__currentLoopData = $statusOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(request()->fullUrlWithQuery(['status' => $status])); ?>" class="btn btn-sm <?php echo e(request('status') === $status ? 'btn-primary' : ''); ?>"><?php echo e(ucfirst(str_replace('_',' ',$status))); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-hover">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $isOverdue = (float) $invoice->balance_due > 0 && $invoice->due_date->isPast() && !in_array($invoice->status, ['paid','cancelled','written_off'], true);
                        ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?php echo e($invoice->invoice_number); ?></div>
                                <div class="text-secondary"><?php echo e($invoice->shipmentOrder?->order_number); ?></div>
                            </td>
                            <td><?php echo e($invoice->customer?->name); ?></td>
                            <td>
                                <div><?php echo e($invoice->due_date->format('M d, Y')); ?></div>
                                <div class="small <?php echo e($isOverdue ? 'text-danger' : 'text-secondary'); ?>">
                                    <?php echo e($isOverdue ? $invoice->due_date->diffForHumans() : $invoice->due_date->diffForHumans(null, true).' left'); ?>

                                </div>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo e($isOverdue ? 'danger' : $invoice->status_badge); ?>-lt"><?php echo e($isOverdue ? 'Overdue' : str_replace('_',' ',$invoice->status)); ?></span>
                            </td>
                            <td class="text-end">
                                <div class="fw-semibold"><?php echo e($invoice->currency); ?> <?php echo e(number_format((float)$invoice->total_amount)); ?></div>
                                <?php if((float) $invoice->balance_due > 0 && (float) $invoice->balance_due < (float) $invoice->total_amount): ?>
                                    <div class="text-secondary small"><?php echo e(number_format((float)$invoice->balance_due)); ?> due</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a class="btn btn-sm" href="<?php echo e(route('finance.invoices.show',$invoice)); ?>">Open</a>
                                    <a class="btn btn-sm" target="_blank" href="<?php echo e(route('finance.invoices.print', [$invoice, 'thermal'])); ?>">Print</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-5">
                                <div class="mb-2">No invoices found.</div>
                                <a href="<?php echo e(route('finance.invoices.create')); ?>" class="btn btn-primary btn-sm">Create your first invoice</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer"><?php echo e($invoices->links()); ?></div>
    </div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\invoices\index.blade.php ENDPATH**/ ?>