<script type="text/javascript">
  var select2Element = $('#customer-select');
  select2Element.select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Customer",
    ajax: {
      url: '/get-customers',
      dataType: 'json',
      processResults: function (data) {
        return {
          results: data
        };
      }
    }
  });

  @if(isset($order))
    setDefaultCustomer({{ $order->customer_id }})
  @endif

  @if(isset($invoice))
    setDefaultCustomer({{ $invoice->customer_id }})
  @endif

  @if(isset($ot))
    setDefaultCustomer({{ $ot->customer_id }})
  @endif

  function setDefaultCustomer($id) {
    const customer_id = $id;
    $.ajax({
      type: 'GET',
      url: '/get-customer-details/' + customer_id,
    }).then(function (response) {
      var selectedOption = new Option(response.customer.entry, response.customer.id, true, true);
      select2Element.append(selectedOption).trigger('change');

      toggleCustomerInfo('#span-tin', 'TIN', response.customer.tin);
      toggleCustomerInfo('#span-email', 'Email', response.customer.email);
      toggleCustomerInfo('#span-address', 'Address', response.address);
      toggleCustomerInfo('#span-contact', 'Contact Number', response.customer.contact_num, 'yellow');
      if(response.customer.tin && response.customer.email && response.address) {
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
        toastr.options.allowHtml = true;
        toastr.error(errorMessage, 'Notice!', { "progressBar": true });
      }
    });
  }

  $(document).on('click', '.store-customer', function () {
    var url = route('core.customers.ajaxStore');
    var modal = $('#modal-create');
    var form = $('#create-customer-form');
    form[0].reset();
    form.attr('action', url);
    modal.find('.modal-title').text('Create Customer with Address');
    modal.find('#form-submit-btn').text('Create Customer');

    //Clears out the whole inputs in the form
    $(':input','#modal-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });

  $(document).on('click', '.update-customer', function () {
    var url = route('core.customers.ajaxUpdate');
    var cust_id = $('#customer-select').val();
    var form = $('#create-customer-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name="customer_edit_id"]').remove();

    var modal = $('#modal-create');
    modal.find('.modal-title').text('Update Customer Details');
    modal.find('#form-submit-btn').text('Update Customer');

    $.get(route('customers.getDetails', cust_id), function (data) {
      var hiddenInput = $('<input>')
        .attr({ type: 'hidden', name: 'customer_edit_id', value: cust_id });
      form.append(hiddenInput);
      if(data.customer.company_name && data.customer.first_name == null) {
        modal.find('#customer-type').val('corp').trigger('change');
        modal.find('#company_name').val(data.customer.company_name);
      } else {
        modal.find('#customer-type').val('ind').trigger('change');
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

  function toggleCustomerInfo(elementId, type, value, color)
  {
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
  $('.customerselect').on('select2:select', function (e) {
    const selectedValue = e.params.data.id;
    var editLink = $('#edit-link');
    if (!editLink.is(":visible")) {
        editLink.toggle(true);
    }
    $.ajax({
      url: '/get-customer-details/' + selectedValue,
      type: 'GET',
      success: function (response) {
        toggleCustomerInfo('#span-tin', 'TIN', response.customer.tin);
        toggleCustomerInfo('#span-email', 'Email', response.customer.email);
        toggleCustomerInfo('#span-address', 'Address', response.address);
        toggleCustomerInfo('#span-contact', 'Contact Number', response.customer.contact_num, 'yellow');
        if(response.customer.tin && response.customer.email && response.address) {
          $('#submit-btn').prop('disabled', false);
          toastr.success('Customer info updated!', 'Notice!', { "progressBar": true });
        } else {
          $('#submit-btn').prop('disabled', true);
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
          toastr.options.allowHtml = true;
          toastr.error(errorMessage, 'Notice!', { "progressBar": true });
        }
      },
      error: function (error) {
        console.error(error);
      }
    });
  });
</script>
