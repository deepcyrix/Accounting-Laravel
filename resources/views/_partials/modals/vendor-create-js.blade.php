<script type="text/javascript">
  $(document).on('change', '#vendor-type', function() {
    const vendorType = $(this).val();
    $('#first_name').prop('required', vendorType === 'ind');
    $('#last_name').prop('required', vendorType === 'ind');
    $('.ind-div').toggle(vendorType === 'ind');

    $('#company_name').prop('required', vendorType === 'corp');
    $('#corp-div').toggle(vendorType === 'corp');
    if(vendorType === 'corp') {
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
  $(document).ready(function() {
    $('#create-vendor-form').submit(function(event) {
      event.preventDefault();
      var form = $('#create-vendor-form');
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
          $('#modal-vendor-create').modal('hide');
          const vendor_id = response.vendor_id;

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

          $('#create-vendor-form')[0].reset();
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

