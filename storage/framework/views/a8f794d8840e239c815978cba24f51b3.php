<?php $__env->startSection('title', 'Organization Profile'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <?php echo $__env->make('_partials.org-header-menu', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <div class="row row-cards">
    <?php $__empty_1 = true; $__currentLoopData = $organization->platforms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body text-center">
          <div class="mb-2">
            <?php if($platform->uuid && $platform->logo): ?>
            <span class="avatar avatar" style="background-image: url(<?php echo e(getLocalFile($platform->logo)); ?>)">
            </span>
            <?php else: ?>
            <span class="avatar avatar"
              style="background-image: url(<?php echo e(asset('/doi/assets/branding/maxima-icon.png')); ?>)">
            </span>
            <?php endif; ?>
          </div>
          <div class="text-blue fw-bold fs-4sub mb-3"><?php echo e($platform->name); ?></div>
          <a class="h4 badge bg-green d-inline-flex align-items-center me-2">
            <span>Active</span>
          </a>
        </div>
        <a href="<?php echo e($platform->url); ?>" class="card-btn">Go to Profile</a>
      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="card-text text-center">
      No platforms found
    </p>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.custom-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/organizations/sub-apps.blade.php ENDPATH**/ ?>