<div>
  {{-- <p class="text-muted form-text">
    can't find the payee? <a href="#" data-bs-toggle="modal" data-bs-target="#modal-create">Click Here</a> to create.
  </p> --}}
  <!-- Include your modal HTML and form to create a new payee -->
  <!-- You can use Livewire modal component or any other modal library -->
  <div class="modal modal-blur fade" id="modal-create" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Create payee</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="create-payee-form" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="organization_id" value="{{ auser()->organization->id }}">
          <div class="modal-body">
            <div class="row">
              <div class="mb-3 col-lg-12">
                <div class="mb-3">
                  <label class="form-label required">Company Name</label>
                  <input type="text" class="form-control" name="company_name" placeholder="Please Enter Company Name" id="company_name">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label required">First Name</label>
                  <input type="text" class="form-control" name="first_name" placeholder="Your first name" id="first_name">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label">Middle Name</label>
                  <input type="text" class="form-control" name="middle_name" placeholder="Your middle name" id="validationMiddlename">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label required">Last Name</label>
                  <input type="text" class="form-control" name="last_name" placeholder="Your last name" id="last_name">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label required">TIN</label>
                  <input type="number" class="form-control" name="tin" placeholder="Please Enter TIN" id="tin" maxlength="12" minlength="9" required>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="mb-3">
                  <label class="form-label required">Email Address</label>
                  <input type="email" class="form-control" name="email" placeholder="Your email address" id="validationEmailAddress" required>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="mb-3">
                  <label class="form-label">Contact</label>
                  <input type="text" class="form-control" maxlength="11" minlength="11" name="contact_num" onkeypress="validateInput(event)" placeholder="Please enter contact number" id="contact_num">
                </div>
              </div>              
            </div>
          </div>
          <div class="modal-footer">
            <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
              Cancel
            </a>
            <button type="submit" id="form-submit-btn" class="btn btn-primary ms-auto">
              Create payee
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function validateInput(event) {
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
    // $('#middle_name').prop('required', !hasCompanyName);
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
        $('#payee-select').prop('disabled', true);
      },
      success: function(data) {
        // Populate the select element with the options data
        var select = $('#payee-select');
        select.empty(); // Clear previous options

        select.append($('<option></option>').val('').text('--Select--').prop('disabled', true).prop('selected', true));
        // Add the new options
        $.each(data, function(index, option) {
					console.log(option,option.entry)
          select.append($('<option></option>').val(option.id).text(option.entry));
        });
      },
      complete: function ()
      { 
        $('#select-loader').addClass('d-none');
        $('#payee-select').prop('disabled', false);
      },
    });

  };
  $(document).ready(function() {
    $('#create-payee-form').submit(function(event) {
      event.preventDefault(); // Prevent the default form submission
      
      // Get the form data
      var formData = new FormData(this);
      
      // Send an AJAX request
      $.ajax({
        url: '{{ route('core.vendors.ajaxStore') }}',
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
          // Close the modal after successful submission
          $('#modal-create').modal('hide');
          
          // Reset the form fields
          $('#create-payee-form')[0].reset();

          //rePopulate();
        },
        complete: function ()
        { 
          $('#form-submit-btn').prop('disabled', false);
        },
        error: function(xhr, status, error) {
          // Handle the error response from the server
          //console.log(xhr.responseText);
          toastr.error(''+xhr.responseText, 'Error!', { "progressBar": true });
        }
      });
    });
  });
</script>

