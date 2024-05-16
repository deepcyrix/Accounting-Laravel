<script type = "text/javascript" >

  // Page loading related
  var vendElmt = $('#vendor-select');
  var projElmt = $('#project-select');
  projElmt.select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Project",
  });
  getProjects();

  var preloadedData;
  function loadInitialData() {
    $.ajax({
      url: route('vendors.fetch'),
      dataType: 'json',
      success: function (data) {
        preloadedData = data; // Store the data in the variable
        initializeVendorData(preloadedData); // Initialize Select2 with the data
      },
      error: function (error) {
        console.error(error);
      }
    });
  }

  function initializeVendorData(data) {
    vendElmt.select2({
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

  <?php if(isset($advanceEntry)): ?>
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

  function displayVendorResponse(response) {
    toggleVendorInfo('#span-tin', 'TIN', response.vendor.tin);
    toggleVendorInfo('#span-email', 'Email', response.vendor.email);
    toggleVendorInfo('#span-address', 'Address', response.address);
    toggleVendorInfo('#span-contact', 'Contact Number', response.vendor.contact_num, 'yellow');
  }

  function toggleVendorInfo(elementId, type, value, color) {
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
  }

  function setDefaultVendor($id) {
    const vendor_id = $id;
    $.ajax({
      type: 'GET',
      url: route('vendor.fetch', vendor_id),
    }).then(function(response) {
      vendElmt.val(response.vendor.id).trigger('change');
      $('#payee-details').removeClass('d-none');
      // var editLink = $('#edit-link');
      // if (!editLink.is(":visible")) {
      //   editLink.toggle(true);
      // }
      displayVendorResponse(response);
    });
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

  function getProjects(payeeId) {
    $.ajax({
      url: route('vendors.projects', payeeId),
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

  function setDefaultProject($id) {
    const project_id = $id;
      $.ajax({
        type: 'GET',
        url: route('project.fetch', project_id),
      }).then(function (data) {
        projElmt.val(data.id).trigger('change');
      });
  }
  // End Page loading related

  // Selection Changes
  vendElmt.on('select2:select', function(e) {
    const vendor_id = e.params.data.id;
    $('#payee-details').removeClass('d-none');
    var editLink = $('#edit-link');
    if (!editLink.is(":visible")) {
      editLink.toggle(true);
    }
    $.ajax({
      url: route('vendor.fetch', vendor_id),
      type: 'GET',
      success: function(response) {
        displayVendorResponse(response);
      },
      error: function(error) {
        console.error(error);
      }
    });
    getProjects(vendor_id);
    setProjectFromModel();
  });

  projElmt.on('change', function () {
    var id = $(this).find(':selected').val();
    $.ajax({
        type: 'GET',
        url: route('project.fetch', id),
    }).then(function (response) {
      var vendor_id = response.vendor_id;
      var drop_vendor_id = vendElmt.val();

      if(vendor_id != null || drop_vendor_id != vendor_id) {
        setDefaultVendor(vendor_id);
      }
    });
  })
  // End Selection Changes

  // Modal related
  $('.store-vendor').click(function(){
    $('#vendor-type').trigger('change');
  })
  $(document).on('change', '#vendor-type', function() {
    const payeeType = $(this).val();
    // Set 'required' property and toggle visibility based on payeeType
    $('#first_name, #last_name').prop('required', payeeType === 'ind');
    $('.ind-div').toggle(payeeType === 'ind');

    $('#company_name').prop('required', payeeType === 'corp');
    $('#corp-div').toggle(payeeType === 'corp');

    $('#info-corp').toggle(payeeType== 'corp');
    $('#info-ind').toggle(payeeType== 'ind');

    var tin_html = $('.tin_html').html();
    $('#tin-ind').html('');
    $('#tin-corp').html('');
    if (payeeType === 'ind') {
      $('#tin-ind').append(tin_html);
    }
    else if (payeeType === 'corp') {
      $('#tin-corp').append(tin_html);
    }

    // // Adjust the class of #tin-div based on customerType
    // $('#tin-ind').toggleClass('col-lg-6', payeeType !== 'ind');
    // $('#tin-corp').toggleClass('col-lg-12', payeeType === 'corp');

    $('#tin-ind').toggle(payeeType === 'ind')
    $('#tin-corp').toggle(payeeType === 'corp')
  });

  var regexPattern = /^\d+$/;

  $('.regexInput').on('input', function() {
      var inputValue = $(this).val();
      if (!regexPattern.test(inputValue)) {
        $(this).val('');
      }
  });

  function validateInputx(event) {
    const allowedChars = /^[+.*0-9]+$/;
    const input = event.key;

    if (!allowedChars.test(input)) {
      event.preventDefault();
    }
  }
  const tinInput = document.getElementById('tin');
  if(tinInput != null) {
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

  $(document).on('click', '.store-payee', function() {
    var url = route('core.vendors.ajaxStore');
    var modal = $('#modal-create');
    var form = $('#create-payee-form');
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

  $(document).on('click', '.update-payee', function() {
    var url = route('core.vendors.ajaxUpdate');
    var payee_id = $('#vendor-select').val();
    var form = $('#create-payee-form');
    form[0].reset();
    form.attr('action', url);

    // Remove or update the payee_edit_id input
    form.find('input[name="payee_edit_id"]').remove();
    var hiddenInput = $('<input>').attr({
      type: 'hidden',
      name: 'payee_edit_id',
      value: payee_id
    });
    form.append(hiddenInput);

    var modal = $('#modal-create');
    modal.find('.modal-title').text('Update Vendor Details');
    modal.find('#form-submit-btn').text('Update Vendor');

    $.get(route('vendor.fetch', payee_id), function(data) {
      var payeeType = (data.payee.company_name && data.payee.first_name == null) ? 'corp' : 'ind';
      modal.find('#payee-type').val(payeeType).trigger('change');

      if (payeeType === 'corp') {
        modal.find('#company_name').val(data.payee.company_name);
      } else {
        modal.find('#first_name').val(data.payee.first_name);
        modal.find('#middle_name').val(data.payee.middle_name);
        modal.find('#last_name').val(data.payee.last_name);
      }

      modal.find('#tin').val(data.payee.tin);
      modal.find('#email_address').val(data.payee.email);
      modal.find('#contact_num').val(data.payee.contact_num);
      modal.find('#line').val(data.payee.line);
      modal.find('#city').val(data.payee.city);
      modal.find('#region').val(data.payee.region);
      modal.find('#country').val(data.payee.country);
      modal.find('#zip').val(data.payee.zip);
    });
  });

  $(document).ready(function() {
    $('#create-vendor-form').submit(function(event) {
      event.preventDefault();
      var form = $(this);
      if (form[0].checkValidity() === false) {
        event.preventDefault();
      }
      else{
        var formData = new FormData(form[0]);
        var submitBtn = $('#form-submit-btn');
        $.ajax({
          url: form.attr('action'),
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            $('#modal-vendor-create').modal('hide');
            const payee_id = response.payee_edit_id;
            vendElmt.empty();
            vendElmt.append('<option value=""></option>');
            loadInitialData();
            if(payee_id){
              setDefaultVendor(payee_id);
              getProjects(payee_id);
              setProjectFromModel();
            }
            let alert = document.getElementById("alert-success");
            alert.classList.remove("d-none", "fade-out"); // Remove both classes
            document.getElementById("success-msg").innerHTML = response.message;
            setTimeout(function() {
                alert.classList.add('fade-out');
            }, 1100);
          },
          complete: function(){
            document.getElementById('create-vendor-form').reset();
            form.removeClass('was-validated');
          },
          error: function(xhr, status, error) {
            console.error(xhr.responseText);
          }
        });
      }
      // Trigger Bootstrap form validation
      form.addClass('was-validated');
    });
  });

  //project modal
  $('#project-create').on('click', function () {
      $('#project-submit-btn').html('Create Project')
      $('#project-title').html('Create Project')
      $('#project-request').remove()
      $('#project-id').remove()
      $('#project-create-form')[0].reset();
      $('#project-create-form').attr('action', route('core.projects.ajaxStore'));
    });

    $("#project-edit").on('click', function(){
      var id = projElmt.find(':selected').val();
      $.get(route('project.fetch', id), function (data) {
        window.location.href = route('portal.projects.show',data.vaultCode)
      });
    });

    $('#project-create-form').submit(function(event) {
      event.preventDefault();
      var form = $('#project-create-form');
      if (form[0].checkValidity() === false) {
        event.preventDefault();
      }
      else{
        var formData = new FormData(this);
        $.ajax({
          url: form.attr('action'),
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            $('#project-create-modal').modal('hide');
            $('#project-create-form')[0].reset();
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = response.message;
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);

            const project_id = response.project.id;
            const payee_id = response.project.vendor_id;

            projElmt.empty();
            if(payee_id){
              getProjects(payee_id);
              setDefaultProject(project_id);
            }
          },
          complete: function ()
          {
            $('#project-submit-btn').html('Create Project')
            $('#project-title').html('Create Project')
          },
          error: function(xhr, status, error) {
            $('#project-create-modal').modal('hide');
            console.error(xhr.responseText);

          }
        });
      }
    });
  // End Modal related
  </script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/vendor-project-js.blade.php ENDPATH**/ ?>