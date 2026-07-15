<div class="modal modal-blur fade" id="modal-due" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <form method="POST" action="<?php echo e(route('due.update', $order)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('put'); ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <?php echo e($order->invoice_no); ?>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="payed" class="form-label required">
                                    <?php echo e(__('Payed')); ?>

                                </label>

                                <input type="text" id="payed" class="form-control"
                                       value="<?php echo e($order->pay); ?>" disabled
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="due" class="form-label required">
                                    <?php echo e(__('Due')); ?>

                                </label>

                                <input type="text" id="due" class="form-control"
                                       value="<?php echo e($order->due); ?>" disabled>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <label for="pay_now" class="form-label required">
                                <?php echo e(__('Pay Now')); ?>

                            </label>

                            <input type="text"
                                   id="pay_now"
                                   name="pay"
                                   class="form-control <?php $__errorArgs = ['pay'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('pay')); ?>"
                                   required
                            />

                            <?php $__errorArgs = ['pay'];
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
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">
                        <?php echo e(__('Cancel')); ?>

                    </button>


                    <button type="submit" class="btn btn-primary">
                        <?php echo e(__('Pay')); ?>

                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\partials\_modal_due.blade.php ENDPATH**/ ?>