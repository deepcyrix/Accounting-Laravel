<script type="text/javascript">
  @if(isset($pr))
  const vendor_id = {{ $pr->vendor_id }};
  var select2Element = $('#vendor-select');
  select2Element.select2({
    dropdownAutoWidth: true,
    width: '100%',
    ajax: {
      url: '/get-vendors',
    }
  });

  $.ajax({
      type: 'GET',
      url: '/get-vendor-details/' + vendor_id,
  }).then(function (data) {
      var option = new Option(data.vendor.entry, data.vendor.id, true, true);
      select2Element.append(option).trigger('change');
      var event = $.Event('select2:select', {
        params: {
          data: {
            id: vendor_id
          }
        }
      });
      select2Element.trigger(event);
  });
  @else
  $(".vendorselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    ajax: {
      url: '/get-vendors',
      dataType: 'json',
      processResults: function (data) {
        return {
          results: data
        };
      }
    }
  });
  @endif

  $(document).on('click', '.store-vendor', function () {
    var url = route('core.vendors.ajaxStore');
    var modal = $('#modal-vendor-create');
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name="vendor_edit_id"]').remove();
    modal.find('.modal-title').text('Create Vendor with Address');
    modal.find('#form-submit-btn').text('Create Vendor');

    //Clears out the whole inputs in the form
    $(':input','#modal-vendor-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });

  $(document).on('click', '.update-vendor', function () {
    var url = route('core.vendors.ajaxUpdate');
    var vendor_id = $('#vendor-select').val();
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name="vendor_edit_id"]').remove();

    var modal = $('#modal-vendor-create');
    modal.find('.modal-title').text('Update Vendor Details');
    modal.find('#form-submit-btn').text('Update Vendor');

    $.get(route('vendors.getDetails', vendor_id), function (data) {
      var hiddenInput = $('<input>')
        .attr({ type: 'hidden', name: 'vendor_edit_id', value: vendor_id });
      form.append(hiddenInput);
      if(data.vendor.company_name && data.vendor.first_name == null) {
        modal.find('#vendor-type').val('corp').trigger('change');
        modal.find('#company_name').val(data.vendor.company_name);
      } else {
        modal.find('#vendor-type').val('ind').trigger('change');
        modal.find('#first_name').val(data.vendor.first_name);
        modal.find('#middle_name').val(data.vendor.middle_name);
        modal.find('#last_name').val(data.vendor.last_name);
      }
      modal.find('#tin').val(data.vendor.tin);
      modal.find('#email_address').val(data.vendor.email);
      modal.find('#contact_num').val(data.vendor.contact_num);
      modal.find('#line').val(data.formAddress.line);
      modal.find('#city').val(data.formAddress.city);
      modal.find('#region').val(data.formAddress.region);
      modal.find('#country').val(data.formAddress.country);
      modal.find('#zip').val(data.formAddress.zip);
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
  $('.vendorselect').on('select2:select', function (e) {
    const selectedValue = e.params.data.id;
    var editLink = $('#edit-link');
    if (!editLink.is(":visible")) {
        editLink.toggle(true);
    }
    $.ajax({
      url: '/get-vendor-details/' + selectedValue,
      type: 'GET',
      success: function (response) {
        toggleCustomerInfo('#span-tin', 'TIN', response.vendor.tin);
        toggleCustomerInfo('#span-email', 'Email', response.vendor.email);
        toggleCustomerInfo('#span-address', 'Address', response.address);
        toggleCustomerInfo('#span-contact', 'Contact Number', response.vendor.contact_num, 'yellow');
        if(response.vendor.tin && response.vendor.email && response.address) {
          $('#submit-btn').prop('disabled', false);
          toastr.success('Vendor info updated!', 'Notice!', { "progressBar": true });
        } else {
          $('#submit-btn').prop('disabled', true);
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
