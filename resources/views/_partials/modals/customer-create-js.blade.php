<script type="text/javascript">
  $(document).on('change', '#customer-type', function() {
    const customerType = $(this).val();
    $('#first_name').prop('required', customerType === 'ind');
    $('#last_name').prop('required', customerType === 'ind');
    $('.ind-div').toggle(customerType === 'ind');

    $('#company_name').prop('required', customerType === 'corp');
    $('#corp-div').toggle(customerType === 'corp');
    if(customerType === 'corp') {
      $('#tin-div').removeClass('col-lg-6');
      $('#tin-div').addClass('col-lg-12');
    } else {
      $('#tin-div').removeClass('col-lg-12');
      $('#tin-div').addClass('col-lg-6');
    }
  });
</script>

<script>
  function validateInputx(event) {
    const allowedChars = /[0-9]/;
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
</script>

<script>
  $('#form-submit-btn').click(function() {
    var hasCompanyName = Boolean($('#company_name').val());
    $('#company_name').prop('required', hasCompanyName);
    $('#first_name').prop('required', !hasCompanyName);
    $('#last_name').prop('required', !hasCompanyName);
  });
</script>

<script type="text/javascript">
  function rePopulate() {
    $.ajax({
      url: '{{ route('core.customers.fetch') }}',
      type: 'GET',
      beforeSend: function ()
      {
        $('#select-loader').removeClass('d-none');
        $('#customer-select').prop('disabled', true);
      },
      success: function(data) {
        // Populate the select element with the options data
        var select = $('#customer-select');
        select.empty(); // Clear previous options

        select.append($('<option></option>').val('').text('--Select--').prop('disabled', true).prop('selected', true))
        // Add the new options
        $.each(data, function(index, option) {
          select.append($('<option></option>').val(option.id).text(option.entry));
        });
      },
      complete: function ()
      {
        $('#select-loader').addClass('d-none');
        $('#customer-select').prop('disabled', false);
      },
    });
  };
  $(document).ready(function() {
    $('#create-customer-form').submit(function(event) {
      event.preventDefault();
      var form = $('#create-customer-form');
      var formData = new FormData(this);
      $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function ()
        {
          $('#form-submit-btn').prop('disabled', true);
        },
        success: function(response) {
          $('#modal-create').modal('hide');
          const cust_id = response.customer_id;

          var select2Element = $('#customer-select');
          select2Element.select2({
            dropdownAutoWidth: true,
            width: '100%',
            ajax: {
              url: '/get-customers',
            }
          });

          $.ajax({
              type: 'GET',
              url: '/get-customer-details/' + cust_id,
          }).then(function (data) {
              var option = new Option(data.customer.entry, data.customer.id, true, true);
              select2Element.append(option).trigger('change');
              var event = $.Event('select2:select', {
                params: {
                  data: {
                    id: cust_id
                  }
                }
              });
              select2Element.trigger(event);

              // select2Element.trigger({
              //     type: 'select2:select',
              //     params: {
              //         data: .customer.id
              //     }
              // });
          });

          $('#create-customer-form')[0].reset();
          toastr.success(''+response.message, 'Success!', { "progressBar": true });
        },
        complete: function ()
        {
          $('#form-submit-btn').prop('disabled', false);
        },
        error: function(xhr, status, error) {
          toastr.error(''+xhr.responseText, 'Error!', { "progressBar": true });
        }
      });
    });
  });
</script>

