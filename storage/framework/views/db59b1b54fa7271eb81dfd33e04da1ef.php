<?php
    $defaultBreadcrumbs = [
        trans('backpack::crud.admin') => url(config('backpack.base.route_prefix'), 'dashboard'),
        $crud->entity_name_plural => url($crud->route),
        Str::of($crud->getCurrentOperation())->headline()->toString() => false,
    ];

    // if breadcrumbs aren't defined in the CrudController, use the default breadcrumbs
    $breadcrumbs = $breadcrumbs ?? $defaultBreadcrumbs;
?>

<?php $__env->startSection('header'); ?>
<section class="header-operation container-fluid animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
    <h1 class="text-capitalize mb-0" bp-section="page-heading"><?php echo $crud->getHeading() ?? $crud->entity_name_plural; ?></h1>
    <p class="ms-2 ml-2 mb-0" bp-section="page-subheading"><?php echo $crud->getSubheading() ?? Str::of($operation)->headline(); ?>.</p>
    <?php if($crud->hasAccess('list')): ?>
        <p class="mb-0 ms-2 ml-2" bp-section="page-subheading-back-button">
            <small><a href="<?php echo e(url($crud->route)); ?>" class="d-print-none font-sm"><i
                        class="la la-angle-double-<?php echo e(config('backpack.base.html_direction') == 'rtl' ? 'right' : 'left'); ?>"></i>
                    <?php echo e(trans('backpack::crud.back_to_all')); ?> <span><?php echo e($crud->entity_name_plural); ?></span></a></small>
        </p>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="row" bp-section="crud-operation-<?php echo e(Str::of($operation)->kebab()); ?>">
    <div class="<?php echo e($crud->get($operation.'.contentClass')); ?>">
        

        <?php echo $__env->make('crud::inc.grouped_errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <form
            method="<?php echo e($formMethod ?? 'post'); ?>"
            action="<?php echo e($formAction ?? url()->current()); ?>"
            <?php if($crud->hasUploadFields()): ?>
            enctype="multipart/form-data"
            <?php endif; ?>
            >
            <?php echo csrf_field(); ?>

            <?php echo method_field($formMethod ?? 'post'); ?>


            
            <?php if(view()->exists('vendor.backpack.crud.form_content')): ?>
                <?php echo $__env->make('vendor.backpack.crud.form_content', [ 'fields' => $crud->fields(), 'action' => $operation ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make('crud::form_content', [ 'fields' => $crud->fields(), 'action' => $operation ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            
            <div class="d-none" id="parentLoadedAssets"><?php echo e(json_encode(Basset::loaded())); ?></div>
            <?php echo $__env->make('crud::inc.form_save_buttons', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\inc\form_page.blade.php ENDPATH**/ ?>