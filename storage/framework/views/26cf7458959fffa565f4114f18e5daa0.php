<?php
    $activeTab = $tabIndex ?? 1;
?>

<table class="table table-striped table-bordered align-middle">
    <thead class="thead-light">
        <tr>
            <th>Product</th>
            <th class="text-center">Quantity</th>
            <th class="text-center">Price</th>
            <th class="text-center">SubTotal</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr data-row-id="<?php echo e($item->rowId); ?>">
                <td><?php echo e($item->name); ?></td>
                <td>
                    <form class="update-cart-form" data-tab="<?php echo e($activeTab); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="number" name="qty" value="<?php echo e($item->qty); ?>" class="form-control">
                        <button type="submit" class="btn btn-success btn-sm">Update</button>
                    </form>
                </td>
                <td class="text-center"><?php echo e($item->price); ?></td>
                <td class="text-center"><?php echo e($item->subtotal); ?></td>
                <td class="text-center">
                    <form class="delete-cart-form" data-tab="<?php echo e($activeTab); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="text-center">Add Products</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table><?php /**PATH C:\rstoresV1R\busflow\resources\views\partials\cart-content.blade.php ENDPATH**/ ?>