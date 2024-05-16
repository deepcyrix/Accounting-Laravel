<script type = "text/javascript" >
  // Page loading related
  var custElmt = $('#customer-select');
  var projElmt = $('#project-select');

  var preloadedData;
  function loadInitialData() {
    $.ajax({
      url: '/get-customers',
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
    custElmt.select2({
      data: data, // Use the preloaded data
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select Customer",
    });
  }

  loadInitialData();
  <?php if(isset($order)): ?>
    setDefaultCustomer(<?php echo e($order->customer_id); ?>)
  <?php endif; ?>

  <?php if(isset($invoice)): ?>
    setDefaultCustomer(<?php echo e($invoice->customer_id); ?>)
  <?php endif; ?>

  <?php if(isset($ot)): ?>
    setDefaultCustomer(<?php echo e($ot->customer_id); ?>)
  <?php endif; ?>

  function displayResponse(response) {
    toggleCustomerInfo('#span-tin', 'TIN', response.customer.tin);
    toggleCustomerInfo('#span-email', 'Email', response.customer.email);
    toggleCustomerInfo('#span-address', 'Address', response.address);
    toggleCustomerInfo('#span-contact', 'Contact Number', response.customer.contact_num, 'yellow');
    if (response.customer.tin && response.customer.email && response.address) {
      // $('#submit-btn').prop('disabled', false);
      // toastr.info('Customer info loaded', 'Notice!', { "progressBar": true });
    } else {
      // $('#submit-btn').prop('disabled', true);
      let errorMessage = 'Please update required information:';
      if (!response.customer || !response.customer.tin) {
        errorMessage += ' <br>Customer TIN is missing.';
      }
      if (!response.customer || !response.customer.email) {
        errorMessage += ' <br>Customer email is missing.';
      }
      if (!response.address) {
        errorMessage += ' <br>Customer Address is missing.';
      }

      // flashAlert(`${errorMessage}, 'Notice!'`);
    }
  }

  function setDefaultCustomer($id) {
    const customer_id = $id;
    $.ajax({
      type: 'GET',
      url: '/get-customer-details/' + customer_id,
    }).then(function(response) {
      var selectedOption = new Option(response.customer.entry, response.customer.id, true, true);
      custElmt.append(selectedOption).trigger('change');
      $('#customer-details').removeClass('d-none');
      var editLink = $('#edit-link');
      if (!editLink.is(":visible")) {
        editLink.toggle(true);
      }
      displayResponse(response);
    });
    getProjects(customer_id);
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
  }

  function getProjects(customerId) {
    $.ajax({
      url: '/get-projects/' + customerId,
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

  function toggleCustomerInfo(elementId, type, value, color) {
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
  // End Page loading related

  // Selection Changes
  $('.customerselect').on('select2:select', function(e) {
    const custId = e.params.data.id;
    $('#customer-details').removeClass('d-none');
    var editLink = $('#edit-link');
    if (!editLink.is(":visible")) {
      editLink.toggle(true);
    }
    $.ajax({
      url: '/get-customer-details/' + custId,
      type: 'GET',
      success: function(response) {
        displayResponse(response);
      },
      error: function(error) {
        console.error(error);
      }
    });
    getProjects(custId);
  });
  // End Selection Changes

  // Modal related
  $(document).on('change', '#customer-type', function() {
    const customerType = $(this).val();
    // Set 'required' property and toggle visibility based on customerType
    $('#first_name, #last_name').prop('required', customerType === 'ind');
    $('.ind-div').toggle(customerType === 'ind');

    $('#company_name').prop('required', customerType === 'corp');
    $('#corp-div').toggle(customerType === 'corp');

    $('#info-corp').toggle(customerType== 'corp');
    $('#info-ind').toggle(customerType== 'ind');

    var tin_html = $('.tin_html').html();

    // Adjust the class of #tin-div based on customerType
    $('#tin-ind').toggleClass('col-lg-6', customerType !== 'ind');
    $('#tin-corp').toggleClass('col-lg-12', customerType === 'corp');

    $('#tin-ind').html('');
    $('#tin-corp').html('');
    if (customerType === 'ind') {
      $('#tin-ind').append(tin_html);
    }
    else if (customerType === 'corp') {
      $('#tin-corp').append(tin_html);
    }

    $('#tin-ind').toggle(customerType== 'ind')
    $('#tin-corp').toggle(customerType== 'corp')

    // $('#type').toggleClass('col-5',customerType== 'ind')
    // $('#type').toggleClass('col-12',customerType== 'corp')
  });

  function validateInputx(event) {
    const allowedChars = /^[+.*0-9]+$/;
    const input = event.key;

    if (!allowedChars.test(input)) {
      event.preventDefault();
    }
  }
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

  // $('#form-submit-btn').click(function() {
  //   var hasCompanyName = Boolean($('#company_name').val());
  //   $('#company_name').prop('required', hasCompanyName);
  //   $('#first_name').prop('required', !hasCompanyName);
  //   $('#last_name').prop('required', !hasCompanyName);
  // });

  $(document).on('click', '.store-customer', function() {
    var url = route('core.customers.ajaxStore');
    var modal = $('#modal-create');
    var form = $('#create-customer-form');
    form[0].reset();
    form.attr('action', url);
    modal.find('.modal-title').text('Create Customer with Address');
    modal.find('#form-submit-btn').text('Create Customer');
    modal.find('#customer-type').val('ind').trigger('change');

    //Clears out the whole inputs in the form
    $(':input', '#modal-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);

      $('#country').val(null).trigger('change');
  });

  $(document).on('click', '.update-customer', function() {
    var url = route('core.customers.ajaxUpdate');
    var cust_id = $('#customer-select').val();
    var form = $('#create-customer-form');
    form[0].reset();
    form.attr('action', url);

    // Remove or update the customer_edit_id input
    form.find('input[name="customer_edit_id"]').remove();
    var hiddenInput = $('<input>').attr({
      type: 'hidden',
      name: 'customer_edit_id',
      value: cust_id
    });
    form.append(hiddenInput);

    var modal = $('#modal-create');
    modal.find('.modal-title').text('Update Customer Details');
    modal.find('#form-submit-btn').text('Update Customer');

    $.get(route('customer.fetch', cust_id), function(data) {
      var customerType = (data.customer.company_name && data.customer.first_name == null) ? 'corp' : 'ind';
      modal.find('#customer-type').val(customerType).trigger('change');

      if (customerType === 'corp') {
        modal.find('#company_name').val(data.customer.company_name);
      } else {
        modal.find('#first_name').val(data.customer.first_name);
        modal.find('#middle_name').val(data.customer.middle_name);
        modal.find('#last_name').val(data.customer.last_name);
      }

      modal.find('#tin').val(data.customer.tin);
      modal.find('#email_address').val(data.customer.email);
      modal.find('#contact_num').val(data.customer.contact_num);
      modal.find('#line').val(data.customer.line);
      modal.find('#city').val(data.customer.city);
      modal.find('#region').val(data.customer.region);
      modal.find('#country').val(data.customer.country);
      modal.find('#zip').val(data.customer.zip);
    });
  });

  $(document).ready(function() {
    $('#create-customer-form').submit(function(event) {
      event.preventDefault();
      var form = $(this);
      var formData = new FormData(form[0]);
      var submitBtn = $('#form-submit-btn');

      // submitBtn.prop('disabled', true);

      $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          $('#modal-create').modal('hide');
          const cust_id = response.customer_edit_id;
          custElmt.empty();
          loadInitialData();
          if(cust_id){
            setDefaultCustomer(cust_id);
          }

          form[0].reset();
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = response.message + ',' + 'Success!'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
        },
        complete: function() {
          // submitBtn.prop('disabled', false);
        },
        error: function(xhr, status, error) {
          flashAlert(`${xhr.responseText}, 'Error!'`)
        }
      });
    });
  });
  // End Modal related
  </script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/customer-create-js.blade.php ENDPATH**/ ?>