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
@section('title', "New Other Inflow - $textPeriod")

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
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@include('_partials.solarform-style')
<style>
  #doc-title h1 {
    font-weight: 800;
  }
  #doc-id {
    font-size: 1.2em;
 }
.alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="row">
          <div class="card card-lg">
            <form id="oi-form" class="needs-validation" novalidate action="{{ route('portal.other-inflows.store', ['type' => request()->type]) }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="card-body p-3">
                @include('_partials.displays.org-info', ['organization' => $organization])
                <section id="doc-title">
                  <h1 class="text-center">OTHER INFLOW</h1>
                  <div id="doc-id" class="text-center mb-3">
                    <strong>OIFs No.
                      <span class="text-muted fs-4"><<<span> Auto <span>>></span>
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
                              @livewire('masterlist.projects.component.select-input', [
                                'notDisabled' => true,
                                'req' => true,
                                // 'note' =>
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2" style="border: none;">Customer Name:</td>
                            <td class="col-8 p-2" style="border: none;">
                              @livewire('masterlist.customers.component.select-input', [
                                'is_detail_show' => true,
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2" style="border: none;">Description:</td>
                            <td class="col-8 p-2" style="border: none;">
                              <textarea class="form-control" data-bs-toggle="autosize" name="description" placeholder="Write description here..." style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;" required>{{ old('description') }}</textarea>
                                @include('_partials.validation', [
                                  'invalid' => 'enter description',
                                ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2" style="border: none;">Branch Code:</td>
                            <td class="col-8 p-2" style="border: none;">
                              @include('_partials.displays.org-branch')
                            </td>
                          </tr>

                          @if (request()->type == 'weekly')
                            <tr id="approx-date-weekly-tr">
                              <td class="col-4 trlabel ps-2" style="border: none;">Weekday:</td>
                              <td class="col-8 p-2" style="border: none;">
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
                          @if (request()->type !== 'onetime' && request()->type !== 'custom')
                            <tr id="rangedate-tr">
                              <td class="col-4 trlabel ps-2" style="border: none;">Applicable Period:</td>
                              <td class="col-8 p-2" style="border: none;">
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
                              <td class="col-4 trlabel ps-2" style="border: none;">Expected Date:</td>
                              <td class="col-8 p-2" style="border: none;">
                                <input id="approx-date-input" type="date" class="form-control @error('expected_date') is-invalid @enderror" name="expected_date" required value="{{ old('expected_date', date('Y-m-d')) }}">
                                <i><small id="date-small" class="text-muted"></small></i>
                                @error('expected_date')
                                  <span class="invalid-feedback" role="alert">
                                    {{-- <strong>{{ $message }}</strong> --}}
                                  </span>
                                @enderror
                                @include('_partials.validation', [
                                  'invalid' => 'enter valid expected date'
                                ])
                              </td>
                            </tr>
                          @endif

                          <tr>
                            <td class="col-4 trlabel ps-2" style="border: none;">Inflow Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                            <td class="col-8 pritem-repeater m-0 pb-0 pt-1" style="border: none;">
                              @if (request()->type === 'custom')
                                @livewire('inflows.other-inflows.custom-entries')
                              @else
                                @livewire('inflows.other-inflows.inflow-breakdown')
                              @endif
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Notes:<br><i class="trnorm">(add bank details, etc.)</i></td>
                            <td class="col-8 p-2">
                              <textarea class="form-control" data-bs-toggle="autosize" name="notes" placeholder="Write notes here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;">{{ old('notes') }}</textarea>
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
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
      </div>

      @include('_partials.form-group-buttons', [
        'hasKnockout' => false,
        'submitText' => 'Save',
        'submitIcon' => 'circle-dashed-check'
      ])
      </div>
    </div>
  </div>
@endsection

@section('modals')
  @include('_partials.modals.repeater-delete', [
    'msg' => 'This could be undone. But adding atleast 1 breakdown entry is required.'
  ])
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

  <div class="modal modal-blur fade" id="modal_customer_address_book" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <!-- Header -->
        <div class="modal-header">
          <h5 class="modal-title">Select Customer Address</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Body -->
        <div class="modal-body">
          @livewire('core.address.customer-address-modal')
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  @if (request()->type !== 'custom')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script type="text/javascript" src="{{ asset('doi/js/scripts/forms/date-range-picker.js') }}"></script>
  @endif
  @include('_partials.amount-masking-repeater-js')
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'other-inflows'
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
    const start = moment().startOf('year'); // Ensure clean base date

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
        moment().add(2, 'years').subtract(1, 'days') // inclusive
      ],
      'Next 5 Years': [
        moment(),
        moment().add(5, 'years').subtract(1, 'days') // inclusive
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
    document.getElementById('oi-form').dispatchEvent(new Event('submit'));
  });
  $('#submit-btn').click(function() {
    addHiddenInput('status', 'active');
    document.getElementById('oi-form').dispatchEvent(new Event('submit'));
  });
  function addHiddenInput(name, value) {
    let input = $('#oi-form').find('input[name="' + name + '"]');

    if (input.length === 0) {
      $('#oi-form').append('<input type="hidden" name="' + name + '" value="' + value + '">');
    } else {
      input.val(value);
    }
  }
</script>
@endsection
