{{-- maxima/resources/views/portal/outflows/cash-vouchers/create.blade.php --}}
@extends('_layouts.portal')

@section('title', 'New Cash Voucher')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<!-- @include('_partials.solarform-style') -->
@include('_partials.voucher-style')
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row mb-3">
      <div class="col-lg-9 col-sm-12 mb-2">
        <div class="row">
          <div class="card">
            <form class="project-repeater needs-validation" novalidate id="cv-form" action="{{ route('portal.cash-vouchers.store', ['voucherType' => 'cash-vouchers']) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
              @csrf
              <div class="card-body">
                @include('_partials.displays.org-info', ['organization' => $organization])
                <div class="row d-flex justify-content-between">
                  <div class="col-lg-4 col-sm-12 order-2 order-md-1">
                    <div class="form-group row">
                      {{-- <label class="form-label col-3">R.C No.</label> --}}
                      <div class="col">
                        {{-- <input type="text" class="form-control form-control-sm"> --}}
                      </div>
                    </div>
                    <div class="form-group row">
                      {{-- <label class="form-label col col-3">Date: </label> --}}
                      <div class="col">
                        {{-- <input class="form-control form-control-sm" id="datepicker-1" value=""/> --}}
                      </div>
                    </div>
                    <div class="form-group  row">
                      {{-- <label class="form-label col-3">Place</label> --}}
                      <div class="col">
                        {{-- <input type="text" class="form-control form-control-sm"> --}}
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col-3">Paid to</label>
                      <div class="col">
                        @livewire('masterlist.vendors.component.select-input', [
                          'defaultValue' => isset($pr) ? $pr->payee_id : null
                        ])
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col-3">Address</label>
                      <div class="col">
                        <input type="text" id="address-field" name="address" value="{{ old('address') }}" class="form-control form-control-sm" required>
                        @include('_partials.validation', [
                          'invalid' => 'enter address'
                        ])
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-12 order-last">
                    <h1 class="text-center">CASH VOUCHER</h1>
                    <div class="form-group row">
                      <label class="form-label col-3">CAV No.</label>
                      <div class="col">
                        <small>{{ '<<Auto>>' }}</small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Reference Code: </label>
                      <div class="col-9">
                        <input type="text"
                          id="code_optional_field"
                          name="code_optional"
                          value="{{ old('code_optional') }}"
                          class="form-control"
                          maxlength="30"
                          pattern="^[A-Za-z0-9 _\\-()]{0,30}$"
                          placeholder="Enter reference code" />
                        @include('_partials.validation', [
                          'invalid' => 'enter reference code'
                        ])
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Voucher Date: </label>
                      <div class="col">
                        <input type="date" name="request_date" class="form-control form-control-sm" id="datepicker-2" value="{{ old('request_date', date('Y-m-d')) }}" required/>
                        @include('_partials.validation', [
                          'invalid' => 'enter date'
                        ])
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Invoice Date:</label>
                      <div class="col">
                        <input type="date" name="invoice_date" class="form-control form-control-sm" value="{{ old('invoice_date') }}"/>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-3">Branch Code:</label>
                  <div class="col">
                    @include('_partials.displays.org-branch', ['branchOwner' => $pr ?? null])
                  </div>
                </div>
                <div class="row">
                  @livewire('outflows.outflow-components.particular-item-input', [
                    'form_type' => 'create',
                    'payment_request_id' => isset($pr) ? $prid : null,
                  ])
                </div>
                <div class="row">
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    <p>
                      Received From <i class="text-muted fs-6">(Optional)</i>
                      <input type="text" name="received_from" value="{{ old('received_from') }}" class="form-control form-control-sm d-inline" style="width: 75%">
                      @include('_partials.validation', [
                        'invalid' => 'enter received from'
                      ])
                    </p>
                  </div>
                  <div class="col-lg-6 col-sm-12 order-1 order-md-2">
                    <p>
                        Received Payment By
                        <input type="text" name="receiver" value="{{ old('receiver') }}" class="form-control form-control-sm d-inline" style="width: 75%" required>
                        @include('_partials.validation', [
                          'invalid' => 'enter receiver'
                        ])
                        in full payment of amount describe above.
                    </p>
                  </div>
                </div>

                <!-- VAT Breakdown -->
                <div class="row">
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    <!-- Blank for space -->
                    <div class="mb-3">
                      <label class="form-label">Remarks <i class="text-muted fs-6">(Optional)</i></label>
                      <textarea name="remarks" class="form-control" id="" cols="30" rows="10"></textarea>
                    </div>
                  </div>

                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    @livewire('outflows.outflow-components.vat-breakdown-input', [
                      'selected_atc' => isset($pr) ? $pr->taxCode?->id : null,
                      'isPaymentRequest' => isset($pr)
                    ])
                  </div>
                </div>

                @include('_partials.signatories.create-page')
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-12">
        <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>

        @if($pr)
          @include('_particles.related-prf', [
            'side' => 'portal',
            'prs' => collect([$pr])
          ])
        @endif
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
  @include('_partials.modals.vendor-create')
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.amount-masking-repeater-js')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'cash-vouchers'
])
@include('_partials.jshelpers.currency-format-js')
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
      event.preventDefault();
        let alert = document.getElementById("alert-success")
        alert.classList.remove("d-none");
        document.getElementById("success-msg").innerHTML = response.message;
        setTimeout(function() {
          alert.classList.add('fade-out');
        }, 1100);
        document.getElementById('cv-form').reset();
    });

    $('#draft-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        var maxDisburseAmt = parseFloat({{ $maxDisbursementAmt }}) || 999999;
        if(total_amt > maxDisburseAmt) {
          var formattedDisbAmt = maxDisburseAmt.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          flashAlert('Invalid, amount must be less than or equal to the maximum disbursement amount: ' + formattedDisbAmt);
        } else {
          $('#cv_status').val('draft');
          document.getElementById('cv-form').dispatchEvent(new Event('submit'));
        }
      } else {
        flashAlert('Invalid, amount must be greater than zero.');
      }
    });

    $('#submit-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        var maxDisburseAmt = parseFloat({{ $maxDisbursementAmt }}) || 999999;
        if(total_amt > maxDisburseAmt) {
          var formattedDisbAmt = maxDisburseAmt.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          flashAlert('Invalid, amount must be less than or equal to the maximum disbursement amount: ' + formattedDisbAmt);
        } else {
          $('#cv_status').val('submitted');
          document.getElementById('cv-form').dispatchEvent(new Event('submit'));
        }
      } else {
        flashAlert('Invalid, amount must be greater than zero.');
      }
    });
  </script>
@endsection
