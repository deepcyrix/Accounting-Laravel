<?php $__env->startSection('title', 'Organization Roles'); ?>

<?php $__env->startSection('vendor-styles'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('pages-styles'); ?>
<?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/tabs.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/badge.css')); ?>">
<style>
  .org-logo-widget {
    max-width: 200px;
  }
  .header-menu {
    background-color: #fff;
  }
  ul.header-menu > .nav-item > .nav-link.active {
    border-bottom: 3px solid var(--tblr-blue);
    color: var(--tblr-blue);
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <?php echo $__env->make('_partials.org-header-menu', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <div class="row mb-2 mt-0">
    <div class="col-8"></div>
    <div class="col-4">
      <div class="col-auto ms-auto">
        <div class="btn-list">
          <a data-bs-toggle="modal" href="#inviteUsers" role="button"
            class="btn btn-primary">
              <i class="ti ti-plus icon"></i>
            Create Role
          </a>
          <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
              <i class="ti ti-command me-1"></i> Bulk Actions
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
                <i class="ti ti-trash text-decoration-none me-2"></i> Delete Selected
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="tag_container">
    <?php echo $__env->make('deep.organizations.roles.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>

<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.custom-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/organizations/roles/index.blade.php ENDPATH**/ ?>