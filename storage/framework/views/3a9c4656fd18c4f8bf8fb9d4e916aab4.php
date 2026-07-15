<?php $__env->startSection('title', 'Edit Expense'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Expenses</div>
                <h2 class="page-title">Edit Expense</h2>
                <div class="text-secondary"><?php echo e($expense->category_label); ?> · <?php echo e($expense->currency); ?> <?php echo e(number_format((float) $expense->amount, 2)); ?></div>
            </div>
            <div class="col-auto">
                <a href="<?php echo e($indexRoute); ?>" class="btn">Back to expenses</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if(isset($errors) && $errors->any()): ?><div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
        <?php if($expense->status === 'reimbursed'): ?>
            <div class="alert alert-warning">This expense has been reimbursed and is read-only. Create an adjustment expense for corrections.</div>
        <?php endif; ?>
        <?php echo $__env->make('company.finance.expenses._manual_form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\expenses\edit.blade.php ENDPATH**/ ?>