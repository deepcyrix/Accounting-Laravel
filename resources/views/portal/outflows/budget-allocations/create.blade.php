@extends('_layouts.portal')

@section('title', 'New Budget Allocation')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.solarform-style')
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="prf-form" action="{{ route('portal.budget-allocations.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="card card-lg">
          <div class="card-body p-3">
            @include('_particles.org-info', ['organization' => $org])
            <section id="doc-title">
              <h1 class="text-center">BUDGET ALLOCATION FORM</h1>
              <div id="doc-id" class="text-center mb-3">
                <strong>BAF No. 
                  <span class="text-muted fs-4"><<<span> Auto <span>>></span> 
                </strong>
              </div>
            </section>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-vcenter">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                        <td class="col-8 ps-2" id="ca_project_readonly" style="display:none;">
                          <span id="project_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_project_required">
                          <select id="dynamic-option" name="project" class="form-control projselect" required>
                            @foreach($projects as $project)
                              <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                        <td class="col-8 p-2">
                          <div class="position-relative">
                            <select class="form-control payeeselect" name="payee" id="payee-select">
                              <option selected disabled>Select Payee</option>
                              @foreach($payees as $payee)
                                <option id="{{ $payee->code }}" value="{{ $payee->id }}">{{ $payee->entry }}</option>
                              @endforeach
                            </select>
                            <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                              <div class="spinner-border" role="status"></div>
                            </div>
                          </div>
                          <p class="text-muted form-text">
                            can't find the payee? <a href="#" data-bs-toggle="modal" data-bs-target="#modal-create">Click Here</a> to create.
                          </p>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 ps-2" id="ca_requestor_readonly" style="display:none;">
                          {{-- <input type="hidden" name="requestor_hidden" id="requestor_readonly"> --}}
                          <span id="requestor_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_requestor_required">
                          <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{ old('requestor') }}" id="requestor-input" placeholder="Enter requestor name.." required>
                          @error('requestor')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" required value="{{ date('Y-m-d') }}">
                          @error('request_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Frequency:</td>
                        <td class="col-8 p-2">
                          <select class="basic tblr-input-round" name="frequency" id="freq-type">
                            <option></option>
                            <option value="onetime" selected>Onetime</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="yearly">Yearly</option>
                          </select>
                        </td>
                      </tr>
                      <tr id="approx-date-tr">
                        <td class="col-4 trlabel ps-2">Approximate Date:</td>
                        <td class="col-8 p-1">
                          <input id="approx-date-input" type="date" class="form-control @error('approx_date') is-invalid @enderror" name="approx_date" required value="{{ date('Y-m-d') }}">
                          <i><small id="date-small" class="text-muted"></small></i>
                          @error('approx_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr id="approx-date-weekly-tr">
                        <td class="col-4 trlabel ps-2">Weekday:</td>
                        <td class="col-8 p-1">
                          <select id="weekday-select" name="weekday" class="form-control @error('weekday') is-invalid @enderror" role="select" required>
                            <option selected disabled>Select Weekday</option>
                            <option value="1">Monday</option>
                            <option value="2">Tuesday</option>
                            <option value="3">Wednesday</option>
                            <option value="4">Thursday</option>
                            <option value="5">Friday</option>
                          </select>
                          <i><small id="weekday-small" class="text-muted"></small></i>
                          @error('weekday')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr id="rangedate-tr" style="display: none;">
                        <td class="col-4 trlabel ps-2">Applicable Period:</td>
                        <td class="col-8 p-1">
                          <input type="text" id="reportrange" class="form-control @error('range_date') is-invalid @enderror" name="range_date" required value="{{ date('Y-m-d') }}">
                          @error('range_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose:</td>
                        <td class="col-8 ps-2" id="ca_purpose_readonly" style="display:none;">
                          {{-- <input type="hidden" name="purpose_hidden" id="purpose_readonly"> --}}
                          <span id="purpose_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_purpose_required">
                          <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ old('purpose') }}" placeholder="Enter purpose.." required>
                          @error('purpose')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Expense Description and Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                        <td class="col-8 pritem-repeater m-0 pb-0 pt-1">
                        <div>
                          <div class="row">
                            <div class="col-12 mb-1">
                              <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-bind='click: addLine'></i>Add Expense Item</button>
                            </div>
                          </div>
                          <div class="row mb-1" data-bind='foreach: lines'>
                            <div class="col-md-11 col-11">
                              <div class="input-group">
                                <input size="4" type="text" data-bind='value: budget_item' aria-label="Expense Item" class="form-control @error('budget_item') is-invalid @enderror" placeholder="Expense Item">
                                @error('budget_item')
                                  <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                  </span>
                                @enderror
                                <div class="input-icon">
                                  <span class="input-icon-addon" style="width:10px">
                                    ₱
                                  </span>
                                  <input type="number" data-bind='value: budget_amt, valueUpdate: "afterkeydown"' class="form-control budget_amt @error('budget_amt') is-invalid @enderror" placeholder="Amount" value="0.00" step="0.1">
                                  @error('budget_amt')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>
                              </div>
                            </div>
                            <div class="col-md-1 col-1">
                              <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#pr-item-delete-modal" data-bind='click: $parent.removeLine'>
                                <i class="ti ti-trash icon"></i>
                              </button>
                            </div>
                          </div>
                        </div>
                        <div class="mb-2">
                          <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" data-bind='value: grandTotal()' >
                          <input type="hidden" name="so_lines" data-bind='value: soItems'>
                          <strong>Total:</strong>
                          <strong id="total_amt_breakdown" style="border-bottom-style: double;"><h4 data-bind='text: formatCurrency(grandTotal())'></h4></strong>
                          <strong id="breakdown_cta"></strong>
                        </div>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-1">
                          <textarea class="form-control" data-bs-toggle="autosize" name="notes" placeholder="Write notes here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;"></textarea>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>
          </div>
        </div>
        </form>
      </div>

      <div class="col-lg-3">
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="mb-2">
                <label class="form-label">Certified Correct By</label>
                <input form="ca-form" type="text" class="form-control" name="approved_by" placeholder="Certified correct by..">
              </div>
              <div class="d-flex bd-highlight mb-2">
                <div class="bd-highlight">
                  <button id="draft-btn" data-bind='click: draftForm' class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="left"> Draft</span></button>
                </div>
                <div class="ms-auto bd-highlight">
                  <button id="submit-btn" data-bind='click: submitForm' class="btn btn-success"><i class="ti ti-printer icon"></i> Save For Printing</button>
                </div>
              </div>
              <div class="d-grid gap-2">
                <hr class="m-0">
                <button id="reset-btn" data-bind='click: resetForm' class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script type="text/javascript" src="{{ asset('doi/js/scripts/forms/date-range-picker.js') }}"></script>
  @include('_particles.payee-select')
@endsection

@section('page-scripts')
@include('_partials.format-currency-js')
<script>
  $(".payeeselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    tags: true
  });
  $("#freq-type").select2({
    placeholder: "Select Frequency",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script type="text/javascript">
  $(".projselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    tags: true
  });
</script>
<script type="text/javascript">
  function compareMsg(){
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    var totalBrkdwnAmt = $('#total_amt_breakdown_inp').val();
    var totalAmt = $('#total_amt').val();
    var totalmsg = $('#breakdown_cta');

    if(totalBrkdwnAmt == totalAmt){
      totalmsg.html('Amount requested and breakdown <strong>matched</strong>.');
    } else {
      if(totalBrkdwnAmt > totalAmt){
        var xdiff1 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-danger">Cash to reimburse: ' + formatter.format(Math.abs(xdiff1)) + '</span>.');
      } else {
        var xdiff2 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-success">Cash to return: ' + formatter.format(Math.abs(xdiff2)) + '</span>.');
      }
    }
  }
</script>

<script>
  var weekdayRow = document.getElementById('approx-date-weekly-tr');
  var weekdaySelect = document.getElementById('weekday-select');
  var approxDateRow = document.getElementById('approx-date-tr');
  var approxDateInput = document.getElementById('approx-date-input');
  var applicablePeriodRow = document.getElementById('rangedate-tr');
  var reportRangeInput = document.getElementById('reportrange');
  var dateSmall = document.getElementById('date-small');
  var now = new Date();
  var todayDate = now.toISOString().slice(0, 10);

  weekdayRow.style.display = 'none';
  weekdaySelect.removeAttribute('required');
  approxDateRow.style.display = 'table-row';
  approxDateInput.setAttribute('required', 'required');

  $(document).on('change', '#freq-type', function(){
    var frequency = this.value;
    approxDateInput.value = todayDate;
    var modifiedFrequency = frequency.replace(/ly$/, '');
    var smallText = 'Set date of the ' + modifiedFrequency.toLowerCase();

    switch(frequency) {
      case 'onetime':
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'table-row';
        approxDateInput.setAttribute('required', 'required');
        applicablePeriodRow.style.display = 'none';
        reportRangeInput.removeAttribute('required');
        break;
      case 'daily':
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'none';
        approxDateInput.removeAttribute('required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      case 'weekly':
        dateSmall.textContent = smallText;
        weekdayRow.style.display = 'table-row';
        weekdaySelect.setAttribute('required', 'required');
        approxDateRow.style.display = 'none';
        approxDateInput.removeAttribute('required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      case 'monthly':
        dateSmall.textContent = smallText;
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'table-row';
        approxDateInput.setAttribute('required', 'required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      case 'quarterly':
        dateSmall.textContent = smallText;
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'table-row';
        approxDateInput.setAttribute('required', 'required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      case 'yearly':
        dateSmall.textContent = smallText;
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'table-row';
        approxDateInput.setAttribute('required', 'required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      default:
        break;
    }
  });
</script>

<script>
  var approxDateRow = document.getElementById('approx-date-tr');
  var approxDateInput = document.getElementById('approx-date-input');

  if (approxDateRow.style.display !== 'none') {
    approxDateInput.addEventListener('change', function() {
      var selectedDate = this.value;
      console.log("Approximate Date changed to: " + selectedDate);
      // Perform additional actions or logic based on the selected date
    });
  }
</script>

<script type="text/javascript">
  var ItemLine = function() {
    var self = this;
    self.budget_item = ko.observable();
    self.budget_amt = ko.observable(1);
    // self.subtotal = ko.pureComputed(function() {
    //   return self.budget_amt();
    // });
  };

  var ItemTotal = function() {
    var self = this;
    self.soItems = ko.observable();
    self.lines = ko.observableArray([new ItemLine()]);
    self.grandTotal = ko.pureComputed(function() {
        let total = 0;
        $.each(self.lines(), function() { total += parseInt(this.budget_amt()) });
        var dataToSave = $.map(self.lines(), function(line) {
          return {
            budget_item: line.budget_item(),
            budget_amt: line.budget_amt(),
            //subtotal: line.subtotal()
          }
        });
        self.soItems(JSON.stringify(dataToSave));
        return total;
    });

    self.addLine = function() { self.lines.push(new ItemLine()) };
    self.removeLine = function(line) { self.lines.remove(line) };

    self.submitForm = function() {
      if(self.grandTotal() > 0){
        Swal.fire({
          title: "Are you sure to submit form?",
          text: "Confirm to proceed..",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            $("#prf-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
        toastr.error('Invalid amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    }

    self.draftForm = function() {
      if(self.grandTotal() > 0){
        Swal.fire({
          title: "Are you sure to submit form?",
          text: "Confirm to proceed..",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            $("#prf-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
        toastr.error('Invalid amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    }

    self.resetForm = function(event){
      Swal.fire({
        title: "Are you sure to reset form?",
        text: "You will lose unsaved changes..",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, reset!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true,
        }).then(function(result) {
        if (result.value) {
          toastr.success('Form Reset!', 'Success!', { "progressBar": true });
          $("#prf-form")[0].reset();
        } else if (result.dismiss === "cancel") {
        }
      });
    }
  };

  ko.applyBindings(new ItemTotal());
</script>
@endsection
