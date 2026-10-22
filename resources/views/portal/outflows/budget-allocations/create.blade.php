@extends('_layouts.portal')

@php
  $textPeriod = '';
  switch (request()->type) {
    case 'onetime':
      $textPeriod = 'One-time';
      break;
    case 'weekly':
      $textPeriod = 'Weekly Period';
      break;
    case 'monthly':
      $textPeriod = 'Monthly Period';
      break;
    case 'quarterly':
      $textPeriod = 'Quarterly Period';
      break;
    case 'annually':
      $textPeriod = 'Annually Period';
      break;
    case 'custom':
      $textPeriod = 'Custom Period';
      break;
    default:
      $textPeriod = 'Other';
  }
@endphp
@section('title', "New Budget Allocation - $textPeriod")

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@if (request()->type !== 'custom')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endif
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.solarform-style')
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="budget-allocation-form" class="needs-validation" novalidate action="{{ route('portal.budget-allocations.store', ['frequency' => request()->type]) }}" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="card card-lg">
          <div class="card-body p-3">
            @include('_partials.displays.org-info', ['organization' => $organization])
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
                  <table class="table table-bordered table-vcenter" style="border-color: black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Branch Code:</td>
                        <td class="col-8 p-1">
                          @include('_partials.displays.org-branch')
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                        <td class="col-8 ps-2" id="ca_project_readonly" style="display:none;">
                          <span id="project_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_project_required">
                          @livewire('masterlist.projects.component.select-input', [
                            'notDisabled' => true,
                            'req' => true,
                            'note' => 'The selected Payee will be attached to the Project once this entry is saved.'
                          ])
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                        <td class="col-8 p-1">
                          <div class="position-relative">
                            @livewire('masterlist.vendors.component.select-input')
                            @include('_partials.validation', [
                              'invalid' => 'select vendor'
                            ])
                            <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                              <div class="spinner-border" role="status"></div>
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 ps-2" id="ca_requestor_readonly" style="display:none;">
                          <span id="requestor_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_requestor_required">
                          <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{ old('requestor') }}" id="requestor-input" placeholder="Enter requestor name.." maxlength="255" required>
                          @include('_partials.validation', [
                            'invalid' => "enter requestor's name"
                          ])
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" required value="{{ old('request_date', date('Y-m-d')) }}">
                          @include('_partials.validation', [
                            'invalid' => 'enter request date'
                          ])
                        </td>
                      </tr>

                      @if (request()->type === 'custom')
                        <tr>
                          <td class="col-4 trlabel ps-2">Entries:<br><i class="trnorm">(add a dated entry for each schedule date)</i></td>
                          <td class="col-8 p-1">
                            @livewire('outflows.budget-allocation.custom-entries')
                          </td>
                        </tr>
                      @else
                        @if (request()->type == 'weekly')
                          <tr id="approx-date-weekly-tr">
                            <td class="col-4 trlabel ps-2">Weekday:</td>
                            <td class="col-8 p-2">
                              <select id="weekday-select" name="weekday" class="form-control @error('weekday') is-invalid @enderror" role="select" required>
                                <option selected disabled>Select Weekday</option>
                                <option value="1" @selected(old('weekday') == "1") >Monday</option>
                                <option value="2" @selected(old('weekday') == "2") >Tuesday</option>
                                <option value="3" @selected(old('weekday') == "3") >Wednesday</option>
                                <option value="4" @selected(old('weekday') == "4") >Thursday</option>
                                <option value="5" @selected(old('weekday') == "5") >Friday</option>
                              </select>
                              <i><small id="weekday-small" class="text-muted"></small></i>
                              @error('weekday')
                                <span class="invalid-feedback" role="alert">
                                  {{-- <strong>{{ $message }}</strong> --}}
                                </span>
                              @enderror
                            </td>
                          </tr>
                        @endif
                        @if (request()->type !== 'onetime')
                          <tr id="rangedate-tr">
                            <td class="col-4 trlabel ps-2">Applicable Period:</td>
                            <td class="col-8 p-2">
                              <input type="text" id="reportrangex" class="form-control @error('range_date') is-invalid @enderror" name="range_date" required value="{{ old('rate_range', date('Y-m-d')) }}">
                              @error('range_date')
                                <span class="invalid-feedback" role="alert">
                                  {{-- <strong>{{ $message }}</strong> --}}
                                </span>
                              @enderror
                            </td>
                          </tr>
                        @elseif (request()->type == 'onetime')
                          <tr id="approx-date-tr">
                            <td class="col-4 trlabel ps-2">Approximate Date:</td>
                            <td class="col-8 p-1">
                              <input id="approx-date-input" type="date" class="form-control @error('approx_date') is-invalid @enderror" name="approx_date" required value="{{ old('approx_date', date('Y-m-d')) }}">
                              <i><small id="date-small" class="text-muted"></small></i>
                              @include('_partials.validation', [
                                'invalid' => 'enter approximate date'
                              ])
                            </td>
                          </tr>
                        @endif
                      @endif

                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose:</td>
                        <td class="col-8 ps-2" id="ca_purpose_readonly" style="display:none;">
                          <span id="purpose_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_purpose_required">
                          <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ old('purpose') }}" placeholder="Enter purpose.." maxlength="255" required>
                          @include('_partials.validation', [
                            'invalid' => 'enter purpose'
                          ])
                        </td>
                      </tr>

                      @if (request()->type !== 'custom')
                        <tr>
                          <td class="col-4 trlabel ps-2">Expense Description and Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                          <td class="col-8 pritem-repeater m-0 pb-0 pt-1">
                            @livewire('outflows.budget-allocation.expense-breakdown')
                        </tr>
                      @endif

                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-1">
                          <textarea class="form-control" data-bs-toggle="autosize" name="notes" placeholder="Write notes here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;">{{ old('notes') }}</textarea>
                          @include('_partials.validation', [
                          ])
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
        <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>
        @include('_partials.form-group-buttons', [
          'submitText' => 'Set For Approval',
          'submitIcon' => 'circle-dashed-check',
          'removeSubmit' => false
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
  @include('_partials.modals.vendor-create')
  {{-- @include('_partials.modals.project-create') --}}
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  @if (request()->type !== 'custom')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script type="text/javascript" src="{{ asset('doi/js/scripts/forms/date-range-picker.js') }}"></script>
  @endif
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'budget-allocations'
])

