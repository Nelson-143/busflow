<?php echo $__env->renderWhen(!empty($widget['wrapper']), backpack_view('widgets.inc.wrapper_start'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

<?php
	$dismissible = isset($widget['close_button']) && $widget['close_button'];
?>

<div class="<?php echo e($widget['class'] ?? 'alert alert-primary mb-3'); ?> <?php echo e($dismissible ? 'alert-dismissible' : ''); ?>" role="alert">

	<?php if($dismissible): ?>	
	<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	<?php endif; ?>

	<?php if(isset($widget['heading'])): ?>
	<h4 class="alert-heading"><?php echo $widget['heading']; ?></h4>
	<?php endif; ?>

	<?php if(isset($widget['content'])): ?>
	<p><?php echo $widget['content']; ?></p>
	<?php endif; ?>

</div>

<?php echo $__env->renderWhen(!empty($widget['wrapper']), backpack_view('widgets.inc.wrapper_end'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\ui\widgets\alert.blade.php ENDPATH**/ ?>