<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'rowIndex' => 0,
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'rowIndex' => 0,
]); ?>
<?php foreach (array_filter(([
    'rowIndex' => 0,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php echo $__env->renderWhen(isset($setUp['responsive']), powerGridThemeRoot() . '.toggle-detail-responsive', [
    'theme' => $theme->table,
    'rowId' => $rowId,
    'view' => data_get($setUp, 'detail.viewIcon') ?? null,
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

<?php
    $ruleDetailView = data_get($rulesValues, 'detailView');
?>

<?php echo $__env->renderWhen(data_get($setUp, 'detail.showCollapseIcon'), powerGridThemeRoot() . '.toggle-detail', [
    'theme' => $theme->table,
    'view' => data_get($setUp, 'detail.viewIcon') ?? null,
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

<?php echo $__env->renderWhen($radio, 'livewire-powergrid::components.radio-row', [
    'attribute' => $row->{$radioAttribute},
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

<?php echo $__env->renderWhen($checkbox, 'livewire-powergrid::components.checkbox-row', [
    'attribute' => $row->{$checkboxAttribute},
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

<?php $__currentLoopData = $this->visibleColumns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $content = $row->{$column->field} ?? null;
        $contentClassField = $column->contentClassField != '' ? $row->{$column->contentClassField} : '';
        $content = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $content);
        $field = $column->dataField != '' ? $column->dataField : $column->field;

        $contentClass = $column->contentClasses;

        if (is_array($column->contentClasses)) {
            $contentClass = array_key_exists($content, $column->contentClasses) ? $column->contentClasses[$content] : '';
        }
    ?>
    <td
        class="<?php echo \Illuminate\Support\Arr::toCssClasses([$theme->table->tdBodyClass, $column->bodyClass]); ?>"
        style="<?php echo e($column->hidden === true ? 'display:none' : ''); ?>; <?php echo e($theme->table->tdBodyStyle . ' ' . $column->bodyStyle ?? ''); ?>"
        wire:key="row-<?php echo e($column->field); ?>"
    >
        <div class="pg-actions d-flex d-grid gap-2 d-md-flex justify-content-between">
            <!-- Render Action -->
            <?php if(filled(data_get($row, 'actions')) && $column->isAction): ?>
                <?php $__currentLoopData = data_get($row, 'actions'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="" wire:key="action-<?php echo e($row->id); ?>-<?php echo e($key); ?>">
                        <?php echo $action; ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>

        <?php if(data_get($column->editable, 'hasPermission') && !str_contains($field, '.')): ?>
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([$contentClassField, $contentClass]); ?>">
                <?php echo $__env->make($theme->editable->view, ['editable' => $column->editable], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </span>
        <?php elseif(count($column->toggleable) > 0): ?>
            <?php
                $rules = $actionRulesClass->recoverFromAction($row, 'pg:rows');
                $toggleableRules = collect(data_get($rules, 'showHideToggleable', []));
                $showToggleable = $toggleableRules->isEmpty() || $toggleableRules->last() == 'show';
            ?>
            <?php echo $__env->make($theme->toggleable->view, ['tableName' => $tableName], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([$contentClassField, $contentClass]); ?>">
                <div><?php echo $column->index ? $rowIndex : $content; ?></div>
            </span>
        <?php endif; ?>
    </td>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\livewire-powergrid\components\row.blade.php ENDPATH**/ ?>