@include('_partials.jshelpers.currency-format-js')

@if (request()->type !== 'custom')
<script>
  $("#freq-type").select2({
    placeholder: "Select Frequency",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  function getMaxSpanDays(period) {
      const start = moment().startOf('year');

      switch (period) {
          case 'Daily':
          case 'Weekly': {
              const end = moment(start).add(2, 'years').endOf('year');
              return end.diff(start, 'days');
          }
          case 'Monthly':
          case 'Quarterly': {
              const end = moment(start).add(5, 'years').endOf('year');
              return end.diff(start, 'days');
          }
          case 'Annually': {
              const end = moment(start).add(10, 'years').endOf('year');
              return end.diff(start, 'days');
          }
          default: {
              const end = moment(start).add(2, 'years').endOf('year');
              return end.diff(start, 'days');
          }
      }
  }
  momentStart = moment('{{ date("Y-m-d") }}').format('MM/DD/YYYY hh:mm:ss');
  momentEnd = moment('{{ date("Y-m-d") }}').format('MM/DD/YYYY hh:mm:ss');
  var selectedPeriod = "{{ ucfirst(request()->type) }}";
  $('#reportrangex').daterangepicker({
    ranges: {
          'Today': [moment(), moment()],
          'Tomorrow': [moment().add(1, 'days'), moment().add(1, 'days')],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Next Month': [
            moment().add(1, 'month').startOf('month'),
            moment().add(1, 'month').endOf('month')
          ],
          'Next 2 Years': [
            moment(),
            moment().add(2, 'years').subtract(1, 'days')
          ],
          'Next 5 Years': [
            moment(),
            moment().add(5, 'years').subtract(1, 'days')
          ]
    },
    startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
    endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss"),
    maxSpan: {
      "days": getMaxSpanDays(selectedPeriod)
    }
  });
</script>
@endif

<script>
  $('#draft-btn').click(function() {
    addHiddenInput('status', 'draft');
    document.getElementById('budget-allocation-form').dispatchEvent(new Event('submit'));
  });
  $('#submit-btn').click(function() {
    addHiddenInput('status', 'active');
    document.getElementById('budget-allocation-form').dispatchEvent(new Event('submit'));
  });
  function addHiddenInput(name, value) {
    let input = $('#budget-allocation-form').find('input[name="' + name + '"]');

    if (input.length === 0) {
      $('#budget-allocation-form').append('<input type="hidden" name="' + name + '" value="' + value + '">');
    } else {
      input.val(value);
    }
  }
</script>
@endsection
