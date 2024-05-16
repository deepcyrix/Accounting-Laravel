<script type = "text/javascript" >
  // Page loading related
  var custElmt = $('#customer-select');
  var projElmt = $('#project-select');
  projElmt.select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Project",
  });
  if ($('.serviceselect').length > 0) {
    getServiceItems();
  }
  if ($('.orderservices').length > 0) {
    getServiceItems();
  }
  getProjects();

  var preloadedData;
  function loadInitialData() {
    $.ajax({
      url: route('customers.fetch'),
      dataType: 'json',
      success: function (data) {
        preloadedData = data;
        initializeCustomerData(preloadedData);
      },
      error: function (error) {
        console.error(error);
      }
    });
  }

  function initializeCustomerData(data) {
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
    getProjects(<?php echo e($order->customer_id); ?>);
    setProjectFromModel();
  <?php endif; ?>

  <?php if(isset($invoice)): ?>
    setDefaultCustomer(<?php echo e($invoice->customer_id); ?>)
    getProjects(<?php echo e($invoice->customer_id); ?>);
    setProjectFromModel();
  <?php endif; ?>

  <?php if(isset($ot)): ?>
    setDefaultCustomer(<?php echo e($ot->customer_id); ?>)
    getProjects(<?php echo e($ot->customer_id); ?>);
    setProjectFromModel();
  <?php endif; ?>

  <?php if(request()->get('customer_id') && request()->get('project_id')): ?>
    setDefaultCustomer(<?php echo e(request()->get('customer_id')); ?>)
    setDefaultProject(<?php echo e(request()->get('project_id')); ?>)
  <?php endif; ?>
  
  <?php if(old('customer_id')): ?>
    setDefaultCustomer(<?php echo e(old('customer_id')); ?>)
    getProjects(<?php echo e(old('customer_id')); ?>);
    setProjectFromModel();
  <?php endif; ?>

  function displayCustomerResponse(response) {
    toggleCustomerInfo('#span-tin', 'TIN', response.customer.tin);
    toggleCustomerInfo('#span-email', 'Email', response.customer.email);
    toggleCustomerInfo('#span-address', 'Address', response.address);
    toggleCustomerInfo('#span-contact', 'Contact Number', response.customer.contact_num, 'yellow');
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

  function setDefaultCustomer($id) {
    const customer_id = $id;
    $.ajax({
      type: 'GET',
      url: route('customer.fetch', customer_id),
    }).then(function(response) {
      custElmt.val(response.customer.id).trigger('change');
      $('#customer-details').removeClass('d-none');
      var editLink = $('#edit-link');
      if (!editLink.is(":visible")) {
        editLink.toggle(true);
      }
      displayCustomerResponse(response);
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
  // End Page loading related

  // Selection Changes
  custElmt.on('select2:select', function(e) {
    const customer_id = e.params.data.id;
    $('#customer-details').removeClass('d-none');
    var editLink = $('#edit-link');
    if (!editLink.is(":visible")) {
      editLink.toggle(true);
    }
    $.ajax({
      url: '/get-customer-details/' + customer_id,
      type: 'GET',
      success: function(response) {
        displayCustomerResponse(response);
      },
      error: function(error) {
        console.error(error);
      }
    });
    getProjects(customer_id);
    setProjectFromModel();
  });

  projElmt.on('change', function () {
    var id = $(this).find(':selected').val();
    $('#term-add').removeClass('d-none');
    $('#project-edit').removeClass('d-none');
    $('#project-dd').removeClass('col-12');
    $('#project-dd').addClass('col-10');
    $.ajax({
        type: 'GET',
        url: route('project.terms', id),
    }).then(function (response) {
      var customer_id = response.project.customer_id;
      var drop_customer_id = $('#customer-select').val();
      if(customer_id != null || drop_customer_id != customer_id) {
        if(customer_id != null){
          setDefaultCustomer(customer_id);
        }
        else{
          $('#customer-select').val(null).trigger('change');
        }
      }
      if ($('.serviceselect').length > 0) {
        getServiceItems(response.project.id);
      }
      var element = document.getElementById('project_amt');
      if (element !== null) {
        $('#service_anchor').removeClass('d-none');
        $("#service_anchor").attr("href", route('portal.projects.show', response.cipher));
        $('#project_amt').val(response.project.amount);
        $('#project_amt').change();
        $('.project_amt').val(response.project.amount);
        $('.project_amt').change();
        $("#term-add").attr("href", "/portal/projects/" + response.cipher);
        $("#term-add").attr("target", "_blank");
      } else {
        // console.log("PB required Element does not exist.");
      }
    });
  })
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
    var customer_id = $('#customer-select').val();
    var form = $('#create-customer-form');
    form[0].reset();
    form.attr('action', url);

    // Remove or update the customer_edit_id input
    form.find('input[name="customer_edit_id"]').remove();
    var hiddenInput = $('<input>').attr({
      type: 'hidden',
      name: 'customer_edit_id',
      value: customer_id
    });
    form.append(hiddenInput);

    var modal = $('#modal-create');
    modal.find('.modal-title').text('Update Customer Details');
    modal.find('#form-submit-btn').text('Update Customer');

    $.get(route('customer.fetch', customer_id), function(data) {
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
    // $('#create-customer-form').submit(function(event) {
    //   event.preventDefault();
    //   var form = $(this);
    //   var formData = new FormData(form[0]);
    //   var submitBtn = $('#form-submit-btn');
    //   $.ajax({
    //     url: form.attr('action'),
    //     type: 'POST',
    //     data: formData,
    //     processData: false,
    //     contentType: false,
    //     success: function(response) {
    //       $('#modal-create').modal('hide');
    //       const customer_id = response.customer_edit_id;
    //       custElmt.empty();
    //       custElmt.append('<option value=""></option>');
    //       loadInitialData();
    //       if(customer_id){
    //         setDefaultCustomer(customer_id);
    //         getProjects(customer_id);
    //         setProjectFromModel();
    //       }

    //       form[0].reset();
    //       toastr.success('' + response.message, 'Success!', {
    //         "progressBar": true
    //       });
    //     },
    //     error: function(xhr, status, error) {
    //       toastr.error('' + xhr.responseJSON.message, 'Error!', {
    //         "progressBar": true
    //       });
    //     }
    //   });
    // });
    $('#create-customer-form').submit(function(event) {
      event.preventDefault();
      var form = $(this);
      // Check if the form is valid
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
            $('#modal-create').modal('hide');
            const customer_id = response.customer_edit_id;
            custElmt.empty();
            custElmt.append('<option value=""></option>');
            loadInitialData();
            if(customer_id){
              setDefaultCustomer(customer_id);
              getProjects(customer_id);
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
            document.getElementById('create-customer-form').reset();
            form.removeClass('was-validated');
          },
          error: function(xhr, status, error) {
            $('#modal-create').modal('hide');
            flashAlert(`${xhr.responseJSON.message}, 'Error!'`)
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

    // $('#project-create-form').submit(function(event) {
    //   event.preventDefault();
    //   var form = $('#project-create-form');
    //   var formData = new FormData(this);
    //   $.ajax({
    //     url: form.attr('action'),
    //     type: 'POST',
    //     data: formData,
    //     processData: false,
    //     contentType: false,
    //     success: function(response) {
    //       $('#project-create-modal').modal('hide');
    //       $('#project-create-form')[0].reset();
    //       toastr.success(''+response.message, 'Success!', { "progressBar": true });

    //       const project_id = response.project.id;
    //       const customer_id = response.project.customer_id;

    //       projElmt.empty();
    //       if(customer_id){
    //         getProjects(customer_id);
    //         setDefaultProject(project_id);
    //       }
    //     },
    //     complete: function ()
    //     {
    //       $('#project-submit-btn').html('Create Project')
    //       $('#project-title').html('Create Project')
    //     },
    //     error: function(xhr, status, error) {
    //       toastr.error(''+xhr.responseText, 'Error!', { "progressBar": true });
    //     }
    //   });
    // });

    $('#project-create-form').submit(function(event) {
      event.preventDefault();
      var form = $('#project-create-form');
      // Check if the form is valid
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
            $('#project-create-modal').modal('hide');
            $('#project-create-form')[0].reset();
            // toastr.success(''+response.message, 'Success!', { "progressBar": true });
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = response.message;
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);


            const project_id = response.project.id;
            const customer_id = response.project.customer_id;

            projElmt.empty();
            if(customer_id){
              getProjects(customer_id);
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
            flashAlert(`${xhr.responseText}, 'Error!'`)
          }
        });

      }
      // Trigger Bootstrap form validation
      form.addClass('was-validated');
    });
  // End Modal related
  </script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/customer-project-js.blade.php ENDPATH**/ ?>