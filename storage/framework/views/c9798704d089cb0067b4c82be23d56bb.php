<?php $__env->startSection('title', 'Error 419 (Page Expired)'); ?>

<?php $__env->startSection('content'); ?>
    <div>
        <img src="<?php echo e(asset ('doi/images/illustrations/419.png')); ?>" alt="session expired">
    </div>
    <h1 class="empty-header"><strong>419</strong></h1>
    <p class="empty-title">Sorry, your session has expired.</p>
    <p class="empty-subtitle text-muted">
    Please refresh and try again.
    </p>
    <div class="empty-action">
    <a href="/" class="btn btn-primary">
        <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
        <i class="ti ti-arrow-narrow-left fs-2 me-1"></i>
        Take me home
    </a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.error', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/errors/419.blade.php ENDPATH**/ ?>