 <nav class="nav nav-borders">
     <a class="nav-link " href="<?php echo e(route('profile.edit')); ?>"><?php echo e(__('Profile')); ?></a>

     <a class="nav-link active " href="<?php echo e(route('profile.settings')); ?>"><?php echo e(__('Settings')); ?></a>
     <a class="nav-link " href="<?php echo e(route('subscriptions.index')); ?>"><?php echo e(__('Subscription')); ?></a>
     <?php if(auth()->user()?->role === 'company_admin'): ?>
         <a class="nav-link " href="<?php echo e(route('owner.settings.index')); ?>"><?php echo e(__('Company Settings')); ?></a>
     <?php endif; ?>
        <!-- <a class="nav-link text-danger" href="<?php echo e(route('liabilities.index')); ?>"><b><?php echo e(__('Liabilities')); ?>💰</b></a> -->
 </nav>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\profile\component\menu.blade.php ENDPATH**/ ?>