<?php $__env->startSection('title', 'Addresses'); ?>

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
          <i class="ti ti-map icon"></i>
        Add Address
      </a>
      <?php echo $__env->make('_partials.drop-actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div id="tag_container">
    <?php echo $__env->make('core.addresses.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-map me-1"></i><span id="form-title">Add Address</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PATCH'); ?>
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Module</label>
          <select class="module-select" name="module" id="mod-type" required>
            <option></option>
            <option value="User">User</option>
            <option value="Organization">Organization</option>
            <option value="Customer">Customer</option>
            <option value="Vendor">Vendor</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select module type
          </div>
        </div>
        <div class="mb-3" id="cust-div" style="display: none;">
          <label class="form-label required">Customers <i>(can select multiple)</i></label>
          <select class="cust-select" id="custselect" name="selentries[]" multiple>
            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($cust->id); ?>"><?php echo e($cust?->entry); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter customers name
          </div>
        </div>
        <div class="mb-3" id="vend-div" style="display: none;">
          <label class="form-label required">Vendors <i>(can select multiple)</i></label>
          <select class="vend-select" id="vendselect" name="selentries[]" multiple>
            <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vend): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($vend->id); ?>"><?php echo e($vend?->entry); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter vendor name
          </div>
        </div>
        <div class="mb-3" id="org-div" style="display: none;">
          <label class="form-label required">Organizations <i>(can select multiple)</i></label>
          <select class="org-select" id="orgselect" name="selentries[]" multiple>
            <?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($organization->id); ?>"><?php echo e($organization->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter organizations name
          </div>
        </div>
        <div class="mb-3" id="user-div" style="display: none;">
          <label class="form-label required">Users <i>(can select multiple)</i></label>
          <select class="user-select" id="userselect" name="selentries[]" multiple>
            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($user->id); ?>"><?php echo e($user->full_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter users name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Type</label>
          <select class="basic tblr-input-round" name="type" id="address-type" required>
            <option value=""></option>
            <option value="primary">Primary</option>
            <option value="billing">Billing</option>
            <option value="others">Others</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select address type
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Line 1</label>
          <textarea class="form-control" id="line" name="line" placeholder="Write address line 1.." rows="3" required></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter address line 1
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Line 2 (Optional)</label>
          <textarea class="form-control" id="line2" name="line2" placeholder="Write address line 2.." rows="3"></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter address line 2
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">City</label>
          <input type="text" class="form-control" name="city" placeholder="Enter city name" id="validationCity" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter city name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Region</label>
          <input type="text" class="form-control" name="region" placeholder="Enter region name" id="validationRegion" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter region name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Country</label>
          <input type="text" class="form-control" name="country" placeholder="Enter country name" id="validationCountry" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter country name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Zip/Postal Code</label>
          <input type="number" maxlength="7" class="form-control" name="zip" placeholder="Enter zip code" id="validationZip" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter zip code
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button class="btn ms-auto" type="button" data-bs-dismiss="offcanvas" aria-label="Close">
        Cancel
      </button>
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        Save
      </button>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('core.addresses.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Address'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
  $(".org-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organizations..",
    dropdownParent: $('#entity-add')
  });
  $(".cust-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Customers..",
    dropdownParent: $('#entity-add')
  });
  $(".vend-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Vendors..",
    dropdownParent: $('#entity-add')
  });
  $(".user-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Users..",
    dropdownParent: $('#entity-add')
  });
  $("#address-type").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Type..",
    dropdownParent: $('#entity-add')
  });
  $(".module-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module..",
    dropdownParent: $('#entity-add')
  });
</script>

<script>
  $(document).on('change', '#mod-type', function() {
    const modtype = $(this).val();
    $('#userselect').prop('required', modtype === 'User');
    $('#user-div').toggle(modtype === 'User');
    $('#orgselect').prop('required', modtype === 'Organization');
    $('#org-div').toggle(modtype === 'Organization');
    $('#custselect').prop('required', modtype === 'Customer');
    $('#cust-div').toggle(modtype === 'Customer');
    $('#vendselect').prop('required', modtype === 'Vendor');
    $('#vend-div').toggle(modtype === 'Vendor');
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.addresses.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Address');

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
    var url = route('customer.fetch', mod_id);

    $('#form-title').text('Edit Address');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.addresses.edit', mod_id), function (data) {
      offcanvas.find('#line').val(data.line);
      offcanvas.find('#line2').val(data.line2);
      offcanvas.find('input[name="city"]').val(data.city);
      offcanvas.find('input[name="region"]').val(data.region);
      offcanvas.find('input[name="country"]').val(data.country);
      offcanvas.find('input[name="zip"]').val(data.zip);
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/addresses/index.blade.php ENDPATH**/ ?>