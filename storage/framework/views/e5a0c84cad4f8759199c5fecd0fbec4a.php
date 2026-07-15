<?php $__env->startSection('content'); ?>
    <div class="page page-center">
        <div class="container container-tight pt-4">
            <div class="text-center mb-4 display-6 auth-logo-container">
                <?php echo backpack_theme_config('project_logo'); ?>

            </div>
            <div class="card card-md">
                <div class="card-body">
                <?php echo e(trans('backpack::base.verify_email.email_verification_required')); ?>


                <?php if(session('status') == 'verification-link-sent'): ?>
                    <div class="mt-4">
                    <div class="alert alert-important alert-success my-0" role="alert">
                      <div class="d-flex">
                        <div>
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M5 12l5 5l10 -10"></path></svg>
                        </div>
                        <div>
                        <?php echo e(trans('backpack::base.verify_email.verification_link_sent')); ?>

                        </div>
                      </div>
                    </div>
                    </div>
                <?php endif; ?>
                </div>
                <div class="card-footer">
                <form method="POST" action="<?php echo e(route('verification.send')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-primary float-start" tabindex="6"><?php echo e(trans('backpack::base.verify_email.resend_verification_link')); ?></button>   
                </form>
                <form method="POST" action="<?php echo e(backpack_url('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn button-secondary float-end" tabindex="7"><i class="la la-lock me-2"></i><?php echo e(trans('backpack::base.logout')); ?></button>   
                </form>     
                </div>       
           
        </div>
    </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make(backpack_view('layouts.auth'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\theme-tabler\resources\views\auth\verify-email.blade.php ENDPATH**/ ?>