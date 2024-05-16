<div class="container-fluid">
    <!-- Page title -->
    <div class="page-header d-print-none" style="padding-top: 55px">
      <div class="row align-items-center">
        <div class=" col-auto">
          <h2 class="page-title mb-0" data-cy="page-title">
            <?php echo $__env->yieldContent('title'); ?>
            <a href="<?php echo e(docRoute()); ?>" target="_blank" class="form-help-title" data-bs-toggle="tooltip" data-bs-placement="bottom" title="View Guide">?</a>
          </h2>
          <div class="breadcrumb-wrapper d-none d-sm-block">
            <ol class="breadcrumb breadcrumb-arrows p-0 mb-0 pl-1" aria-label="breadcrumbs">
              <?php if(isset($breadcrumbs)): ?>
              <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breadcrumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li class="breadcrumb-item <?php echo e(!isset($breadcrumb['link']) ? 'active' :''); ?>">
                <?php if(isset($breadcrumb['link'])): ?>
                <a href="<?php echo e(asset($breadcrumb['link'])); ?>">
                  
                    <?php echo e($breadcrumb['name']); ?>

                  
                </a>
                <?php else: ?><?php echo e($breadcrumb['name']); ?><?php endif; ?>
              </li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <?php endif; ?>
            </ol>
          </div>
        </div>
        <?php echo $__env->yieldContent('header-actions'); ?>
      </div>
    </div>
  </div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/breadcrumb/arrow.blade.php ENDPATH**/ ?>