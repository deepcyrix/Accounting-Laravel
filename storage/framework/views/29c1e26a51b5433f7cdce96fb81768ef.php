<?php $__env->startSection('title', 'Organization Roles Management'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <div class="dropdown">
        <button id="create-dropdown" class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-user-plus icon"></i>Invite User
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a class="dropdown-item" id="avail-record" href="#availableUser" role="button"
            data-bs-toggle="modal">
            <i class="ti ti-user-up me-2"></i>Add to Organization
          </a>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div id="tag_container">
    <?php echo $__env->make('core.org-roles.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<div class="modal fade scroll-out align-top" id="inviteUsers" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUsersLabel" aria-hidden="true" data-cy="entity-add-modal">
  <div class="modal-dialog modal-lg modal-dialog-scrollable short">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title"><i class="ti ti-user-plus icon"></i> Invite Users</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" id="offcanvas-form" novalidate action="<?php echo e(route('deep.invitations.process')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
      <div class="modal-body">
        <div class="scroll-track-visible">
            <div class="row">
              <div class="col-6 mt-1 mb-3">
                <label class="form-label required">Organizations <i>(can select multiple)</i></label>
                <select id="org-select" class="orgselect" name="organizations[]" multiple required data-cy="user-organization">
                  <option value="0">Technical Side</option>
                  <?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $org): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($org->id); ?>"><?php echo e($org->name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please select organizations
                </div>
               <small class="form-hint mt-1">If you cannot find the Organization, kindly <a href="">Add New</a> entry</small>
              </div>
              <div class="col-6 mb-3">
                <label class="form-label required">Roles <i>(can select multiple)</i></label>
                
                <select name="roles[]" id="role-select" class="roleselect" multiple required>
                  <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($role->id); ?>">
                      <?php echo e($role?->name); ?> (<?php echo e($role->organization?->name ?? "DeepEnd"); ?>)
                    </option>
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
        <button type="submit" class="btn btn-primary" id="form-submit-btn" data-cy="submit">Invite User</button>
      </div>
      </form>
    </div>
  </div>
</div>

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
          <div class="col-12 mt-1 mb-3">
            <label class="form-label required">Organizations</label>
            <select class="orgselect-avail" name="organization" required data-cy="user-organization">
              <option value="" selected disabled>Select Organization..</option>
              <?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $org): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e(encrypt($org->id)); ?>"><?php echo e($org->name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please select organization
            </div>
           <small class="form-hint mt-1">If you cannot find the Organization, kindly <a href="">Add New</a> entry</small>
          </div>
          <div class="col-md-12 mb-3">
            <label id="firstNameLabel" class="form-label required">Available Users</label>
            <select id="user-select" class="userselect" name="user_id" required>
              <option value="" selected disabled>Select User..</option>
              
            </select>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please select user
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 mb-3">
            <label class="form-label required">Role</label>
            <select class="roleselect-avail" name="roles[]" multiple required>
              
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
        <button type="submit" class="btn btn-primary" id="form-submit-btn">Save changes</button>
      </div>
    </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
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
<script>
  $(document).on('click', '.update-record', function () {
    var user_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('core.organization-roles.update', user_id);

    $('#form-title').text('Edit User');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.organization-roles.edit', user_id), function (data) {
      offcanvas.find('.orgselect').val(data.organizations).trigger('change');
      offcanvas.find('#role-select').val(data.roles.map(role => role[0])).trigger('change');
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>

<script type="text/javascript">
  $('#entity-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script>

<script>
  // Get the organization select element
var orgSelect = document.getElementById('org-select');

// Get the role select element
var roleSelect = document.getElementById('role-select');

var roleOrganizations = <?php echo json_encode($roleOrganizations); ?>;

  function filterRoles() {
      // Get the selected organization IDs
      // var selectedOrgs = Array.from(orgSelect.selectedOptions).map(option => option.value, optionx => option.text);
      var selectedRoles = Array.from(roleSelect.selectedOptions).map(option => option.value, optionx => option.text);

      var newValues = [];

      // Loop through the selected roles
      selectedRoles.forEach(function(roleId) {
          var org = roleOrganizations[roleId] || [];
          var orgId = org.organization_id; // Assuming `organization_id` property is defined

          if (orgId !== null && orgId !== undefined && !newValues.includes(orgId)) {
              newValues.push(orgId); // Add the organization ID to newValues
          }
      });

      // Update the select element with the new values
      $("#org-select").val(newValues).trigger('change');
  }

  // Call the filterRoles function initially to populate the roles based on the default selected organization(s)
  $(document).on('change', '#role-select', function () {
    filterRoles();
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
  $(".orgselect-avail").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organizations..",
    dropdownParent: $('#availableUser')
  });
  $(".roleselect-avail").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#availableUser')
  });
</script>
<script>
  $(document).on('change','.orgselect-avail',function(){
    var value = $(this).find(':selected').val();
    var selectElement = $('.userselect');
    var roleElement = $('.roleselect-avail');
    if(value)
    {
      $.ajax({
        url: route('org-users.fetch',value),
        method: 'GET',
        success: function(response) {
          selectElement.empty(); // Clear existing options
          selectElement.append('<option value="" disabled selected>Select User</option>');
          roleElement.empty(); // Clear existing options
          $.each(response.users, function(key, value) {
            var option = $('<option></option>').attr('value', value.id).text(value.full_name);
            selectElement.append(option); // Add fetched options
          });
          $.each(response.roles, function(key, value) {
            var option = $('<option></option>').attr('value', value.id).text(value.name);
            roleElement.append(option); // Add fetched options
          });
        }
      });
    }
  });
  $(document).on('click', '#avail-record', function () {
    var url = route('core.organization-roles.add');
    var offcanvas = $('#existing-form');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    $('#existing-form')[0].reset();
    $(':input','#existing-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
    $('#existing-form').find('.orgselect-avail').val(null).trigger('change');
    $('#existing-form').find('.userselect').val(null).trigger('change');
    $('#existing-form').find('.roleselect-avail').val(null).trigger('change');
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/org-roles/index.blade.php ENDPATH**/ ?>