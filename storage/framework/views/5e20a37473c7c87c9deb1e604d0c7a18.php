<?php $__env->startSection('title', 'Organization Users'); ?>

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

  <div id="queries-stat-totals" class="d-flex justify-content-center row px-5 mb-2">
    <div class="col-sm-6 col-lg-2">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col text-center">
              <div class="subheader">Total Users</div>
              <div class="fw-bold fs-2"><?php echo e($organization->users()->count()); ?></div>
            </div>
          </div>
        </div>
      </a>
    </div>
    <?php $__currentLoopData = $organization->platforms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-sm-6 col-lg-2">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <img src="<?php echo e(route('deep.platforms.retrieve', $platform->uuid)); ?>" height="25" alt="<?php echo e($platform->name); ?>" class="ms-1">
            </div>
            <div class="col">
              <div class="subheader"><?php echo e($platform->name); ?></div>
              <div class="fw-bold fs-2"><?php echo e($platform->users()->count()); ?></div>
            </div>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  <div class="row mb-2 mt-0">
    <div class="col-9"></div>
    <div class="col-3">
      <div class="col-auto ms-auto">
        <div class="btn-list">
          <a data-bs-toggle="modal" href="#inviteUsers" role="button"
            class="btn btn-primary">
              <i class="ti ti-user-plus icon"></i>
            Invite User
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
    <?php echo $__env->make('deep.organizations.users.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="modal fade scroll-out align-top" id="inviteUsers" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUsersLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable short">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="overlayInviteUsersLabel"><i class="ti ti-user-plus icon"></i> Invite Users</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" novalidate action="<?php echo e(route('deep.invitations.process')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="modal-body">
          <div class="scroll-track-visible">
            <div class="row">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label required">First Name</label>
                  <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter first name
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Last Name</label>
                  <input type="text" class="form-control" name="last_name" placeholder="Last Name" required>
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter last name
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Email</label>
                  <input type="email" class="form-control" name="email" placeholder="Email" required>
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter valid email
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Position</label>
                  <input type="text" class="form-control" name="position" placeholder="Position">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter position
                  </div>
                </div>
              </div>
              
              <div class="col-6 mt-1 mb-3">
                <label class="form-label required">Current Organization</label>
                <input type="hidden" name="organizations[]" value="<?php echo e($organization->id); ?>">
                <input type="hidden" name="cipher" value="<?php echo e($cipher); ?>">
                <select id="org-select" class="orgselect" name="organizations-display" disabled required>
                  <option value="<?php echo e($organization->id); ?>" selected><?php echo e($organization->name); ?></option>
                </select>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please select organizations
                </div>
              </div>
              <div class="col-6 mb-3">
                <label class="form-label required">Roles <i>(can select multiple)</i></label>
                <select id="role-select" class="roleselect" name="roles[]" multiple required>
                  <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($role->id); ?>"><?php echo e($role->name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please select roles
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Invite User</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  $(".orgselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organizations..",
    dropdownParent: $('#inviteUsers')
  });
  $(".roleselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#inviteUsers')
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.custom-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/organizations/users/index.blade.php ENDPATH**/ ?>