<script type="text/javascript">
  $(".customerselect").select2({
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
    var selectedValue = e.params.data.id;
    $.ajax({
      url: '/get-customer-details/' + selectedValue,
      type: 'GET',
      success: function (response) {
        // console.log(response);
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
