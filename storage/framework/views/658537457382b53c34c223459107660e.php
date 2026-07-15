<div class="m-t-10 m-b-10 p-l-10 p-r-10 p-t-10 p-b-10" bp-section="crud-details-row">
	<div class="row text-wrap">
		<?php
			$widgets = app('widgets')->where('section', 'details_row');
		?>
		<?php if($widgets->count() > 0): ?>
			<?php echo $__env->make(backpack_view('inc.widgets'), ['widgets' => $widgets], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
		<?php else: ?>
			<div class="col-md-12">
				<?php echo e(trans('backpack::crud.details_row')); ?>

			</div>
		<?php endif; ?>
	</div>
</div>
<div class="clearfix"></div>
<?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\details_row.blade.php ENDPATH**/ ?>