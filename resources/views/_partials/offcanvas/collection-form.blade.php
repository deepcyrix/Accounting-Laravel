  <!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="history-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-file-plus me-1"></i><span id="form-title">Add Collection History</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="row">
          <input type="hidden" name="cipher" value="{{ $cipher }}">
          <input type="hidden" name="inv_type" value="{{ $module }}">
          <input type="hidden" id="balance" value="{{ $invoice->total ?? 0 }}">
          <input type="hidden" id="ptd" value="0.00">
          <div class="mb-3">
            <label class="form-label required">Date</label>
            <input type="date" id="idate" class="form-control @error('date') is-invalid @enderror" name="date" value="{{ date('Y-m-d') }}" required>
            @include('_partials.validation', [
              'invalid' => 'enter start date'
            ])
          </div>
          <div class="mb-3">
            <label class="form-label required">Amount</label>
            <input class="maskedInput form-control" id="amount-entered" data-hidden-input="collectionAmt" placeholder="0.00" min="0" />
            <input type="hidden" id="collectionAmt" name="amount" required />
            @include('_partials.validation', [
              'invalid' => 'enter amount'
            ])
          </div>
          <div class="mb-3">
            <label class="form-label required">Collection Type</label>
            <select name="type" class="form-control" required>
              <option value="" selected disabled>Select type</option>
              <option value="cash">Cash</option>
              <option value="others">Others</option>
            </select>
            @include('_partials.validation', [
              'invalid' => 'select collection type'
            ])
          </div>
          <div class="mb-3">
            <label class="form-label required">Reference ID</label>
            <input type="text" class="form-control" name="reference" placeholder="Reference ID" required>
            @include('_partials.validation', [
              'invalid' => 'enter reference'
            ])
          </div>
          <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
            @include('_partials.validation', [
              'invalid' => 'write remarks..'
            ])
          </div>
        </div>
    </div>
    <div class="offcanvas-footer">
      <p>
        <b>Amount to Apply:</b>
        <input type="text" name="amount_paid" class="form-control" id="amount-inp" readonly>
      </p>
      <p>
        {{-- <b>Amount to Credit:</b> --}}
        <b>Overpayment:</b>
        <input type="text" name="credit" id="credit-inp" class="form-control" readonly>
      </p>
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div> -->
@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<style>
  .data-field{
    content: " ";
    display: flex;
    justify-content: left;
    align-items: center;
    width:282px;
    height: 36px;
    border-radius: 4px;
    border: 1px solid var(--tblr-primary);;
    position: relative;
    margin-bottom: 1em;
  }

  .data-field span{
    margin-left: 1em;
    margin-top: 0.5em;
    font-weight: normal;
  }
  .data-field-amount::before{
   content: "Amount to Apply";
   height: 20px;
   background: var(--tblr-primary);
   border-radius: 5px;
   color: white;
   position: absolute;
   top: -10px;
   left: 10px;
   padding: 0px 5px;
  }
  .data-field-credit::before{
   content: "Amount to Credit";
   height: 20px;
   background: var(--tblr-primary);
   border-radius: 5px;
   color: white;
   position: absolute;
   top: -10px;
   left: 10px;
   padding: 0px 5px;
  }
</style>
@endpush

<div class="modal modal-right fade" id="history-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title">Add Collection History</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          <div class="row">
            <input type="hidden" name="cipher" value="{{ $cipher }}">
            <input type="hidden" name="inv_type" value="{{ $module }}">
            <input type="hidden" id="balance" value="{{ $invoice->total ?? 0 }}">
            <input type="hidden" id="ptd" value="0.00">
            <div class="mb-3">
              <label class="form-label required">Collection Date</label>
              <input type="date" id="idate" class="form-control @error('date') is-invalid @enderror" name="date" value="{{ date('Y-m-d') }}" required>
              @include('_partials.validation', [
                'invalid' => 'enter start date'
              ])
              <span id="early" class="summary-paystatus badge bg-green-lt fs-5 mt-2"><i class="ti ti-clock-hour-3 me-1"></i> Early Payment</span>
              <span id="on-time" class="summary-paystatus badge bg-cyan-lt fs-5 mt-2"><i class="ti ti-clock-hour-3 me-1"></i> On-Time Payment</span>
              <span id="overdue" class="summary-paystatus badge bg-pink-lt fs-5 mt-2"><i class="ti ti-clock-exclamation me-1"></i> Overdue</span>
            </div>
            <div class="mb-3">
              <label class="form-label required">Amount Paid</label>
              <input class="maskedInput form-control" id="amount-entered" data-hidden-input="collectionAmt" placeholder="0.00" min="0" />
              <input type="hidden" id="collectionAmt" name="amount" required />
              @include('_partials.validation', [
                'invalid' => 'enter amount'
              ])
            </div>
            <div class="mb-3">
              <label class="form-label required">Mode of Payment</label>
              <select class="mop form-control {{-- tblr-input-round --}}" name="type">
                  @foreach (App\Models\Inflows\CollectionHistory::ALLOWED_COLLECTIBLE_TYPES as $type)
                    <option value="{{ $type }}">{{ parseCollectibleType($type) }}</option>
                  @endforeach
                </select>
              @include('_partials.validation', [
                'invalid' => 'select collection type'
              ])
            </div>
            <div class="mb-3">
              <label class="form-label required">Reference No.</label>
              <input type="text" class="form-control" name="reference" placeholder="Reference ID" required>
              @include('_partials.validation', [
                'invalid' => 'enter reference'
              ])
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks (Visible to Clients)</label>
              <small class="form-hint">This message will be visible to the client when they view their invoice online.</small>
              <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
              @include('_partials.validation', [
                'invalid' => 'write remarks..'
              ])
            </div>
            <div class="mb-3">
              <label class="form-label">Proof of Payment</label>
              <small class="form-hint mt-0 pt-0">Upload files:</small>
              <input type="file" class="form-control" multiple max="5" name="attachments[]" accept="image/png, image/jpeg, .pdf, .xls, .xlsx, .doc, .docx"/>
              <div class="collection-files">
                <small class="form-hint mt-3 pt-0 mb-1">Existing files:</small>
                <div class="actual-collection-file">

                </div>
                <div class="d-flex mb-1">
                  <a href="#"><i class="ti ti-file me-1"></i> OR#11000221.jpg</a>
                  <a class="text-decoration-none text-red cursor-pointer ms-3" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                </div>
                <div class="d-flex mb-1">
                  <a href="#"><i class="ti ti-file me-1"></i> OR#11000221.jpg</a>
                  <a class="text-decoration-none text-red cursor-pointer ms-3" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                </div>
                <div class="d-flex mb-1">
                  <a href="#"><i class="ti ti-file me-1"></i> OR#11000221.jpg</a>
                  <a class="text-decoration-none text-red cursor-pointer ms-3" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                </div>
                <div class="d-flex mb-1">
                  <a href="#"><i class="ti ti-file me-1"></i> OR#11000221.jpg</a>
                  <a class="text-decoration-none text-red cursor-pointer ms-3" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Other Notes</label>
              <small class="form-hint">These notes are for internal use only and will not be visible to clients</small>
              <textarea class="form-control" name="other_notes" rows="2" placeholder="Other Notes"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="d-flex flex-column">
            <input type="hidden" name="amount_paid" class="form-control" id="amount-inp" readonly>
            <div class="data-field data-field-amount me-2">
              <span id="amount-inp-dis" class="maskedInput"></span>
            </div>
            <input type="hidden" name="credit" id="credit-inp" class="form-control" readonly>
            <div class="data-field data-field-credit">
              <span id="credit-inp-dis"></span>
            </div>
          </div>
          <button class="btn ms-auto" data-bs-dismiss="modal" aria-label="Close">
            Cancel
          </button>
          <button id="form-submit-btn" class="btn btn-primary me-auto" type="submit">
            Save
          </button>
        </div>
        </form>
      </div>
    </div>
