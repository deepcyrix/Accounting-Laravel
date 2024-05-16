<?php $__env->startSection('title', 'Vendors'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-tag icon"></i>
        Add Vendor
      </a>
      <a data-bs-toggle="modal" data-bs-target="#entity-import"
      class="btn btn-outline-primary">
        Import
      </a>
      <?php echo $__env->make('_partials.drop-actions', [
        'xlxs' => '#entity-export'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div id="tag_container">
    <?php echo $__env->make('core.vendors.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-tag me-1"></i><span id="form-title">Add Vendor</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
			<?php echo csrf_field(); ?>
      <?php echo method_field('PATCH'); ?>
        <div class="mb-3">
        <label class="form-label required">Organization</label>
          <select id="orgselect" class="orgselect" name="organization_id" required>
            <option value="">None</option>
            <?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($record->id); ?>"><?php echo e($record->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select Organization
          </div>
        </div>
        <div class="mb-3">
        <label class="form-label required">Company Name</label>
        <input type="text" class="form-control" name="company_name" placeholder="Please Enter Company Name" id="company_name">
        <div class="valid-feedback">
          Looks good!
        </div>
        <div class="invalid-feedback">
          Please enter company name
        </div>
      </div>
      <div class="row">
        <div class="mb-3 col-6">
          <label class="form-label required">First Name</label>
          <input type="text" class="form-control" name="first_name" placeholder="Please Enter First Name" id="first_name">
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter first name
          </div>
        </div>
        <div class="mb-3 col-6">
          <label class="form-label">Middle Name</label>
          <input type="text" class="form-control" name="middle_name" placeholder="Please Enter Middle Name" id="middle_name">
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter middle name
          </div>
        </div>
      </div>
      <div class="row">
        <div class="mb-3 col-6">
          <label class="form-label required">Last Name</label>
          <input type="text" class="form-control" name="last_name" placeholder="Please Enter Last Name" id="last_name">
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter last name
          </div>
        </div>
        <div class="mb-3 col-6">
          <label class="form-label required">TIN</label>
          <input type="number" class="form-control" name="tin" placeholder="Please Enter TIN" id="tin" maxlength="12" minlength="9" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter TIN with atleast 9 digits
          </div>
          </div>
        </div>
      <div class="mb-3">
        <label class="form-label required">Email</label>
        <input type="email" class="form-control" name="email" placeholder="Please Enter email" id="email" required>
        <div class="valid-feedback">
          Looks good!
        </div>
        <div class="invalid-feedback">
          Please enter email
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label required">Contact</label>
        <input type="text" class="form-control" name="contact_num" placeholder="Please enter contact number" id="contact_num">
        <div class="valid-feedback">
          Looks good!
        </div>
        <div class="invalid-feedback">
          Please enter contact number
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('core.vendors.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Vendor'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.export', ['url' => route('core.vendors.export')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="<?php echo e(route('core.vendors.import')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
            <path d="M5 13v-8a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2h-5.5m-9.5 -2h7m-3 -3l3 3l-3 3"></path>
         </svg>
          <h3>Import a xlsx format file.</h3>
          <div class="modal-body">
            <div class="input-group custom-file-button">
              <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
              <input type="file" class="form-control" name="importfile" id="inputGroupFile">
            </div>
            <small class="text-muted form-text">Please upload file less than 25 MB.</small>
        </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">
                  <i class="ti ti-file-import me-1"></i> Upload
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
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
    placeholder: "Select Organization..",
    dropdownParent: $('#entity-add')
  });
</script>

<script>
  $('#form-submit-btn').click(function() {
    var hasCompanyName = Boolean($('#company_name').val());
    $('#company_name').prop('required', hasCompanyName);
    $('#first_name').prop('required', !hasCompanyName);
    // $('#middle_name').prop('required', !hasCompanyName);
    $('#last_name').prop('required', !hasCompanyName);
  });
</script>

<script>
  const tinInput = document.getElementById('tin');
  tinInput.addEventListener('input', () => {
    const tinValue = tinInput.value;
    const tinLength = tinValue.length;
    if (tinLength > 0 && tinLength < 9) {
      tinInput.setCustomValidity('Please enter a valid TIN with at least 9 digits.');
    } else {
      tinInput.setCustomValidity('');
    }
    tinInput.reportValidity();
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.vendors.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Vendor');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    //Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('core.vendors.update', mod_id);

    $('#form-title').text('Edit Vendor');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.vendors.edit', mod_id), function (data) {
      offcanvas.find('input[name="company_name"]').val(data.company_name);
      offcanvas.find('input[name="first_name"]').val(data.first_name);
      offcanvas.find('input[name="middle_name"]').val(data.middle_name);
      offcanvas.find('input[name="last_name"]').val(data.last_name);
      offcanvas.find('input[name="email"]').val(data.email);
      offcanvas.find('input[name="tin"]').val(data.tin);
      offcanvas.find('input[name="contact_num"]').val(data.contact_num);
      offcanvas.find('#orgselect').val(data.organization_id).trigger('change');
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/vendors/index.blade.php ENDPATH**/ ?>