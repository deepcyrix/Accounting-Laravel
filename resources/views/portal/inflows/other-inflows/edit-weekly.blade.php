@extends('_layouts.portal')

@section('title', 'Edit Other Inflow')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@include('_partials.solarform-style')
<style>
  #doc-title h1 {
    font-weight: 800;
  }
  #doc-id {
    font-size: 1.2em;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="oi-form" class="needs-validation" action="{{ route('portal.other-inflows.update', encrypt($ot->code)) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <div class="card card-lg">
          <div class="card-body p-3">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <section id="doc-title">
              <h1 class="text-center">OTHER INFLOW</h1>
              <div id="doc-id" class="text-center mb-3">
                <strong>OIFs No.
                  <span class="text-muted fs-4"><<<span> {{ $ot->code }} <span>>></span>
                </strong>
              </div>
            </section>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table">
                  <table class="table table-vcenter">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2" style="border: none;">Project/Client Name:</td>
                        <td class="col-8 p-2" id="ca_project_required" style="border: none;">
                          @include('_partials.forms.fields.projects-dropdown')
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2" style="border: none;">Customer Name:</td>
                        <td class="col-8 p-2" style="border: none;">
                          @include('_partials.forms.fields.customers-dropdown')
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2" style="border: none;">Description:</td>
                        <td class="col-8 p-2" style="border: none;">
                          <textarea class="form-control" data-bs-toggle="autosize" name="description" placeholder="Write description here..." style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;" required>{{ $ot->description }}</textarea>
                          @include('_partials.validation', [
                            'invalid' => 'enter description',
                          ])
                        </td>
                      </tr>
                      <input type="hidden" name="frequency" value="weekly">
                      {{-- <tr id="approx-date-weekly-tr">
                        <td class="col-4 trlabel ps-2" style="border: none;">Weekday:</td>
                        <td class="col-8 p-2" style="border: none;">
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
                      </tr> --}}
                      <tr id="approx-date-tr">
                        <td class="col-4 trlabel ps-2" style="border: none;">Expected Date:</td>
                        <td class="col-8 p-2" style="border: none;">
                          <input id="approx-date-input" type="date" class="form-control @error('expected_date') is-invalid @enderror" name="expected_date" required value="{{ $ot->expected_date ?? date('Y-m-d') }}">
                          <i><small id="date-small" class="text-muted"></small></i>
                          @error('expected_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                          @include('_partials.validation', [
                            'invalid' => 'enter valid expected date'
                          ])
                        </td>
                      </tr>
                      <tr id="rangedate-tr">
                        <td class="col-4 trlabel ps-2" style="border: none;">Applicable Period:</td>
                        <td class="col-8 p-2" style="border: none;">
                          <input type="text" id="reportrangex" class="form-control @error('range_date') is-invalid @enderror" name="range_date" required value="{{ date('Y-m-d') }}">
                          @error('range_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2" style="border: none;">Inflow Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                        <td class="col-8 pritem-repeater m-0 pb-0 pt-1" style="border: none;">
                        <div>
                          <div class="row">
                            <div class="col-12 mb-1">
                              <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-bind='click: addLine'></i>Add inflow Item</button>
                            </div>
                          </div>
                          <div class="row mb-1" data-bind='foreach: lines'>
                            <div class="col-md-11 col-11">
                              <div class="input-group row">
                                <div class="col-8">
                                  <input type="text" data-bind='value: inflow_item' aria-label="Inflow Item" class="form-control @error('inflow_item') is-invalid @enderror" placeholder="Inflow Item" required>
                                  @include('_partials.validation', [
                                    'invalid' => 'enter inflow item'
                                  ])
                                </div>
                                <div class="col">
                                  <div class="input-group">
                                      <span class="input-group-text" style="height: 36px; background-color: transparent;">
                                        &#8369;
                                      </span>
                                      <input type="number" data-bind='value: expected_amt, valueUpdate: "afterkeydown"' class="form-control expected_amt @error('expected_amt') is-invalid @enderror input-rigth-radius" placeholder="Amount" value="0.00" step="0.1" required>
                                      @include('_partials.validation', [
                                        'invalid' => 'enter amount'
                                      ])
                                  </div>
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
                          <input type="hidden" name="brk_lines" data-bind='value: soItems'>
                          <div class="d-flex">
                            <strong class="me-2">Total:</strong>
                            <strong id="total_amt_breakdown" style="border-bottom-style: double;"><h4 data-bind='text: formatCurrency(grandTotal())'></h4></strong>
                          </div>
                          <strong id="breakdown_cta"></strong>
                        </div>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-2">
                          <textarea class="form-control" data-bs-toggle="autosize" name="notes" placeholder="Write notes here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;">{{ $ot->notes }}</textarea>
                          @include('_partials.validation', [ ])
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>

            @include('_partials.signatories.create-page')
          </div>
        </div>
        </form>
      </div>

      <div class="col-lg-3">
      
      @include('_partials.form-group-buttons', [
        'removeDraft' => false,
        'hasKnockout' => true,
        'submitText' => 'Save',
        'submitIcon' => 'send'
      ])
      </div>
    </div>
  </div>
@endsection

@section('modals')
  @include('_partials.modals.confirm', [
    'modalId' => 'modal-remove-repeater-item',
    'modalTitle' => 'You are about to remove this signatory',
    'subline' => 'Are you sure you want to remove this item?',
    'submitBtnId' => 'remove-signatory',
    'submitBtnLabel' => 'Remove Signatory',
    'center' => false
  ])

  @include('_partials.modals.confirm', [
    'modalId' => 'modal-confirm',
    'modalTitle' => 'Your changes are not yet saved',
    'subline' => 'Are you sure you want to exit without saving your changes?',
    'submitBtnId' => 'exit-nosave',
    'submitBtnLabel' => 'Exit without saving',
    'center' => true
  ])
  @include('_partials.modals.project-create')
  @include('_partials.modals.customer-create-nullable')
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script type="text/javascript" src="{{ asset('doi/js/scripts/forms/date-range-picker.js') }}"></script>
  @include('_partials.modals.customer-project-js')
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'other-inflows'
])

