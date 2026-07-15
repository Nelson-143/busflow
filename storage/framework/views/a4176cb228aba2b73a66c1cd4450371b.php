<?php if($crud->get('reorder.enabled') && $crud->hasAccess('reorder')): ?>
    <a href="<?php echo e(url($crud->route.'/reorder')); ?>" bp-button="reorder" class="btn btn-outline-primary" data-style="zoom-in">
        <i class="la la-arrows"></i> <span><?php echo e(trans('backpack::crud.reorder')); ?> <?php echo e($crud->entity_name_plural); ?></span>
    </a>
<?php endif; ?><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\buttons\reorder.blade.php ENDPATH**/ ?>