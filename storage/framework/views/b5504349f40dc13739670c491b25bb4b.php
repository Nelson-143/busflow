<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'th',
    'tbody'
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'th',
    'tbody'
]); ?>
<?php foreach (array_filter(([
    'th',
    'tbody'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>


<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">
            <tr>
                <?php echo e($th); ?>

            </tr>
        </thead>
        <tbody>
            <?php echo e($tbody); ?>

        </tbody>
    </table>
</div>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\components\table\index.blade.php ENDPATH**/ ?>