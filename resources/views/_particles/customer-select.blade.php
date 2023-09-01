<div>
  {{-- <p class="text-muted form-text">
    can't find the customer? <a href="#" data-bs-toggle="modal" data-bs-target="#modal-create">Click Here</a> to create.
  </p> --}}
  <!-- Include your modal HTML and form to create a new customer -->
  <!-- You can use Livewire modal component or any other modal library -->
  <div class="modal modal-blur fade" id="modal-create" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Create Customer with Address</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="create-customer-form" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="organization_id" value="{{ auser()->organization->id }}">
          <div class="modal-body">
            <div class="col-12 row">
              <div class="col-7 row">
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label required">Type</label>
                    <select class="form-control" name="type" id="customer-type">
                      <option value="ind" selected>Individual</option>
                      <option value="corp">Corporate</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-12" id="corp-div" style="display: none;">
                  <div class="mb-3">
                    <label class="form-label required">Company Name</label>
                    <input type="text" class="form-control" name="company_name" placeholder="Please Enter Company Name" id="company_name">
                  </div>
                </div>
                <div class="col-lg-6 ind-div">
                  <div class="mb-3">
                    <label class="form-label required">First Name</label>
                    <input type="text" class="form-control" name="first_name" placeholder="Your first name" id="first_name">
                  </div>
                </div>
                <div class="col-lg-6 ind-div">
                  <div class="mb-3">
                    <label class="form-label">Middle Name</label>
                    <input type="text" class="form-control" name="middle_name" placeholder="Your middle name" id="middle_name">
                  </div>
                </div>
                <div class="col-lg-6 ind-div">
                  <div class="mb-3">
                    <label class="form-label required">Last Name</label>
                    <input type="text" class="form-control" name="last_name" placeholder="Your last name" id="last_name">
                  </div>
                </div>
                <div class="col-lg-6" id="tin-div">
                  <div class="mb-3">
                    <label class="form-label required">TIN</label>
                    <input type="number" class="form-control" name="tin" placeholder="Please Enter TIN" id="tin" maxlength="12" minlength="9" required>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label required">Email Address</label>
                    <input type="email" class="form-control" name="email" placeholder="Your email address" id="email_address" required>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label">Contact</label>
                    <input type="text" class="form-control" maxlength="11" minlength="11" name="contact_num" onkeypress="validateInputx(event)" placeholder="Please enter contact number" id="contact_num">
                  </div>
                </div>
              </div>
              <div class="col-5" style="border-left: 1px solid #bcc2bc; padding-left: 10px;">
                @include('_particles.address-fields')
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
              Cancel
            </a>
            <button type="submit" id="form-submit-btn" class="btn btn-primary ms-auto">
              Create Customer
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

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
      var formData = new FormData(this);
      $.ajax({
        url: '{{ route('core.customers.ajaxStore') }}',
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
          $('#modal-create').modal('hide');
          $('#create-customer-form')[0].reset();
          rePopulate();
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

