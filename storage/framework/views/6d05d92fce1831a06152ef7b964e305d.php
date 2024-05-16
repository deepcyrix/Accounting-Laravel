<?php $__env->startSection('title', $organization->name. ' Invoice Settings'); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<style>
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
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-4">
            <h2 class="mt-1">Billing Invoice Setting</h2>
            <p>All information here will be shown in your Organization's Invoice as headings</p>
          </div>
          <div class="px-3">
            <div class="d-flex py-1 align-items-center mb-3">
              <form id="upload-logo-form" action="<?php echo e(route('portal.uploadLogo')); ?>" method="post"
                enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update organizations')): ?>
                  <div class="me-3">
                    <label class="form-label">Upload Business Logo</label>
                    <input type="file" class="form-control" name="logo" id="logo" accept="image/*" required>
                    <small class="text-muted">Kindly upload a PNG file with no background for your logo</small>
                  </div>
                <?php endif; ?>
              </form>

              <div class="logo-preview">
                <?php if($organization->logo): ?>
                  
                  <img class="" id="attachment-img-tag" src="<?php echo e(getSftpFile($organization->logo)); ?>" height="40" width="auto">
                <?php else: ?>
                  <a href="javascript::void(0);"><img src="https://via.placeholder.com/300x112/cfd2d5/fff?text=No+Image+Uploaded"></a>
                <?php endif; ?>
              </div>
            </div>

            <div class="d-flex py-1 align-items-center mb-3">
              <form id="upload-icon-form" action="<?php echo e(route('portal.uploadIcon')); ?>" method="post"
                enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update organizations')): ?>
                  <div class="me-3">
                    <label class="form-label">Upload Business Icon</label>
                    <input type="file" class="form-control" name="icon" id="icon" accept="image/*" required>
                    <small class="text-muted">Kindly upload a PNG file with no background for your icon</small>
                  </div>
                <?php endif; ?>
              </form>

              <div class="icon-preview">
                <?php if($organization->icon_logo): ?>
                  <img class="avatar avatar-lg" id="icon-attachment-img-tag" src="<?php echo e(getSftpFile($organization->icon_logo)); ?>" height="40">
                <?php else: ?>
                  <a href="javascript::void(0);"><img src="https://via.placeholder.com/112/cfd2d5/fff?text=No+Image+Uploaded"></a>
                <?php endif; ?>
              </div>
            </div>
            <h3 class="card-title mt-4 text-primary">Billing Information</h3>
            <form class="row g-3 mb-3 needs-validation" novalidate action="<?php echo e(route('portal.organization.update', encrypt($organization->id))); ?>" method="POST">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PUT'); ?>
              <input type="hidden" name="org_id" value="<?php echo e(encrypt($organization->id)); ?>">
              <div class="col-12 col-md-6 px-3">
                <div class="form-group mb-2">
                  <div class="form-label required">Billing Name: </div>
                  <input type="text" class="form-control" placeholder="Billing Name" name="organization_name"
                    value="<?php echo e($organization->name ?? old('organization_name')); ?>" required
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                    <?php echo $__env->make('_partials.validation', [
                      'invalid' => 'Enter Billing Name'
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">TIN No.: </div>
                  <input type="text" class="form-control" placeholder="TIN No." value="<?php echo e($profile->tin ?? old('tin')); ?>" name="tin" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Website: </div>
                  <input type="text" class="form-control" placeholder="Website" value="<?php echo e($profile->website ?? old('website')); ?>" name="website" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Billing Email: </div>
                  <input type="text" class="form-control" placeholder="Billing Email"
                    value="<?php echo e($profile->email ?? old('email')); ?>" name="email"
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Company Contact No.:</div>
                  <input type="text" class="form-control" placeholder="Company Contact No."
                    value="<?php echo e($profile->telephone ?? old('contact_number')); ?>" name="contact_number"
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                </div>
              </div>
              
              <div class="col-12 col-md-6 px-3">
                <div class="form-group mb-2">
                  <div class="form-label">Address Line 1: </div>
                  <input type="text" class="form-control address-input" placeholder="Line One" name="line_one" value="<?php echo e($primaryAddress?->line ?? old('line_one')); ?>" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'Enter line 1'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Address Line 2: </div>
                  <input type="text" class="form-control" placeholder="Line Two" name="line_two" value="<?php echo e($primaryAddress?->line2 ?? old('line_two')); ?>" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Country: </div>
                  <select class="form-select address-input" name="country" id="country" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                    <?php if($hasAddress): ?>
                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($country->name); ?>" <?php if($primaryAddress?->country == $country->name): echo 'selected'; endif; ?>><?php echo e($country->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'Select Country'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Region: </div>
                  <select class="form-select address-input" name="region" id="region" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                    <?php if($hasAddress): ?>
                    <?php $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $region): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($region->name); ?>" <?php if($primaryAddress?->region == $region->name): echo 'selected'; endif; ?>>
                      <?php echo e($region->name); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'Select Region'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">City: </div>
                  <select class="form-select address-input" name="city" id="city" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                    <?php if($hasAddress): ?>
                    <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($city->name); ?>" <?php if($hasAddress && $primaryAddress?->city == $city->name): echo 'selected'; endif; ?>>
                      <?php echo e($city->name); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'Select City'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Zip: </div>
                  <input type="text" name="zip" class="form-control address-input" placeholder="Zip code"
                    value="<?php echo e($primaryAddress?->zip ?? ''); ?>" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                    <?php echo $__env->make('_partials.validation', [
                      'invalid' => 'Enter zip'
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update organizations')): ?>
                <div class="bg-transparent mt-auto">
                  <div class="btn-list justify-content-end">
                    <input type="submit" value="Update" class="btn btn-primary">
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script type="text/javascript">
  $("#currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select primary currency",
  });
  $("#secondary_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select secondary currency",
  });
  $("#country").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select a country",
  });
  $("#region").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select a region",
  });
  $("#city").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select a city",
  });

