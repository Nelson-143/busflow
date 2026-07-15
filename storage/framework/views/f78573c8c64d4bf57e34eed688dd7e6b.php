<?php $__env->startSection('title'); ?>
    Stoqflow play⚡
<?php $__env->stopSection(); ?>

<?php $__env->startSection('me'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('me'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('rsmplay'); ?>

<div class="page page-center">
      <div class="container-tight py-4">
        <div class="empty">
          <div class="empty-img"><img src="https://tabler.io/_next/image?url=%2Fillustrations%2Fdark%2Fcomputer-fix.png&w=800&q=75"/>
          </div>
          <p class="empty-title">Hold Tight, the Best is in Sight 🚀</p>
          <p class="empty-subtitle text-secondary">
            This site is Still in Production mode
          <div class="empty-action">
            <a href="<?php echo e(route('role.dashboard')); ?>" class="btn btn-primary">
              <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
              Take me home
            </a>
          </div>
        </div>
      </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\gamification\board.blade.php ENDPATH**/ ?>