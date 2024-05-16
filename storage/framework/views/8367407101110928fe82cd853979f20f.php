<?php $__env->startSection('title', $organization->name. ' MasterList Vendors'); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        <?php echo $__env->make('portal.organization._partials.masterlist-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <h2 class="mt-1 mb-4"><?php echo e($vendor->entry); ?>'s Profile</h2>
          <div class="row mb-3">
            <div class="col-4">
              <div class="mb-2">
                <span class="me-1">TIN:</span>
                <?php if($vendor?->tin): ?>
                  <?php echo e($vendor?->tin); ?>

                <?php else: ?>
                <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                  No TIN found
                </span>
                <?php endif; ?>
              </div>
              <div class="mb-2">
                <span class="me-1">Address:</span>
                <?php if($vendor->activeAddress()): ?>
                  <?php echo $vendor->activeAddress()->entry ?? 'No active Address Found'; ?>

                <?php else: ?>
                  <span id="span-address" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                    No active Address Found
                  </span>
                <?php endif; ?>
              </div>
              <div class="mb-1">
                <span class="me-1">Email:</span>
                <?php if($vendor->email): ?>
                  <?php echo e($vendor->email); ?>

                <?php else: ?>
                  <span id="span-email" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Email Address Found</span>
                <?php endif; ?>
              </div>
              <div class="mb-1">
                <span class="me-1">Contact:</span>
                <?php if($vendor->email): ?>
                  <?php echo e($vendor->contact_num); ?>

                <?php else: ?>
                  <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">No Contact Number Found</span>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-auto ms-auto">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('modals'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>

<script>

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/vendors/show.blade.php ENDPATH**/ ?>