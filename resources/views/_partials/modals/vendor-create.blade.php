<style>
  fieldset {
  border: 1px solid #ccc !important;
  position: relative !important;
  padding-top: 1em !important;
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
      <form id="create-vendor-form" class="needs-validation" novalidate data-ajax="true" method="POST" enctype="multipart/form-data" action="{{ route(userSide(). '.vendors.ajaxStore') }}">
        @csrf
        @method('POST')
        <div class="modal-body pb-2">
          <div class="row m-2">
            <div class="col-7 me-3 row">
              <fieldset class="col mb-4" id="type">
                <legend class="text-muted">Payee Type:</legend>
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
                  <div class="col-12" id="tin-corp" style="display: none;">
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
            <div class="col-12 row mt-4">
              <fieldset class="col-12">
                <legend class="text-muted">Bank Details:</legend>
                <div class="row mb-3">
                  <div class="col-6">
                    <div class="px-2">
                      <label class="form-label" for="bank_type">Account Type</label>
                      <select name="bank_type" id="bank_type" class="form-select">
                        <option value="">Select account type (optional)</option>
                        <option value="traditional">Traditional bank (e.g. BPI, BDO)</option>
                        <option value="digital">Digital bank (e.g. GoTyme)</option>
                        <option value="ewallet">E-wallet (e.g. GCash, Maya)</option>
                      </select>
                      <div class="invalid-feedback">Select an account type to match the bank details.</div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="px-2">
                      <label class="form-label" for="bank_name">Bank or E-wallet</label>
                      <input type="text" name="bank_name" id="bank_name" maxlength="100" class="form-control text-uppercase" placeholder="e.g. BPI, GoTyme, GCash" autocomplete="off">
                      <div class="invalid-feedback">Enter the bank or e-wallet name in uppercase.</div>
                    </div>
                  </div>
                  <div class="col-12 mt-3">
                    <div class="px-2">
                      <label class="form-label" for="bank_number">Account or Wallet Number</label>
                      <input type="text" name="bank_number" id="bank_number" class="form-control" inputmode="numeric" autocomplete="off" placeholder="Select an account type first">
                      <div class="form-hint" id="bank-number-hint">Traditional banks: 10-12 digits. Digital banks: 10-16 digits. E-wallets: exactly 11 digits.</div>
                      <div class="invalid-feedback" id="bank-number-feedback">Enter a valid number for the selected account type.</div>
                    </div>
                  </div>
                </div>
              </fieldset>
            </div>
          </div>
        </div>
        <div class="modal-footer mx-3">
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

@push('scripts')
<script>
  $(document).ready(function() {
    const bankType = $('#bank_type');
    const bankName = $('#bank_name');
    const bankNumber = $('#bank_number');
    const bankNumberHint = $('#bank-number-hint');

    bankName.on('input', function() {
      const cursorPosition = this.selectionStart;
      this.value = this.value.toUpperCase();
      this.setSelectionRange(cursorPosition, cursorPosition);
    });

    bankNumber.on('input', function() {
      const cursorPosition = this.selectionStart;
      const digitsBeforeCursor = this.value.slice(0, cursorPosition).replace(/[^0-9]/g, '').length;
      this.value = this.value.replace(/[^0-9]/g, '');
      const newCursorPosition = this.value.length === 0
        ? 0
        : this.value.split('').slice(0, digitsBeforeCursor).join('').length;
      this.setSelectionRange(newCursorPosition, newCursorPosition);
    });

    function updateBankNumberConstraints() {
      const accountType = bankType.val();
      const hasBankDetails = Boolean(accountType || bankName.val() || bankNumber.val());

      bankType.prop('required', hasBankDetails);
      bankName.prop('required', hasBankDetails);
      bankNumber.prop('required', hasBankDetails);
      bankNumber.removeAttr('pattern').removeAttr('minlength').removeAttr('maxlength');

      if (accountType === 'traditional') {
        bankNumber.attr({ pattern: '[0-9]{10,12}', minlength: 10, maxlength: 16 });
        bankNumberHint.text('Enter 10-16 digits for a traditional bank account.');
      } else if (accountType === 'digital') {
        bankNumber.attr({ pattern: '[0-9]{10,16}', minlength: 10, maxlength: 16 });
        bankNumberHint.text('Enter 10-16 digits for a digital bank account.');
      } else if (accountType === 'ewallet') {
        bankNumber.attr({ pattern: '[0-9]{11}', minlength: 11, maxlength: 11 });
        bankNumberHint.text('Enter exactly 11 digits for an e-wallet number.');
      } else {
        bankNumberHint.text('Traditional banks: 10-12 digits. Digital banks: 10-16 digits. E-wallets: exactly 11 digits.');
      }
    }

    bankType.add(bankName).add(bankNumber).on('input change', updateBankNumberConstraints);
    updateBankNumberConstraints();

    $("#create-vendor-form").on('submit', function(event) {
      event.preventDefault();
      if (!this.checkValidity()) {
        this.classList.add('was-validated');
        return;
      }

      let firstName = $('#first_name').val();
      let middleName = $('#middle_name').val();
      let lastName = $('#last_name').val();
      let companyName = $('#company_name').val();
      let type = $('#vendor-type').val();
      let vendor_id = $('input[name="vendor_edit_id"]').val();

      $.get(route('vendor.duplicate-check', {
          first_name: firstName,
          middle_name: middleName,
          last_name: lastName,
          company_name: companyName,
          type: type,
          vendor_id: vendor_id,
        })).done(function (data) {
          if(data?.duplicate == false) {
            $("#create-vendor-form").off('submit').submit();
          } else {
            $("#form-submit-btn").prop("disabled", true);
            if(confirm('Duplicate data found, do you want to continue?')) {
              $("#create-vendor-form").off('submit').submit();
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
