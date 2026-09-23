<style>
  fieldset {
  border: 1px solid #ccc;
  position: relative;
  padding-top: 1em;
  /* width: auto;
  height: auto; */
  display: block
}

legend {
  position: absolute;
  top:-15px;
  left:3px;
  background: #FAFBFC;
  padding: 4px 5px;
  color: #000;
  font-size: 0.8rem;
  font-weight: 500;
  width: fit-content;
  text-transform: uppercase;
}

</style>
<div class="modal modal-blur fade" id="modal-create" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document" >
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Customer with Address</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form class="needs-validation" data-ajax="true" novalidate id="create-customer-form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST')
        <div class="modal-body pb-2">
            <div class="row m-2">
              <div class="col-7 me-3 row">
                <fieldset class="col mb-4" id="type">
                  <legend class="text-muted">Customer Type:</legend>
                  <div class="px-2">
                    <label class="form-label required">Type</label>
                    <select class="form-control mb-0" name="type" id="customer-type" required>
                      <option value="ind" selected>Individual</option>
                      <option value="corp">Corporate</option>
                    </select>
                    @include('_partials.validation', [
                      'invalid' => 'select customer type'
                    ])
                  </div>
                </fieldset>
                <div class="tin_html" style="display: none;">
                  {{-- <legend class="text-muted">Tin:</legend> --}}
                  <div class="px-2">
                    <label class="form-label">TIN</label>
                    <input type="text" class="form-control" name="tin" placeholder="Enter TIN" pattern="[0-9]{9,15}" maxlength="15" minlength="9" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <div class="valid-feedback">
                      Looks good!
                    </div>
                  </div>
                </div>
                <fieldset class="col mb-4" id="tin-ind">
                  {{-- Filled by the tin_html class --}}
                </fieldset>
                <fieldset class="col-12 mb-4">
                  <legend class="text-muted" id="info-ind">Personal Info:</legend>
                  <legend class="text-muted" id="info-corp">Company Info:</legend>
                  <div class="row">
                    <div class="col-lg-12 mb-2" id="corp-div" style="display: none;">
                      <div class="px-2">
                        <label class="form-label required">Company Name</label>
                        <input type="text" class="form-control" name="company_name" placeholder="Enter Company Name" id="company_name" required>
                        @include('_partials.validation', [
                          'invalid' => ' company name'
                        ])
                      </div>
                    </div>
                    <div class="col-7" id="tin-corp">
                      {{-- Filled by the tin_html class --}}
                    </div>
                    <div class="col-6 ind-div">
                      <div class="ps-2">
                        <label class="form-label required">First Name</label>
                        <input type="text" class="form-control ps-2" name="first_name" placeholder="Enter First Name" id="first_name" required>
                        @include('_partials.validation', [
                          'invalid' => ' first name'
                        ])
                      </div>
                    </div>
                    <div class="col-6 ind-div">
                      <div class="pe-2">
                        <label class="form-label pe-2">Middle Name</label>
                        <input type="text" class="form-control" name="middle_name" placeholder="Enter Middle Name" id="middle_name">
                        <div class="valid-feedback">
                          Looks good!
                        </div>
                      </div>
                    </div>
                    <div class="col-12 mt-2 ind-div">
                      <div class="px-2">
                        <label class="form-label required">Last Name</label>
                        <input type="text" class="form-control" name="last_name" placeholder="Enter Last Name" id="last_name" required>
                        @include('_partials.validation', [
                          'invalid' => ' last name'
                        ])
                      </div>
                    </div>
                  </div>
                </fieldset>
                <fieldset class="col-12">
                  <legend class="text-muted">Contact Details:</legend>
                  <div class="row">
                    <div class="col-6">
                      <div class="ps-2">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter Email Address" id="email_address">
                        <div class="valid-feedback">
                          Looks good!
                        </div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="pe-2">
                        <label class="form-label">Contact Number</label>
                        <input type="text" class="regexInput form-control" maxlength="12" minlength="7" name="contact_num" placeholder="Enter Contact Number" id="contact_num">
                        <div class="valid-feedback">
                          Looks good!
                        </div>
                      </div>
                    </div>
                  </div>
                </fieldset>
              </div>
              <div class="col-5 row">
                <fieldset class="col-12">
                  <legend class="text-muted">Address:</legend>
                  <div class="px-2">
                    @include('_partials.forms.fields.address-fields-nullable')
                  </div>
                </fieldset>
              </div>
              @if(isset($terms) && $terms->count() > 0)
              <div class="col-7 me-3 mt-3 row">
                <fieldset class="col-12">
                  <legend class="text-muted">Payment Term:</legend>
                  <div class="row mb-3">
                    <div class="col-12">
                      <div class="ps-2">
                        <select class="form-select" name="term_id" id="term-select">
                          <option>--Select Payment term--</option>
                          @foreach($terms as $term)
                          <option value={{ $term->id }}>{{ $term->name }} : {{ $term->number_in_days }} days</option>
                          @endforeach
                        </select>
                        <div class="valid-feedback">
                          Looks good!
                        </div>
                        <div class="invalid-feedback">
                          Please enter country name
                        </div>
                      </div>
                    </div>
                  </div>
                </fieldset>
              </div>
              @endif
            </div>
        </div>
        <div class="modal-footer px-4">
          <a href="#" class="btn btn-outline ms-auto" data-bs-dismiss="modal">
            Cancel
          </a>
          <button type="submit" id="form-submit-btn" class="btn btn-primary">
            Create Customer
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
  $(document).ready(function() {
    $('#term-select').select2({
      dropdownAutoWidth: true,
      width: '100%',
      dropdownParent: $('#modal-create')
    });
  });
</script>

<script>
  $(document).ready(function() {
    $("#create-customer-form").on('submit', function(event) {
      event.preventDefault();

      let firstName = $('#first_name').val();
      let middleName = $('#middle_name').val();
      let lastName = $('#last_name').val();
      let companyName = $('#company_name').val();
      let type = $('#customer-type').val();
      let customer_id = $('input[name="customer_edit_id"]').val();

      $.get(route('customer.duplicate-check', {
          first_name: firstName,
          middle_name: middleName,
          last_name: lastName,
          company_name: companyName,
          type: type,
          customer_id: customer_id,
        })).done(function (data) {
          if(data?.duplicate == false) {
            $("#create-customer-form").off('submit').submit();
            // $('#create-customer-form').submit();
          } else {
            $("#form-submit-btn").prop("disabled", true);
            if(confirm('Duplicate data found, do you want to continue?')) {
              $("#create-customer-form").off('submit').submit();
            }
            else {
              $("#form-submit-btn").prop("disabled", false);
            }
          }
        })
    });
  });
</script>
@endpush

