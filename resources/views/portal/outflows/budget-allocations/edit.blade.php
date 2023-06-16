@extends('_layouts.portal')

@section('title', 'Edit Budget Allocation')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
@include('_partials.solarform-style')
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="prf-form" action="{{ route('portal.budget-allocations.update', vaultin($ba->code)) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <div class="card card-lg">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="org_logo" src="{{ getPrimeFile($org->logo) }}">
              </div>
            </div>
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">BUDGET ALLOCATION FORM</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-4">
              </div>
              <div class="col-4 text-right">
                  {{-- <input type="hidden" name="prf_no" value="{{ $prf_no }}"> --}}
                  {{-- <strong class="trlabel">PRF No. <u>{{ $prf_no }}</u></strong> --}}
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 ps-2" id="ca_requestor_readonly" style="display:none;">
                          {{-- <input type="hidden" name="requestor_hidden" id="requestor_readonly"> --}}
                          <span id="requestor_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_requestor_required">
                          <input type="text" class="form-control @error('requestor') is-invalid @enderror" 
                          name="requestor" value="{{ $ba->requestor ?? old('requestor') }}" id="requestor-input" 
                          placeholder="Enter requestor name.." 
                          required>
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
                          <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" required 
                          value="{{ $ba->request_date ?? date('Y-m-d') }}">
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
                            <option value="onetime" {{ $ba->frequency == 'onetime' ? 'selected':''}}>Onetime</option>
                            <option value="daily" {{ $ba->frequency == 'daily' ? 'selected':''}}>Daily</option>
                            <option value="weekly" {{ $ba->frequency == 'weekly' ? 'selected':''}}>Weekly</option>
                            <option value="monthly" {{ $ba->frequency == 'monthly' ? 'selected':''}}>Monthly</option>
                            <option value="quarterly" {{ $ba->frequency == 'quarterly' ? 'selected':''}}>Quarterly</option>
                            <option value="yearly" {{ $ba->frequency == 'yearly' ? 'selected':''}}>Yearly</option>
                          </select>
                        </td>
                      </tr>
                      <tr id="approx-tr">
                        <td class="col-4 trlabel ps-2">Approximate Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('approx_date') is-invalid @enderror" name="approx_date" required 
                          value="{{ $ba->approx_date ??date('Y-m-d') }}">
                          @error('approx_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr id="period-tr" style="display: none;">
                        <td class="col-4 trlabel ps-2">Applicable Period:</td>
                        <td class="col-8 p-1">
                          <input type="text" id="reportrangex" class="form-control @error('range_date') is-invalid @enderror" name="range_date" required>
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
                          <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" 
                          value="{{ $ba->purpose ?? old('purpose') }}" placeholder="Enter purpose.." required>
                          @error('purpose')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                        <td class="col-8 p-2">
                          <div class="position-relative">
                            <select class="form-control payeeselect" name="payee" id="payee-select">
                              <option selected disabled>Select Payee</option>
                              @foreach($payees as $payee)
                              <option id="{{ $payee->code }}" 
                                value="{{ $payee->id }}"
                                {{ $ba->payee->id == $payee->id ? 'selected':''}}
                                >
                                  {{ $payee->entry }}
                                </option>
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
                                <input size="4" type="text" data-bind='value: budget_item' aria-label="Expense Item" name="budget_item" class="form-control @error('budget_item') is-invalid @enderror" placeholder="Expense Item">
                                @error('budget_item')
                                  <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                  </span>
                                @enderror
                                <div class="input-icon">
                                  <span class="input-icon-addon" style="width:10px">
                                    ₱
                                  </span>
                                  <input type="number" data-bind='value: budget_amt, valueUpdate: "afterkeydown"' name="budget_amt" class="form-control budget_amt @error('budget_amt') is-invalid @enderror" placeholder="Amount" value="0.00" step="0.1">
                                  @error('budget_amt')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>
                              </div>
                            </div>
                            <div class="col-md-1 col-1">
                              <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bind='click: $parent.removeLine'>
                                <i class="ti ti-trash icon"></i>
                              </button>
                            </div>
                          </div>
                        </div>
                        <div class="mb-2">
                          <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" data-bind='value: grandTotal()' >
                          <input type="hidden" name="item_group" data-bind='value: soItems'>
                          <strong>Total:</strong>
                          <strong id="total_amt_breakdown" style="border-bottom-style: double;"><h4 data-bind='text: formatCurrency(grandTotal())'></h4></strong>
                          <strong id="breakdown_cta"></strong>
                        </div>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-1">
                          <textarea class="form-control" data-bs-toggle="autosize" name="notes" placeholder="Write notes here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;">{{$ba->notes}}</textarea>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                        <td class="col-8 ps-2" id="ca_project_readonly" style="display:none;">
                          {{-- <input type="hidden" name="project_hidden" id="project_readonly"> --}}
                          <span id="project_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_project_required">
                          <div class="row">
                            <div class="col-auto">
                              <select id="dynamic-option" name="project" class="form-control projselect" required>
                                @foreach($projects as $project)
                                  <option value="{{ $project->id }}" {{ $ba->project_id == $project->id ? 'selected': '' }}>{{ $project->name }}</option>
                                @endforeach
                              </select>
                              {{-- <input type="text" class="form-control @error('project') is-invalid @enderror" name="project" value="{{ old('project') }}" size="40" placeholder="Enter project name.." required>
                              @error('project')
                              <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                              </span>
                              @enderror --}}
                            </div>
                            <div class="col" style="vertical-align: sub;">
                              <strong> /{{ $org->name }}</strong>
                            </div>
                          </div>
                        </td>
                      </tr>
                      <input type="hidden" name="status" value="draft" id="prf_status">
                      <input type="hidden" value="1" id="ca_selected">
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
                <input form="ca-form" type="text" class="form-control" value="{{ $ba->approved_by }}" name="approved_by" placeholder="Certified correct by..">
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
  momentStart = moment('{{ $ba->start_date }}').format('MM/DD/YYYY hh:mm:ss');
  momentEnd = moment('{{ $ba->end_date }}').format('MM/DD/YYYY hh:mm:ss');
  $('#reportrangex').daterangepicker({
    ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    },
    startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
    endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
  });