</script>
<?php if(!$hasAddress): ?>
<script>
  var country = $('#country');
  $.get(route('countries.fetch'), function (data) {
    country.find('option')
      .remove()
      .end()
      .append('<option></option>')
    data.forEach(element => {
      country.append(
        $('<option></option>').val(element.name).html(element.name)
      )
    });
  })
</script>
<?php endif; ?>
<script>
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
        populateSelect2Options(route('cities.fetch', region), params, $city);
      } else {
          // If no country or region is selected, clear and trigger change for dependent dropdown
          $city.empty().trigger('change');
      }
  });
</script>

<script>
  $(document).ready(function() {
    // Function to update the required attribute based on input values
    function updateRequired() {
      // Check if any of the fields have a value
      var anyFieldValue = false;
      $('.address-input').each(function() {
        // Check if the element is a select element
        if ($(this).is('select')) {
          var selectedOption = $(this).val();
          if (selectedOption !== null && selectedOption.trim() !== '') {
            anyFieldValue = true;
            return false; // Break out of the loop once a non-empty and non-disabled field is found
          }
        } else {
          // For other input elements, use .val().trim() as before
        if ($(this).val().trim() !== '') {
          anyFieldValue = true;
          return false; // Break out of the loop once a non-empty field is found
          }
        }
      });

      // Set or unset the required attribute based on the result
      $('.address-input').prop('required', anyFieldValue);
    }

    // Attach the event listener to input fields
    $('.address-input').on('input', updateRequired);
  });
</script>


<script>
  $(document).ready(function() {
    // AJAX for logo upload
    $('#logo').change(function() {
      var formData = new FormData($('#upload-logo-form')[0]);

      $.ajax({
        url: $('#upload-logo-form').attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          if(response.success) {
            $('.logo-preview img').attr('src', response.path);
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = 'The logo was uploaded successfully.'
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);
          } else {
            var errorToast = `
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                  <div class="d-flex">
                  <div class="me-1">
                      <i class="ti ti-alert-circle icon"></i>
                  </div>
                  <div id="error-msg" class="error-msg">
                    Logo file not uploaded
                  </div>
                  </div>
                  <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
              </div>
            `;
            $('#alert-con').append(errorToast);
          }
        },
        error: function(xhr, status, error) {
          var errorToast = `
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
              <div class="d-flex">
              <div class="me-1">
                  <i class="ti ti-alert-circle icon"></i>
              </div>
              <div id="error-msg" class="error-msg">
                An error occurred while uploading the logo.
              </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            `;
            $('#alert-con').append(errorToast);
        }
      });
    });

    // AJAX for icon upload
    $('#icon').change(function() {
      var formData = new FormData($('#upload-icon-form')[0]);

      $.ajax({
        url: $('#upload-icon-form').attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          if (response.success) {
            $('.icon-preview img').attr('src', response.path);
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = 'The icon was uploaded successfully.'
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);
          } else {
            var errorToast = `
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  Icon file not uploaded
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            `;
            $('#alert-con').append(errorToast);
          }
        },
        error: function(xhr, status, error) {
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
              <div class="d-flex">
              <div class="me-1">
                  <i class="ti ti-alert-circle icon"></i>
              </div>
              <div id="error-msg" class="error-msg">
                An error occurred while uploading the icon.
              </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
          </div>
          `;
          $('#alert-con').append(errorToast);
        }
      });
    });
  });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/index.blade.php ENDPATH**/ ?>