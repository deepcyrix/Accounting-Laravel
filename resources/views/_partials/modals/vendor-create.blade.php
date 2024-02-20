<style>
  fieldset {
  border: 1px solid #ccc !important;
  position: relative !important;
  padding-top: 1em !important;
  display: block !important;
}

legend {
  position: absolute !important;
  top:-15px !important;
  left:3px !important;
  background: #FAFBFC !important;
  padding: 4px 5px !important;
  color: #000 !important;
  font-size: 0.8rem !important;
  font-weight: 500 !important;
  width: fit-content !important;
  text-transform: uppercase !important;
}

</style>
<div class="modal modal-blur fade" id="modal-vendor-create" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Payee with Address</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="create-vendor-form" class="needs-validation" novalidate data-ajax="true" method="POST" enctype="multipart/form-data" action="{{ route('core.vendors.ajaxStore') }}">
        @csrf
        @method('POST')
        <div class="modal-body pb-2">
          {{-- <div class="d-flex justify-content-center">
            <div class="col-7 row me-2">
              <div class="col-lg-12">
                <div class="mb-3">
                  <label class="form-label required">Type</label>
                  <select class="form-control" name="type" id="vendor-type">
                    <option value="ind" selected>Individual</option>
                    <option value="corp">Corporate</option>
                  </select>
                  @include('_partials.validation', [
                    'invalid' => "select type"
                  ])
                </div>
              </div>
              <div class="col-lg-12" id="corp-div" style="display: none;">
                <div class="mb-3">
                  <label class="form-label required">Company Name</label>
                  <input type="text" class="form-control" name="company_name" placeholder="Please Enter Company Name" id="company_name">
                  @include('_partials.validation', [
                    'invalid' => "enter company name"
                  ])
                </div>
              </div>
              <div class="col-lg-6 ind-div">
                <div class="mb-3">
                  <label class="form-label required">First Name</label>
                  <input type="text" class="form-control" name="first_name" placeholder="Your first name" id="first_name">
                  @include('_partials.validation', [
                    'invalid' => "enter first name"
                  ])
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
                  @include('_partials.validation', [
                    'invalid' => "enter last name"
                  ])
                </div>
              </div>
              <div class="col-lg-6" id="tin-div">
                <div class="mb-3">
                  <label class="form-label">TIN</label>
                  <input type="text" class="regexInput form-control" name="tin" placeholder="Please Enter TIN" id="tin" maxlength="12" minlength="9">
                </div>
              </div>
              <div class="col-lg-12">
                <div class="mb-3">
                  <label class="form-label">Email Address</label>
                  <input type="email" class="form-control" name="email" placeholder="Your email address" id="email_address">
                </div>
              </div>
              <div class="col-lg-12">
                <div class="mb-3">
                  <label class="form-label">Contact</label>
                  <input type="text" class="regexInput form-control" maxlength="12" minlength="7" name="contact_num" placeholder="Please enter contact number" id="contact_num">
                </div>
              </div>
            </div>
            <div class="col-5" style="border-left: 1px solid #bcc2bc; padding-left: 10px;">
              @include('_partials.forms.fields.address-fields-nullable')
            </div>
          </div> --}}
          <div class="row m-2">
            <div class="col-7 me-3 row">
              <fieldset class="col mb-4" id="type">
                <legend class="text-muted">Customer Type:</legend>
                <div class="px-2">
                  <label class="form-label required">Type</label>
                  <select class="form-control mb-0" name="type" id="vendor-type" required>
                    <option value="ind" selected>Individual</option>
                    <option value="corp">Corporate</option>
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select customer type'
                  ])
                </div>
              </fieldset>
              <fieldset class="col mb-4" id="tin-ind">
                <legend class="text-muted">Tin:</legend>
                <div class="px-2">
                  <label class="form-label">TIN</label>
                  <input type="text" class="regexInput form-control" name="tin" placeholder="Enter TIN" id="tin" maxlength="12" minlength="9">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                </div>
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
                  <div class="col-7" id="tin-corp" style="display: none;">
                    <div class="px-2">
                      <label class="form-label">TIN</label>
                      <input type="text" class="regexInput form-control" name="tin" placeholder="Enter TIN" id="tin" maxlength="12" minlength="9">
                      <div class="valid-feedback">
                        Looks good!
                      </div>
                    </div>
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
                      <label class="form-label">Contact</label>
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
          </div>
        </div>
        <div class="modal-footer">
          <a href="#" class="btn btn-outline ms-auto" data-bs-dismiss="modal">
            Cancel
          </a>
          <button type="submit" id="form-submit-btn" class="btn btn-primary">
            Create Vendor
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