</script>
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
  $(document).ready(function(){
    
    $('#freq-type').on('change',function(){
      var frequency = $('#freq-type').val();
      if(frequency == 'onetime'){
        $('#approx-tr').show();
        $('#period-tr').hide();
        $("#approx-tr").prop('required',true);
        $("#period-tr").prop('required',false);
      } else {
        $('#approx-tr').hide();
        $('#period-tr').show();
        $("#approx-tr").prop('required',false);
        $("#period-tr").prop('required',true);
      }
    });
    $('#freq-type').change();
  });
</script>

<script type="text/javascript">
  var ItemLine = function(allocItem) {
    var self = this;
    self.id = ko.observable(allocItem? allocItem.id : '');
    self.budget_item = ko.observable(allocItem ? allocItem.allocation_item : '');
    self.budget_amt = ko.observable(allocItem ? allocItem.approx_amt: '');
    // self.subtotal = ko.pureComputed(function() {
    //   return self.budget_amt();
    // });
  };
   
  var ItemTotal = function() {
    var self = this;
    self.soItems = ko.observable();
    var allocationItems = @json($ba->allocationItems);
    var mappedOrders = $.map(allocationItems, function(item) { return new ItemLine(item) });
    self.lines = ko.observableArray(mappedOrders);
    self.grandTotal = ko.pureComputed(function() {
        let total = 0;
        $.each(self.lines(), function() { total += parseInt(this.budget_amt()) });
        var dataToSave = $.map(self.lines(), function(line) {
          return {
            id: line.id(),
            budget_item: line.budget_item(),
            budget_amt: line.budget_amt(),
            //subtotal: line.subtotal()
          }
        });
        self.soItems(JSON.stringify(dataToSave));
        return total;
    });
  
    self.addLine = function() { self.lines.push(new ItemLine()) };
    self.removeLine = function(line) {
      if(line.id()){
        Swal.fire({
        title: "Are you sure to delete this item?",
        text: "This can never be undone..",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true,
        }).then(function(result) {
          if (result.value) {
            $.ajax({
              url: route('portal.budget-allocations.removeItem',line.id()),
              type: 'DELETE',
              success: function(result){
                self.lines.remove(line) 
              }
            });
          } else if (result.dismiss === "cancel") {
          }
        }); 
      }
      else{
        self.lines.remove(line);
      }
      
    };
  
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
            $('#prf_status').val('submitted');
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