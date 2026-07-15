<?php $__env->startSection('title', 'New Waybill'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Front desk</div><h2 class="page-title">Create Waybill</h2></div></div></div></div>
<div class="page-body"><div class="container-xl"><?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('front-desk-waybill-create');

$__html = app('livewire')->mount($__name, $__params, 'lw-1796634336-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\waybills\create.blade.php ENDPATH**/ ?>