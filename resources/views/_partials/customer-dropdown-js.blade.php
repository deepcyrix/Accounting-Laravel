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
        toggleCustomerInfo('#span-tin', 'TIN', response.tin);
        toggleCustomerInfo('#span-email', 'Email', response.email);
        toggleCustomerInfo('#span-contact', 'Contact Number', response.contact_num, 'yellow');
      },
      error: function (error) {
        console.error(error);
      }
    });
  });
</script>
