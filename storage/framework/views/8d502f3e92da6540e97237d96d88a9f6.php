<?php $__env->startSection('title', 'Organization Profile'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <?php echo $__env->make('_partials.org-header-menu', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <div class="row">
    <?php $__empty_1 = true; $__currentLoopData = $organization->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subOrg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-3">
      <div class="row row-cards">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="text-center">
                <?php if($subOrg->uuid && $subOrg->logo): ?>
                <span class="avatar avatar" style="background-image: url(<?php echo e(getLocalFile($subOrg->logo)); ?>)">
                </span>
                <?php else: ?>
                <span class="avatar avatar"
                  style="background-image: url(<?php echo e(asset('/doi/assets/branding/maxima-icon.png')); ?>)">
                </span>
                <?php endif; ?>
                <h3 class="mb-0"><?php echo e($subOrg->name); ?></h3>
                <p class="mb-3">
                  <span class="badge bg-green-lt">Active</span>
                </p>
              </div>
              <hr />
              <dl class="row">
                <dt class="col-5">Industry: </dt>
                <dd class="col-7"><?php echo e($subOrg->industry->name); ?></dd>
                <dt class="col-5">Type:</dt>
                <dd class="col-7"><?php echo e(ucfirst($subOrg->type)); ?></dd>
                <dt class="col-5">Total Users:</dt>
                <dd class="col-7"><?php echo e($subOrg->users_count); ?></dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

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

<?php echo $__env->make('_layouts.custom-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/organizations/suborgs.blade.php ENDPATH**/ ?>