<?php $__env->startSection('title', 'Address Book for '. $modelClass->entry); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/select2/select2-first-style.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/plugins/sweetalert2.min.css')); ?>">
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
        <i class="ti ti-plus icon"></i>
        New Address
      </a>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="perspect-list">
    <div class="row">
      <?php $__empty_1 = true; $__currentLoopData = $modelClass->addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
        <div class="card dip-item w-100">
          <div class="card-header align-items-start border-0">
            <div>
              <div class="card-title">
                <a href="" target="_blank">
                  <?php echo e(ucfirst($address->type) ?? '-'); ?>

                  <?php echo e($address->is_active == true ? '(default address)' : ''); ?>

                </a>
              </div>
            </div>
            <div class="card-actions" style="z-index: 99">
              <div class="dropdown">
                <a class="card-dropdown cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="ti ti-dots-vertical icon"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end" style="">
                  <a class="dropdown-item me-1 update-record" data-id="<?php echo e($address->id); ?>" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>Edit
                  </a>
                  <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('core.addresses.destroy', $address->id)); ?>"><i class="ti ti-trash"></i>Delete
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="card-body d-flex flex-column pt-0">
            <div class="row g-2 align-items-center">
              <div class="col">
                <h4 class="card-title m-0">
                  <form action="<?php echo e(route('core.addresses.setActive', [ 'model'=> class_basename($modelClass) ,'id'=> encrypt($modelClass->code)])); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="address_id" id="address_id" value="<?php echo e($address->id); ?>">
                    <?php if( $address->is_active == true ): ?>

                    <?php else: ?>
                      <button type="submit" class="btn btn-primary">Set as Default</button>
                    <?php endif; ?>
                  </form>
                  
                </h4>
                <div class="text-muted">
                  <?php echo $address?->entry ?? '-'; ?>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        No Items Found
      <?php endif; ?>
    </div>
    <div class="text-center mt-4">
      <?php echo $modelClass->addresses()->paginate()->render(); ?>

    </div>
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
          
          <input type="hidden" id="hidden-region">
          <input type="hidden" id="hidden-city">
          <input type="hidden" name="selentries[]" value="<?php echo e($modelClass->id); ?>">
          <input type="hidden" name="module" id="module" class="form-control" value="<?php echo e(class_basename($modelClass)); ?>" readonly>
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
          <label class="form-label required">Country</label>
          <select class="form-select address-input" name="country" id="country" required>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter country name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Region</label>
          <select class="form-select address-input" name="region" id="region" required>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter region name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">City</label>
          <select class="form-select address-input" name="city" id="city" required>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter city name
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
      <div class="d-flex">
        <button class="btn flex-grow-1 ms-auto me-2"type="button">
          Cancel
        </button>
        <button id="form-submit-btn" class="btn flex-grow-1 btn-primary me-auto" type="submit">
          Save
        </button>
      </div>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Address'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="<?php echo e(asset('doi/js/vendors/select2.full.min.js')); ?>"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>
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
  $(document).on('click', '.store-record', function () {
    var url = route('core.addresses.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Address');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#address-type').val('').trigger('change');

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
    var url = route('core.addresses.update', mod_id);

    $('#form-title').text('Edit Address');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.addresses.edit', mod_id), function (data) {
      offcanvas.find('#address-type').val(data.type).trigger('change');
      offcanvas.find('#line').val(data.line);
      offcanvas.find('#line2').val(data.line2);
      setTimeout(function() {
        offcanvas.find('#country').val(data.country).trigger('change');
      }, 500);
      $('#hidden-region').val(data.region);
      $('#hidden-city').val(data.city);
      offcanvas.find('input[name="zip"]').val(data.zip);
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#country").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a country",
      // dropdownParent: $('#modal-create')
      dropdownParent: $('#country').parent()
    });
    $("#region").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a region",
      // dropdownParent: $('#modal-create')
      dropdownParent: $('#region').parent()
    });
    $("#city").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a city",
      // dropdownParent: $('#modal-create')
      dropdownParent: $('#city').parent()

    });
    var country = $('#country');
    $.get(route('countries.fetch'), function (data) {
      country
        .find('option')
        .remove()
        .end()
        .append('<option></option>')
      data.forEach(element => {
        country.append(
          $('<option></option>').val(element.name).html(element.name)
        )
      });
    })
  });

  // Function to populate options for Select2
  function populateSelect2($select2,params, data) {
      $select2.empty(); // Clear existing options
      $select2.append('<option></option>'); // Add an empty option
      data.forEach(function (element) {
          $select2.append($('<option></option>').val(element.name).html(element.name));
      });
      $select2.trigger('change'); // Trigger change event to update Select2
      if(params){
        $select2.val(params).trigger('change');
      }
  }

  // Function to make an Ajax request and populate Select2
  function populateSelect2Options(route, params, $select2) {
      $.get(route, params, function (data) {
        populateSelect2($select2,params, data);
      });
  }

  // Country change event
  $('#country').change(function () {
      var country = this.value;
      var $region = $('#region');
      var $city = $('#city');
      var params = $('#hidden-region').val();

      if (country) {
        // Make an Ajax request to get regions for the selected country
        // populateSelect2Options(route('api.world.states', country), params, $region);
        populateSelect2Options(route('regions.fetch', country), params, $region);
      } else {
        // If no country is selected, clear and trigger change for dependent dropdowns
        $region.empty().trigger('change');
        $city.empty().trigger('change');
      }
  });

  // Region change event
  $('#region').change(function () {
      var region = this.value;
      var country = $('#country').val();
      var $city = $('#city');
      var params = $('#hidden-city').val();

      if (country && region) {
        // Make an Ajax request to get cities for the selected country and region
        // populateSelect2Options(route('api.world.cities', { country: country, state: region }), params, $city);
        populateSelect2Options(route('cities.fetch', region), params, $city);
      } else {
          // If no country or region is selected, clear and trigger change for dependent dropdown
          $city.empty().trigger('change');
      }
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'. userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/address-book.blade.php ENDPATH**/ ?>