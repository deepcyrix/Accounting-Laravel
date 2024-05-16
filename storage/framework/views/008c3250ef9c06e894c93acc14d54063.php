<?php $__env->startSection('content'); ?>
  <div>
    <img src="<?php echo e(asset('doi/images/illustrations/401.png')); ?>" class="w-100 h-100" alt="">
  </div>
  <h1 class="empty-header"><strong>401</strong></h1>
  <p class="empty-title">Oops… You are not authorized!</p>
  <p class="empty-subtitle text-muted">
    You do not have permission to view this directory or page using
    the credentials that you supplied.
  </p>
  <div class="empty-action">
    <a href="/" class="btn btn-primary">
        <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
        <i class="ti ti-arrow-narrow-left fs-2 me-1"></i>Take me home
    </a>
  </div> 
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.error', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/errors/401.blade.php ENDPATH**/ ?>