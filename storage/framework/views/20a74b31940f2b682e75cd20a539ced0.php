<script type = "text/javascript" >
  // Page loading related
  var select2Element = $('#vendor-select');
  var projElmt = $('#project-select');
  var preloadedData;
  function loadInitialData() {
    $.ajax({
      url: '/get-vendors',
      dataType: 'json',
      success: function (data) {
        preloadedData = data; // Store the data in the variable
        initializeSelect2(preloadedData); // Initialize Select2 with the data
      },
      error: function (error) {
        console.error(error);
      }
    });
  }

  function initializeSelect2(data) {
    select2Element.select2({
      data: data, // Use the preloaded data
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select Vendor",
    });
  }

  loadInitialData();
  <?php if(isset($pr)): ?>
    setDefaultVendor(<?php echo e($pr->payee_id); ?>)
    getProjects(<?php echo e($pr->payee_id); ?>);
    setProjectFromModel();
  <?php endif; ?>

  <?php if(isset($voucher)): ?>
    setDefaultVendor(<?php echo e($voucher->payee_id); ?>)
    getProjects(<?php echo e($voucher->payee_id); ?>);
    setProjectFromModel();
  <?php endif; ?>

  <?php if(isset($advanceEntry) && $advanceEntry->vendor_id != null): ?>
    setDefaultVendor(<?php echo e($advanceEntry->vendor_id); ?>)
    getProjects(<?php echo e($advanceEntry->vendor_id); ?>);
    setProjectFromModel();
  <?php endif; ?>

  <?php if(isset($ba)): ?>
    setDefaultVendor(<?php echo e($ba->payee_id); ?>)
    getProjects(<?php echo e($ba->payee_id); ?>);
    setProjectFromModel();
  <?php endif; ?>

  <?php if(old('vendor_id')): ?>
    setDefaultVendor(<?php echo e(old('vendor_id')); ?>)
    getProjects(<?php echo e(old('vendor_id')); ?>);
    setProjectFromModel();
  <?php endif; ?>

  function getProjects(vendorId) {
    $.ajax({
      url: '/vendor/get-projects/' + vendorId,
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        projElmt.empty();
        projElmt.append('<option value=""></option>');
        projElmt.select2({
          data: data,
          dropdownAutoWidth: true,
          width: '100%',
          placeholder: "Select Project",
        });
      }
    });
  }

  function displayResponse(response) {
    toggleVendorInfo('#span-tin', 'TIN', response.vendor.tin);
    toggleVendorInfo('#span-email', 'Email', response.vendor.email);
    toggleVendorInfo('#span-address', 'Address', response.address);
    toggleVendorInfo('#span-contact', 'Contact Number', response.vendor.contact_num, 'yellow');
    if(response.address) {
      if ($('#address-field').length) {
        $('#address-field').val(response.address);
      }
    }

    if (response.vendor.tin && response.vendor.email && response.address) {
      // $('#submit-btn').prop('disabled', false);
      // toastr.info('Vendor info loaded', 'Notice!', { "progressBar": true });
    } else {
      // $('#submit-btn').prop('disabled', true);
      let errorMessage = 'Please update required information:';
      if (!response.vendor || !response.vendor.tin) {
        errorMessage += ' <br>Vendor TIN is missing.';
      }
      if (!response.vendor || !response.vendor.email) {
        errorMessage += ' <br>Vendor email is missing.';
      }
      if (!response.address) {
        errorMessage += ' <br>Vendor Address is missing.';
      }

      // flashAlert(`${errorMessage}, 'Notice!'`, 'warning');
    }
  }

  function setProjectFromModel()
  {
    <?php if(isset($advanceEntry)): ?>
      setDefaultProject(<?php echo e($advanceEntry->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($order)): ?>
      setDefaultProject(<?php echo e($order->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($invoice)): ?>
      setDefaultProject(<?php echo e($invoice->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($ba)): ?>
      setDefaultProject(<?php echo e($ba->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($pr)): ?>
      setDefaultProject(<?php echo e($pr->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($ot)): ?>
      setDefaultProject(<?php echo e($ot->project_id); ?>);
    <?php endif; ?>

    <?php if(old('project_id')): ?>
      setDefaultProject(<?php echo e(old('project_id')); ?>);
    <?php endif; ?>
  }

  function setDefaultProject($id) {
    const project_id = $id;
      $.ajax({
        type: 'GET',
        url: route('project.fetch', project_id),
      }).then(function (data) {
        projElmt.val(data.id).trigger('change');
      });
  }

  function setDefaultVendor($id) {
    const vendor_id = $id;
    $.ajax({
      type: 'GET',
      url: route('vendor.fetch', vendor_id),
    }).then(function(response) {
      // var selectedOption = new Option(response.vendor.entry, response.vendor.id, true, true);
      // select2Element.append(selectedOption).trigger('change');
      select2Element.val(response.vendor.id).trigger('change');
      displayResponse(response);
    });
  }

  function toggleVendorInfo(elementId, type, value, color) {
    const $vendorDetails = $('#vendor-details')
    const $spanEl = $(elementId);
    color = color ?? 'pink';
    if (value) {
      $spanEl.text(value);
      $spanEl.removeClass('badge badge-outline text-' + color);
    } else {
      $spanEl.text('No ' + type + ' Found');
      if (!$spanEl.hasClass('badge badge-outline text-' + color)) {
        $spanEl.addClass('badge badge-outline text-' + color);
      }
    }

    if($vendorDetails.hasClass('d-none')) {
      $vendorDetails.removeClass('d-none')
    }
  }
  // End Page loading related

  projElmt.on('change', function () {
    var id = $(this).find(':selected').val();
    $.ajax({
        type: 'GET',
        url: route('project.terms', id),
    }).then(function (response) {
      var vendor_id = response.project.vendor_id;
      var drop_vendor_id = $('#vendor-select').val();
      if(vendor_id != null || drop_vendor_id != vendor_id) {
        setDefaultVendor(vendor_id);
      }
    });
  });

  // Selection Changes
  $('.vendorselect').on('select2:select', function(e) {
    const selectedValue = e.params.data.id;
    var editLink = $('#edit-link');
    if (!editLink.is(":visible")) {
      editLink.toggle(true);
    }
    $.ajax({
      url: route('vendor.fetch', selectedValue),
      type: 'GET',
      success: function(response) {
        displayResponse(response);
      },
      error: function(error) {
        console.error(error);
      }
    });
    getProjects(selectedValue);
    setProjectFromModel();
  });
  // End Selection Changes

  // Modal related
  $('.store-vendor').click(function(){
    $('#vendor-type').trigger('change');
  })
  $(document).on('change', '#vendor-type', function() {
    const vendorType = $(this).val();
    // Set 'required' property and toggle visibility based on vendorType
    $('#first_name, #last_name').prop('required', vendorType === 'ind');
    $('.ind-div').toggle(vendorType === 'ind');

    $('#company_name').prop('required', vendorType === 'corp');
    $('#corp-div').toggle(vendorType === 'corp');

    $('#info-corp').toggle(vendorType== 'corp');
    $('#info-ind').toggle(vendorType== 'ind');

    var tin_html = $('.tin_html').html();
    $('#tin-ind').html('');
    $('#tin-corp').html('');
    if (vendorType === 'ind') {
      $('#tin-ind').append(tin_html);
    }
    else if (vendorType === 'corp') {
      $('#tin-corp').append(tin_html);
    }

    // Adjust the class of #tin-div based on customerType
    // $('#tin-ind').toggleClass('col-lg-6', vendorType == 'ind');
    // $('#tin-corp').toggleClass('col-lg-12', vendorType === 'corp');

    $('#tin-ind').toggle(vendorType === 'ind')
    $('#tin-corp').toggle(vendorType === 'corp')
  });

  function validateInputx(event) {
    const allowedChars = /^[+.*0-9]+$/;
    const input = event.key;

    if (!allowedChars.test(input)) {
      event.preventDefault();
    }
  }
  const tinInput = document.getElementById('tin');
  if(tinInput){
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
  }


  $('#form-submit-btn').click(function() {
    var hasCompanyName = Boolean($('#company_name').val());
    $('#company_name').prop('required', hasCompanyName);
    $('#first_name').prop('required', !hasCompanyName);
    $('#last_name').prop('required', !hasCompanyName);
  });

  $(document).on('click', '.store-vendor', function() {
    var url = route('core.vendors.ajaxStore');
    var modal = $('#modal-create');
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);
    modal.find('.modal-title').text('Create Vendor with Address');
    modal.find('#form-submit-btn').text('Create Vendor');

    //Clears out the whole inputs in the form
    $(':input', '#modal-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });

  $(document).on('click', '.update-vendor', function() {
    var url = route('core.vendors.ajaxUpdate');
    var vendor_id = $('#vendor-select').val();
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);

    // Remove or update the vendor_edit_id input
    form.find('input[name="vendor_edit_id"]').remove();
    var hiddenInput = $('<input>').attr({
      type: 'hidden',
      name: 'vendor_edit_id',
      value: vendor_id
    });
    form.append(hiddenInput);

    var modal = $('#modal-create');
    modal.find('.modal-title').text('Update Vendor Details');
    modal.find('#form-submit-btn').text('Update Vendor');

    $.get(route('vendor.fetch', vendor_id), function(data) {
      var vendorType = (data.vendor.company_name && data.vendor.first_name == null) ? 'corp' : 'ind';
      modal.find('#vendor-type').val(vendorType).trigger('change');

      if (vendorType === 'corp') {
        modal.find('#company_name').val(data.vendor.company_name);
      } else {
        modal.find('#first_name').val(data.vendor.first_name);
        modal.find('#middle_name').val(data.vendor.middle_name);
        modal.find('#last_name').val(data.vendor.last_name);
      }

      modal.find('#tin').val(data.vendor.tin);
      modal.find('#email_address').val(data.vendor.email);
      modal.find('#contact_num').val(data.vendor.contact_num);
      modal.find('#line').val(data.vendor.line);
      modal.find('#city').val(data.vendor.city);
      modal.find('#region').val(data.vendor.region);
      modal.find('#country').val(data.vendor.country);
      modal.find('#zip').val(data.vendor.zip);
    });
  });

  $(document).ready(function() {
    $('#create-vendor-form').submit(function(event) {
      event.preventDefault();
      var form = $('#create-vendor-form');
      if (form[0].checkValidity() === false) {
        event.preventDefault();
      }
      else{
        var formData = new FormData(form[0]);
        $.ajax({
          url: form.attr('action'),
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            $('#modal-vendor-create').modal('hide');
            const vendor_id = response.vendor_edit_id;
            select2Element.empty();
            loadInitialData();
            if(vendor_id){
              setDefaultVendor(vendor_id);
            }
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none", "fade-out"); // Remove both classes
            document.getElementById("success-msg").innerHTML = response.message;
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);
          },
          complete: function() {
            document.getElementById('create-vendor-form').reset();
            form.removeClass('was-validated');
          },
          error: function(xhr, status, error) {
            flashAlert(`${xhr.responseText}`);
          }
        });
      }
      form.addClass('was-validated');
    });
  });
  // End Modal related
  </script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/vendor-create-js.blade.php ENDPATH**/ ?>