</div>


@push('scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script>
  $('.mop').select2({
    dropdownParent: $('#history-add'),
    width: '100%'
  });
</script>
<script>
  function convertToFloat(value) {
    // Replace commas with an empty string and parse as a float
    return parseFloat(value.replace(/,/g, ''));
  }
  function formatNumber(value) {
    var parts = value.toString().split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    return parts.join('.');
  }
    
  $(document).ready(function() {
    
    $('#amount-entered').on('input', function() {
      var enteredValue = convertToFloat($(this).val());
      var maskedNumberValue = $(this).val();

      
      var balanceLeft = parseFloat($('#balance').val());
      var ptd = parseFloat($('#ptd').val());
      var overall = enteredValue + ptd;

      var amount = enteredValue;
      var credit = 0; // Initialize credit to zero

      // Check if enteredValue exceeds balanceLeft
      if (overall > balanceLeft) {
          amount = balanceLeft - ptd;
          credit = overall - balanceLeft; // Calculate credit if the entered value exceeds the balance
      }
      if (maskedNumberValue !== '') {
        var inputValue = maskedNumberValue.replace(/[^\d.]/g, '');
        var formattedValue = formatNumber(inputValue);
        var formattedCredit = formatNumber(credit.toFixed(2))

        $("#amount-inp-dis").text(formattedValue)
        $('#credit-inp-dis').text(formattedCredit)
      }

      if(isNaN(amount)){
        amount = 0.00;
      }

      $('#amount-inp').val(amount);
      
      $('#credit-inp').val(credit.toFixed(2));
      
    });
  });
</script>
<script>
  {{-- Script for the Dynamic change of Payment Status on Create/Edit modal (For Prototyping Purposes Only) --}}
  $(document).ready(function() {
    var model = "{{ $module }}";
    var userSide = "{{ userSide() }}";
    var cipher = "{{ encrypt($entity->code) }}";
    // Declare the variable in a global scope
    var dueDate = null;
    $.ajax({
      url: route(userSide +"."+ model +".fetch-due-date", {cipher: cipher}),
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        if(data.due_date){
          dueDate = data.due_date;
        }
        else{
          dueDate = new Date();
        }
      },
      error: function (error) {
        console.error(error);
        dueDate = new Date();
      }
    });
    // var dueDate = new Date(); // Let's set today's date as the due date for example only.

    // Function to format a date as YYYY-MM-DD
    function formatDate(date) {
        var d = new Date(date);
        var month = '' + (d.getMonth() + 1);
        var day = '' + d.getDate();
        var year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        return [year, month, day].join('-');
    }

    // Function to update payment status
    function updatePaymentStatus() {
        var collectionDate = $('#idate').val(); // Get collection date as a string
        var formattedDueDate = formatDate(dueDate); // Format due date as a string

        // Reset all badges
        $('.summary-paystatus').hide();

        // Compare the selected date with the due date string
        if (collectionDate < formattedDueDate) {
            $('#early').show();
        } else if (collectionDate === formattedDueDate) {
            $('#on-time').show();
        } else if (collectionDate > formattedDueDate) {
            $('#overdue').show();
        }
    }

    // Trigger the function when the date is changed
    $('#idate').on('change', updatePaymentStatus);

    // Initial check on page load
    updatePaymentStatus();
  });

</script>
@endpush
