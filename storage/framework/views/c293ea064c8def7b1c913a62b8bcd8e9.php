<?php
    $maxValue = $column['attributes']['max'] ?? 100;
    $minValue = $column['attributes']['min'] ?? 0;

    $column['showMaxValue'] = $column['showMaxValue'] ?? true;
    $column['showValue'] = $column['showValue'] ?? $column['showMaxValue'];
    $column['progressColor'] = $column['progressColor'] ?? 'bg-success';
    $column['striped'] = $column['striped'] ?? false;

    $column['value'] = $column['value'] ?? data_get($entry, $column['name']);

    if($column['value'] instanceof \Closure) {
        $column['value'] = $column['value']($entry);
    }
?>

<?php if(!empty($column['value'])): ?>
<div class="progress">
    <div 
        class="progress-bar <?php echo e($column['progressColor']); ?> <?php if($column['striped']): ?> progress-bar-striped <?php endif; ?>" 
        role="progressbar" 
        style="width: <?php echo e(($column['value']/$maxValue)*100); ?>%" 
        aria-valuenow="<?php echo e($column['value']); ?>" 
        aria-valuemin="<?php echo e($minValue); ?>" 
        aria-valuemax="<?php echo e($maxValue); ?>"
        >
        <?php if($column['showValue']): ?><?php echo e($column['value']); ?>&nbsp; <?php if($column['showMaxValue']): ?> / <?php echo e($maxValue); ?> <?php endif; ?>
         <?php endif; ?>
    </div>
</div>
<?php else: ?>
    <span><?php echo e($column['default'] ?? '-'); ?></span>
<?php endif; ?>
<?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\columns\range.blade.php ENDPATH**/ ?>