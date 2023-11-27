<div class="modal modal-blur fade" id="modal-vendor-create" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Payee with Address</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="create-vendor-form" method="POST" enctype="multipart/form-data" action="{{ route('core.vendors.ajaxStore') }}">
        @csrf
        <div class="modal-body">
          <div class="col-12 row">
            <div class="col-7 row">
              <div class="col-lg-12">
                <div class="mb-3">
                  <label class="form-label required">Type</label>
                  <select class="form-control" name="type" id="vendor-type">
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
              @include('_partials.forms.fields.address-fields')
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
            Cancel
          </a>
          <button type="submit" id="form-submit-btn" class="btn btn-primary ms-auto">
            Create Vendor
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
