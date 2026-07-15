<a <?php echo e($attributes->merge(['class' => 'dropdown-item', 'href' => $link])); ?>>
    <?php if($icon != null): ?><i class="nav-icon <?php echo e($icon); ?> d-block d-lg-none d-xl-block"></i><?php endif; ?>
    <?php if($title!=null): ?> <span><?php echo e($title); ?></span><?php endif; ?>
</a>
<?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\ui\components\menu-dropdown-item.blade.php ENDPATH**/ ?>