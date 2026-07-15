<?php
    $horizontalTabs = $crud->getTabsType() == 'horizontal';
    $columnsWithoutTab = $crud->getElementsWithoutATab($crud->columns());
    $columnsWithTabs = $crud->getUniqueTabNames('columns');
?>

<?php if($columnsWithoutTab->filter(function ($value, $key) { return $value['type'] != 'hidden'; })->count()): ?>
    <div class="card">
        <?php echo $__env->make('crud::inc.show_table', ['columns' => $columnsWithoutTab, 'displayActionsColumn' => false], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
<?php else: ?>
    <?php echo $__env->make('crud::inc.show_table', ['columns' => $columnsWithoutTab], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>

<div class="tab-container <?php echo e($horizontalTabs ? '' : 'container'); ?> mb-2">

    <div class="nav-tabs-custom <?php echo e($horizontalTabs ? '' : 'row'); ?>" id="form_tabs">
        <ul class="nav <?php echo e($horizontalTabs ? 'nav-tabs' : 'flex-column nav-pills'); ?> <?php echo e($horizontalTabs ? '' : 'col-md-3'); ?>" role="tablist">
            <?php $__currentLoopData = $columnsWithTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $tabLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $tabSlug = Str::slug($tabLabel);
                if(empty($tabSlug)) {
                    $tabSlug = $k;
                }
            ?>
                <li role="presentation" class="nav-item">
                    <a href="#tab_<?php echo e($tabSlug); ?>"
                        aria-controls="tab_<?php echo e($tabSlug); ?>"
                        role="tab"
                        data-toggle="tab" 
                        tab_name="<?php echo e($tabSlug); ?>" 
                        data-name="<?php echo e($tabSlug); ?>" 
                        data-bs-toggle="tab" 
                        class="nav-link <?php echo e($k === 0 ? 'active' : ''); ?>"
                    ><?php echo e($tabLabel); ?></a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <div class="tab-content p-0 <?php echo e($horizontalTabs ? '' : 'col-md-9'); ?>">
            <?php $__currentLoopData = $columnsWithTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $tabLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $tabSlug = Str::slug($tabLabel);
                if(empty($tabSlug)) {
                    $tabSlug = $k;
                }
            ?>
                <div role="tabpanel" class="tab-pane p-0 border-none <?php echo e($k === 0 ? 'active' : ''); ?>" id="tab_<?php echo e($tabSlug); ?>">
                    <?php echo $__env->make('crud::inc.show_table', ['columns' => $crud->getTabItems($tabLabel, 'columns'), 'displayActionsColumn' => false], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <?php if($crud->buttons()->where('stack', 'line')->count()): ?>
            <div class="text-center mt-4 <?php echo e($horizontalTabs ? '' : 'offset-md-3 col-md-9'); ?>">
                <p class="mb-0"><strong><?php echo e(trans('backpack::crud.actions')); ?>:</strong></p>
                <p><?php echo $__env->make('crud::inc.button_stack', ['stack' => 'line'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\inc\show_tabbed_table.blade.php ENDPATH**/ ?>