<?php $__env->startSection('title', 'Error 404 (Page Not Found)'); ?>

<?php $__env->startSection('content'); ?>
    <div>
    <img src="<?php echo e(asset ('doi/images/illustrations/404.png')); ?>" alt="Page not found">
    </div>
    <p class="empty-title"><strong>Page Not Found</strong></p>
    <p class="empty-subtitle text-muted">
    We are sorry but the page you are looking for was not found
    </p>
    <div class="empty-action">
    <a href="/" class="btn btn-primary">
        <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
        <i class="ti ti-arrow-narrow-left fs-2 me-1"></i>
        Take me home
    </a>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.error', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/errors/404.blade.php ENDPATH**/ ?>