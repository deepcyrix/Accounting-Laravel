<?php $__env->startSection('title', $organization->name. ' Users'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/badge.css')); ?>">
  <style>
    .table-responsive {
      border-radius: 5px;
    }
    .table thead th, .markdown > table thead th {
      color: var(--tblr-primary);
      background: #fff;
      padding: 0.7rem;
    }
    table#users-table tbody > tr > td:last-child {
      width: 10px;
    }
    .theme-dark .dropdown-menu-end > .dropdown-item {
      color: #fff !important;
    }
    .theme-dark .dropdown-menu-end > .dropdown-item.text-danger{
      color: red !important;
    }
    .form-check-input:checked {
      background-color: var(--tblr-azure);
    }
    .form-check-input:disabled {
      opacity: 1;
    }
    .alert-container .alert{
      width: 448px;
      margin-bottom: 0px;
    }
  </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('header-actions'); ?>
<div class="col-auto ms-auto">
  <div class="alert-container p-0" id="alert-con" >
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <div class="container-fluid">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          <?php echo $__env->make('portal.organization._partials.sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="col d-flex flex-column mb-4">
          <div class="card-body">
            
            <div class="row mb-3">
              <div class="col-4">
                <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="col-auto ms-auto">
                <div class="btn-list">
                  <a href="<?php echo e(route('portal.organization.invitations.index')); ?>" class="btn btn-outline-primary">
                    Invited Users
                  </a>
                  <div class="dropdown">
                    <button id="create-dropdown" class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                      <i class="ti ti-user-plus icon"></i>Invite User
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                      <a data-bs-toggle="modal" href="#editUser" role="button"
                        href="#" class="dropdown-item store-record">
                        <i class="ti ti-users-plus me-2"></i>New User
                      </a>
                      <a class="dropdown-item" id="avail-record" href="#availableUser" role="button"
                        data-bs-toggle="modal">
                        <i class="ti ti-user-up me-2"></i>Add to Organization
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div id="tag_container">
              <?php echo $__env->make('portal.organization.users.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
  <!-- INVITE EXISTING USER -->
  <div class="modal fade scroll-out" id="availableUser" tabindex="-1" role="dialog" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editUserLabel">Add a user to the Organization</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      <form class="needs-validation" id="existing-form" novalidate action="" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
      <div class="modal-body">
        <div class="scroll-track-visible">
          <div class="row">
            <div class="col-md-12 mb-3">
              <label id="firstNameLabel" class="form-label required">Type the complete email of the user</label>
              <input type="email" name="user_email" class="form-control" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter valid email
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 mb-3">
              <label class="form-label required">Role</label>
              <select class="roleselect-avail" name="roles[]" multiple required>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($role->id); ?>"> <?php echo e($role->name); ?></option>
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
          <button type="submit" class="btn btn-primary" id="form-submit-btn">Send Invitation</button>
        </div>
      </form>
      </div>
    </div>
  </div>
  <!-- INVITE NEW USER -->
  <div class="modal fade scroll-out" id="editUser" tabindex="-1" role="dialog" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editUserLabel">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      <form class="needs-validation" id="offcanvas-form" novalidate action="" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
      <div class="modal-body">
        <div class="scroll-track-visible">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label id="firstNameLabel" class="form-label required">First Name</label>
              <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter first name
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <label id="middleNameLabel" class="form-label required">Middle Name</label>
              <input type="text" class="form-control" name="middle_name" placeholder="Middle Name">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter last name
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <label id="lastNameLabel" class="form-label required">Last Name</label>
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
              <label class="form-label">Contact No.</label>
              <input type="text" class="form-control" id="phone-mask" name="phone" placeholder="Contact no.">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter Contact number
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Position</label>
              <input type="text" class="form-control" name="bio" placeholder="Position">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter position
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label required">Role</label>
              <select id="role-select" class="roleselect" name="roles[]" multiple required>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($role->id); ?>"> <?php echo e($role->name); ?></option>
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
          <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="form-submit-btn">Save changes</button>
        </div>
      </form>
      </div>
    </div>
  </div>

  <!-- DEACTIVATE MODAL -->
  <div class="modal modal-blur fade" id="modal-danger" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure you want to disable this user?</h3>
          <div class="text-muted">This user will no longer be able to access your organization's account when disabled.</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col">
                <form class="entity-status-form" method="POST">
                  <?php echo csrf_field(); ?>
                  <button class="btn btn-danger w-100 status-btn" data-bs-dismiss="modal">
                    Yes, disable this user
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ACTIVATE MODAL -->
  <div class="modal modal-blur fade" id="modal-primary" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure you want to activate this user?</h3>
          <div class="text-muted">This user will be able to access your organization's account when activated.</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col">
                <form class="entity-status-form" method="POST">
                  <?php echo csrf_field(); ?>
                  <button class="btn btn-primary w-100 status-btn" data-bs-dismiss="modal">
                    Yes, activate this user
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade scroll-out" id="modal-permissions" tabindex="-1" role="dialog" aria-labelledby="modal-permissions" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body">
          <div class="scroll-track-visible">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            
            <div class="container text-center">
              <div class="d-flex justify-content-center">
                <div class="user-info mb-3 d-flex align-items-center">
                  <div class="me-3">
                    <span class="avatar avatar-xl mb-3" id="user_avatar"></span>
                  </div>
                  <div class="user-details mt-0" style="text-align: left;">
                    <h3 class="m-0 mb-1" id="user_name">User Name</h3>
                    <span class="badge bg-blue-lt" id="user_role">Admin</span>
                    <span class="text-muted" id="user_position">CEO/Owner</span>
                  </div>
                </div>
              </div>
            </div>
            <form class="needs-validation" id="modal-permissions-form" novalidate action="" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>
              <div class="roles">
                <h3>Role Permissions</h3>

                <div class="alert alert-important bg-warning-lt" role="alert">
                  <div class="d-flex">
                    <div class="me-3">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M12 9v2m0 4v.01"></path>
                        <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
                      </svg>
                    </div>
                    <div class="text-muted">
                      If you require a change to your role permissions, please reach out to the system administrator for assistance.
                    </div>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-vcenter mb-3">
                    <tbody>
                      <?php $__currentLoopData = $modules->groupBy('type'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $modules): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="row-subheader">
                          <td colspan="5">
                            <h4 class="mt-1 text-primary"><?php echo e(ucfirst($type)); ?></h4>
                          </td>
                        </tr>
                        <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($module->type): ?>
                        <tr>
                          <td><?php echo e($module->name); ?></td>
                          <td>
                            <label class="form-check">
                              <input class="form-check-input" type="checkbox" <?php echo e(permissionsCheck('create ' . kebize($module->name))? 'checked':''); ?> disabled>
                              <span class="form-check-label">Create</span>
                            </label>
                          </td>
                          <td>
                            <label class="form-check">
                              <input class="form-check-input" type="checkbox" <?php echo e(permissionsCheck('list ' . kebize($module->name))? 'checked':''); ?> disabled>
                              <span class="form-check-label">Read</span>
                            </label>
                          </td>
                          <td>
                            <label class="form-check">
                              <input class="form-check-input" type="checkbox" <?php echo e(permissionsCheck('update ' . kebize($module->name))? 'checked':''); ?> disabled>
                              <span class="form-check-label">Update</span>
                            </label>
                          </td>
                          <?php if($type != 'reports'): ?>
                          <td>
                            <label class="form-check">
                              <input class="form-check-input" type="checkbox" <?php echo e(permissionsCheck('delete ' . kebize($module->name))? 'checked':''); ?> disabled>
                              <span class="form-check-label">Delete</span>
                            </label>
                          </td>
                          <?php else: ?>
                          <td>
                          </td>
                          <?php endif; ?>
                        </tr>
                        <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.calendar-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  var phoneMask = IMask(
    document.getElementById('phone-mask'), {
      mask: '+{63}(000)000-00-00'
    });
</script>
<script type="text/javascript">
  function getInitials(name) {
    var words = name.split(' ');
    var initials = '';
    for (var i = 0; i < words.length; i++) {
      var word = words[i];
      if (word.length > 0) {
        initials += word[0].toUpperCase();
      }
    }
    return initials;
  }

  $(document).on('click', '.role-permissions', function () {
    var modal = $('#modal-permissions-form');
    var user_id = $(this).data('id');
    var role = $(this).data('role');

    $.get(route('portal.organization.users.edit', user_id), function (data) {
      var userAvatar = document.getElementById('user_avatar');
      if(data.user.avatar) {
        userAvatar.style.backgroundImage = "url(/" + data.user.avatar + ")";
        userAvatar.textContent = "";
      } else {
        fname = data.user.first_name;
        lname = data.user.last_name;
        userAvatar.style.backgroundImage = "";
        userAvatar.textContent = fname.charAt(0).toUpperCase() + lname.charAt(0).toUpperCase();
      }

      $('#user_name').text(data.user.full_name);
      $('#user_position').text(data.user.bio);
      $('#user_role').text(role);
    });
  });
</script>
<script type="text/javascript">
  $(".userselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select User..",
    dropdownParent: $('#availableUser')
  });
</script>
<script type="text/javascript">
  $(".roleselect-avail").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#availableUser')
  });
