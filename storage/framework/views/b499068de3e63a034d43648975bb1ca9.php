
<?php
    $column['value'] = $column['value'] ?? data_get($entry, $column['name']);
    $list = [];

    if($column['value'] instanceof \Closure) {
        $column['value'] = $column['value']($entry);
    }

    // if the isn't using attribute casting, decode it
    if (is_string($column['value'])) {
        $column['value'] = json_decode($column['value']);
    }

    if (is_array($column['value']) && count($column['value'])) {
        foreach ($column['value'] as $item) {
            if (isset($item->{$column['visible_key']})) {
                $list[$column['visible_key']][] = $item->{$column['visible_key']};
            } elseif (is_array($item) && isset($item[$column['visible_key']])) {
                $list[$column['visible_key']][] = $item[$column['visible_key']];
            }
        }
    }

    $column['escaped'] = $column['escaped'] ?? true;
    $column['prefix'] = $column['prefix'] ?? '';
    $column['suffix'] = $column['suffix'] ?? '';
?>

<span>
    <?php if(!empty($list)): ?>
        <?php echo e($column['prefix']); ?>

        <?php $__currentLoopData = $list[$column['visible_key']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $column['text'] = $text;
                $related_key = $key;
            ?>

            <span class="d-inline-flex">
                <?php echo $__env->renderWhen(!empty($column['wrapper']), 'crud::columns.inc.wrapper_start', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
                    <?php if($column['escaped']): ?>
                        <?php echo e($column['text']); ?>

                    <?php else: ?>
                        <?php echo $column['text']; ?>

                    <?php endif; ?>
                <?php echo $__env->renderWhen(!empty($column['wrapper']), 'crud::columns.inc.wrapper_end', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
            
                <?php if(!$loop->last): ?>, <?php endif; ?>
            </span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php echo e($column['suffix']); ?>

    <?php else: ?>
        <?php echo e($column['default'] ?? '-'); ?>

    <?php endif; ?>
</span>
<?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\columns\multidimensional_array.blade.php ENDPATH**/ ?>