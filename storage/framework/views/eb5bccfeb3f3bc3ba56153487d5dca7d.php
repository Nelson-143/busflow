<?php
    $access = (function() use ($crud, $button) {
        if (isset($button->meta['access']) && $button->meta['access'] !== null && $button->meta['access'] !== false) {
            return $button->meta['access'];
        }
        return !is_null($crud->get(Str::of($button->name)->studly().'.access'))  ? Str::of($button->name)->studly() : $button->name;
    })();
    $icon = $button->meta['icon'] ?? '';
    $label = $button->meta['label'] ?? Str::of($button->name)->headline();

    $defaultHref = url($crud->route. ($entry?->getKey() ? '/'.$entry?->getKey().'/' : '/') . Str::of($button->name)->kebab());
    $defaultClass = match ($button->stack) {
        'line' => 'btn btn-sm btn-link',
        'top' => 'btn btn-outline-primary',
        'bottom' => 'btn btn-sm btn-secondary',
        default => 'btn btn-outline-primary',
    };

    $wrapper = $button->meta['wrapper'] ?? [];
    $wrapper['element'] = $wrapper['element'] ?? 'a';
    $wrapper['href'] = $wrapper['href'] ?? $defaultHref;
    if (is_a($wrapper['href'], \Closure::class, true)) {
        $wrapper['href'] = ($wrapper['href'])($entry, $crud);
    }
    $wrapper['class'] = $wrapper['class'] ?? $defaultClass;
    //if ajax enabled
    $buttonAjaxConfiguration = $button->meta['ajax'] ?? false;
    if($buttonAjaxConfiguration) {
        $wrapper['data-route'] = $wrapper['href'];
		$wrapper['data-method'] = $button->meta['ajax']['method'] ?? 'GET';
        $wrapper['data-refresh-table'] = $button->meta['ajax']['refreshCrudTable'] ?? false;

        $wrapper['href'] = 'javascript:void(0)';
        $wrapper['onclick'] = 'sendQuickButtonAjaxRequest(this)';
		$wrapper['data-button-type'] = 'quick-ajax';

        //success message
        $wrapper['data-success-title'] = $button->meta['ajax']['success_title'] ?? trans('backpack::crud.quick_button_ajax_success_title');
        $wrapper['data-success-message'] = $button->meta['ajax']['success_message'] ?? trans('backpack::crud.quick_button_ajax_success_message');
        //error message
        $wrapper['data-error-title'] = $button->meta['ajax']['error_title'] ?? trans('backpack::crud.quick_button_ajax_error_title');
        $wrapper['data-error-message']  = $button->meta['ajax']['error_message'] ?? trans('backpack::crud.quick_button_ajax_error_message');
    }
    //endif ajax enabled
?>

<?php if($access === true || $crud->hasAccess($access, isset($entry) ? $entry : null)): ?>
    <<?php echo e($wrapper['element']); ?>

        bp-button="<?php echo e($button->name); ?>"
        <?php $__currentLoopData = $wrapper; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attribute => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($attribute)): ?>
            <?php echo e($attribute); ?>="<?php echo e($value); ?>"
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        >
        <?php if($icon): ?> <i class="<?php echo e($icon); ?>"></i> <?php endif; ?>
        <span><?php echo e($label); ?></span>
    </<?php echo e($wrapper['element']); ?>>
<?php endif; ?>


<?php if($buttonAjaxConfiguration): ?>


<?php $__env->startPush('after_scripts'); ?> <?php if(request()->ajax()): ?> <?php $__env->stopPush(); ?> <?php endif; ?>
<?php $bassetBlock = 'backpack/crud/buttons/quick-button.js'; ob_start(); ?>
<script>
	if (typeof sendQuickButtonAjaxRequest != 'function') {
        $("[data-button-type=quick-ajax]").unbind('click');

        function sendQuickButtonAjaxRequest(button) {
            let route = $(button).attr('data-route');

            const defaultButtonMessage = function(button, type) {
                let buttonTitle = button.getAttribute(`data-${type}-title`);
                let buttonMessage =  button.getAttribute(`data-${type}-message`);
                return `<strong>${buttonTitle}</strong><br/>${buttonMessage}`;
            }

            $.ajax({
                url: route,
                type: $(button).attr('data-method'),
                success: function(result) {

                    if($(button).attr('data-refresh-table') && typeof crud != 'undefined' && typeof crud.table != 'undefined'){
                        crud.table.draw(false);
                    }
                    let message;
                    //if message is returned from the API use that message
                    if(result.message){
                        message = result.message;
                    }

                    message ??= defaultButtonMessage(button, 'success');

                    new Noty({
                        type: "success",
                        text: message,
                    }).show();
                },
                error: function(result) {

                    let message;

                    //if message is returned from the API use that message
                    if(result.responseJSON.message){
                        message = result.responseJSON.message;
                    }

                    message ??= defaultButtonMessage(button, 'error');

                    new Noty({
                        type: "error",
                        text: message,
                    }).show();
                }
            });
        }
	}
</script>
<?php Basset::bassetBlock($bassetBlock, ob_get_clean()); ?>
<?php if(!request()->ajax()): ?> <?php $__env->stopPush(); ?> <?php endif; ?>
<?php endif; ?><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\buttons\quick.blade.php ENDPATH**/ ?>