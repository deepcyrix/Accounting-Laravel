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
      url: '{{ route('core.vendors.fetch') }}',
      type: 'GET',
      beforeSend: function ()
      {
        $('#select-loader').removeClass('d-none');
        $('#vendor-select').prop('disabled', true);
      },
      success: function(data) {
        // Populate the select element with the options data
        var select = $('#vendor-select');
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
        $('#vendor-select').prop('disabled', false);
      },
    });
  };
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
          toastr.success(''+response.message, 'Success!', { "progressBar": true });
          $('#modal-vendor-create').modal('hide');
          const vendor_id = $('#vendor_edit_id').val();
          $('#create-vendor-form')[0].reset();
          //rePopulate();
          if(vendor_id) {
            $('#vendor-select').val(vendor_id).triggger('change');
          }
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