@include('_partials.jshelpers.currency-format-js')
<script>
  $("#freq-type").select2({
    placeholder: "Select Frequency",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  momentStart = moment('{{ $ot->start_date }}').format('MM/DD/YYYY hh:mm:ss');
  momentEnd = moment('{{ $ot->end_date }}').format('MM/DD/YYYY hh:mm:ss');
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
<script type="text/javascript">
  function compareMsg(){
    var totalBrkdwnAmt = $('#total_amt_breakdown_inp').val();
    var totalAmt = $('#total_amt').val();
    var totalmsg = $('#breakdown_cta');

    if(totalBrkdwnAmt == totalAmt){
      totalmsg.html('Amount requested and breakdown <strong>matched</strong>.');
    } else {
      if(totalBrkdwnAmt > totalAmt){
        var xdiff1 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-danger">Cash to reimburse: ' + formatCurrency(Math.abs(xdiff1)) + '</span>.');
      } else {
        var xdiff2 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-success">Cash to return: ' + formatCurrency(Math.abs(xdiff2)) + '</span>.');
      }
    }
  }
</script>

<script type="text/javascript">
  var ItemLine = function(allocItem) {
    var self = this;
    self.id = ko.observable(allocItem? allocItem.id : '');
    self.inflow_item = ko.observable(allocItem ? allocItem.inflow_item : '');
    self.expected_amt = ko.observable(allocItem ? allocItem.expected_amt: 1);
  };

  var ItemTotal = function() {
    var self = this;
    self.soItems = ko.observable();
    var allocationItems = @json($ot->items);
    var mappedOrders = $.map(allocationItems, function(item) { return new ItemLine(item) });
    self.lines = ko.observableArray(mappedOrders);
    self.grandTotal = ko.pureComputed(function() {
        let total = 0;
        $.each(self.lines(), function() { total += parseInt(this.expected_amt()) });
        var dataToSave = $.map(self.lines(), function(line) {
          return {
            id: line.id(),
            inflow_item: line.inflow_item(),
            expected_amt: line.expected_amt(),
          }
        });
        self.soItems(JSON.stringify(dataToSave));
        return total;
    });

    self.addLine = function() { self.lines.push(new ItemLine()) };
    self.removeLine = function(line) { self.lines.remove(line) };

    self.submitForm = function() {
      if(self.grandTotal() > 0){
        $('#prf_status').val('submitted');
        document.getElementById('oi-form').dispatchEvent(new Event('submit'));
      } else {
var errorToast = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
            <div class="d-flex">
            <div class="me-1">
                <i class="ti ti-alert-circle icon"></i>
            </div>
            <div id="error-msg" class="error-msg">
              Invalid amount should be greater than zero.
            </div>
            </div>
            <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      `;
     $('#alert-con').append(errorToast);       }
    }

    self.draftForm = function() {
      if(self.grandTotal() > 0){
        $('#prf_status').val('draft');
        document.getElementById('oi-form').dispatchEvent(new Event('submit'));
      } else {
var errorToast = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
            <div class="d-flex">
            <div class="me-1">
                <i class="ti ti-alert-circle icon"></i>
            </div>
            <div id="error-msg" class="error-msg">
              Invalid amount should be greater than zero.
            </div>
            </div>
            <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      `;
     $('#alert-con').append(errorToast);       }
    }

    self.resetForm = function(event){
let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = response.message;
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);      document.getElementById('oi-form').reset()
    }
  };

  ko.applyBindings(new ItemTotal());
</script>
@endsection
