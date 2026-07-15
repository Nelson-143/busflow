<?php if (! $__env->hasRenderedOnce('f4cab323-2171-4e89-9980-3820c014b9bf')): $__env->markAsRenderedOnce('f4cab323-2171-4e89-9980-3820c014b9bf');
$__env->startPush('page-styles'); ?>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<?php $__env->stopPush(); endif; ?>

<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'label' => '',
    'name' => $name,
    'id' => '' ?? $name,
    'placeholder' => '',
    'data',
    'value'
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'label' => '',
    'name' => $name,
    'id' => '' ?? $name,
    'placeholder' => '',
    'data',
    'value'
]); ?>
<?php foreach (array_filter(([
    'label' => '',
    'name' => $name,
    'id' => '' ?? $name,
    'placeholder' => '',
    'data',
    'value'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="col-md-4">
    <label for="<?php echo e($id); ?>" class="form-label required" >
        <?php echo e($label); ?>

    </label>

    <select id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" placeholder="<?php echo e($placeholder); ?>" autocomplete="off"
            class="form-control form-select <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
    >
        <option value="">
            Select a person...
        </option>

        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($option->id); ?>" <?php if(old($name, $value = '' ?? null) == $option->id): echo 'selected'; endif; ?>>
                <?php echo e($option->name); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <div class="invalid-feedback">
        <?php echo e($message); ?>

    </div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<?php if (! $__env->hasRenderedOnce('94bd38b6-7df4-4275-86cb-09e04d5694b8')): $__env->markAsRenderedOnce('94bd38b6-7df4-4275-86cb-09e04d5694b8');
$__env->startPush('page-scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <script>
        new TomSelect("#<?php echo e($id); ?>",{
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
    </script>
<?php $__env->stopPush(); endif; ?>



<?php /**PATH C:\rstoresV1R\busflow\resources\views\components\tom-select.blade.php ENDPATH**/ ?>