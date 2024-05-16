<?php $__env->startSection('title', 'Error 403 (Forbidden Access)'); ?>

<?php $__env->startSection('content'); ?>
<img src="<?php echo e(asset('doi/images/illustrations/403.png')); ?>" alt="Error 403 (Forbidden Access)">
<h1 class="empty-header"><strong>403<strong></h1>
<p class="empty-title">Access Denied</p>
<p class="empty-subtitle text-muted">
    The page you're trying to access has restricted access. You can go back to Home Page
</p>
<div class="empty-action">
  <a href="/" class="btn btn-primary">
    <i class="ti ti-arrow-left icon"></i>
    Take me home
  </a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.error', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/errors/403.blade.php ENDPATH**/ ?>