</script>
<script type="text/javascript">
  $(".roleselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#editUser')
  });
</script>
<script>
  $(document).on('click', '.status-change', function () {
    var url = $(this).data('url');
    var offcanvas = $('.entity-status-form');

    offcanvas.attr('action', url);
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.organization.users.process');
    var offcanvas = $('#offcanvas-form');

    $('#editUserLabel').text('Invite a User');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    offcanvas.find('input[name=first_name]').prop('required',false);
    offcanvas.find('#firstNameLabel').removeClass('required');

    offcanvas.find('input[name=middle_name]').prop('required',false);
    offcanvas.find('#middleNameLabel').removeClass('required');

    offcanvas.find('input[name=last_name]').prop('required',false);
    offcanvas.find('#lastNameLabel').removeClass('required');

    offcanvas.find('#form-submit-btn').text('Invite');
    $("#role-select").val('').trigger('change');

    //Clears out the whole inputs in the form
    $('#offcanvas-form')[0].reset();
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.update-record', function () {
    var user_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.organization.users.update', user_id);

    $('#editUserLabel').text('Edit User');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    offcanvas.find('input[name=first_name]').prop('required',true);
    offcanvas.find('#firstNameLabel').addClass('required');

    offcanvas.find('input[name=middle_name]').prop('required',true);
    offcanvas.find('#middleNameLabel').addClass('required');

    offcanvas.find('input[name=last_name]').prop('required',true);
    offcanvas.find('#lastNameLabel').addClass('required');

    $.get(route('portal.organization.users.edit', user_id), function (data) {
      offcanvas.find('input[name="first_name"]').val(data.user.first_name);
      offcanvas.find('input[name="middle_name"]').val(data.user.middle_name);
      offcanvas.find('input[name="last_name"]').val(data.user.last_name);
      offcanvas.find('input[name="email"]').val(data.user.email);
      offcanvas.find('input[name="phone"]').val(data.user.phone);
      offcanvas.find('input[name="bio"]').val(data.user.bio);
      offcanvas.find('#role-select').val(data.roles).trigger('change');
      offcanvas.find('#form-submit-btn').text('Save changes');
    });
  });
</script>
<script>
  $(document).on('click', '#avail-record', function () {
    var url = route('portal.organization.users.add');
    var offcanvas = $('#existing-form');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    $('#existing-form')[0].reset();
    $(':input','#existing-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
    $('#existing-form').find('.userselect').val(null).trigger('change');
    $('#existing-form').find('.roleselect-avail').val(null).trigger('change');
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/users/index.blade.php ENDPATH**/ ?>