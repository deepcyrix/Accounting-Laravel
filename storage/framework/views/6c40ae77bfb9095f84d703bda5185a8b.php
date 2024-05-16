<?php $__env->startSection('title', 'Media Files'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <a href="#" class="btn btn-primary store-record" data-cy="entity-add-btn">
          <i class="ti ti-apps icon"></i>
        Media Upload
      </a>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div id="tag_container">
    <?php echo $__env->make('deep.media-files.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Platform'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="add-platform" aria-labelledby="offcanvasEndLabel" data-cy="entity-add-modal">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-apps me-1"></i><span id="form-title">Add Platform</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PATCH'); ?>
      <div class="row">
        <div class="col">
          <div class="mb-3">
            <label class="form-label required">Name</label>
            <input type="text" class="form-control" name="name" placeholder="Enter platform Name" required data-cy="platform-name">
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter platform name
            </div>
          </div>
        </div>
        <div class="col-auto">
          <div class="mb-3">
            <label class="form-label required">Alias</label>
            <input type="text" class="form-control" name="alias" placeholder="Enter Alias" min="3" required data-cy="platform-alias">
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter platform alias
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Description</label>
          <textarea class="form-control" id="description" name="description" placeholder="Write platform description.." rows="3" required data-cy="platform-description"></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter platform description
          </div>
        </div>
        <div class="mb-3">
          <div class="d-flex py-1 align-items-center">
            <span id="logo-span" class="avatar avatar-lg me-2" style="background-image: url(<?php echo e(asset('doi/assets/branding/maxima-icon.png')); ?>)"></span>
              <div class="flex-fill">
                <div class="form-label">Logo <i>(Optional)</i></div>
                <input type="file" name="logo" class="form-control" data-cy="platform-logo" />
                <span>Please upload image less than 5MB.</span>
              </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">URL</label>
          <div class="input-group">
            <input type="text" class="form-control" name="url" placeholder="e.g. https://google.com" autocomplete="off" required data-cy="platform-url">
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter platform URL
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button class="btn btn-primary float-end" type="submit" data-cy="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/media-files/index.blade.php ENDPATH**/ ?>