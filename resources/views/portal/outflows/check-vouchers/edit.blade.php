@extends('_layouts.portal')

@section('title', 'Edit Check Voucher')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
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
            <form class="project-repeater needs-validation" novalidate id="cv-form" action="{{ route('portal.check-vouchers.update',['voucherType' => 'check-vouchers', 'check_voucher' => encrypt($voucher->code)]) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCh')
              <div class="card-body">
                <div class="row d-flex justify-content-between">
                  @include('_partials.displays.org-info', ['organization' => $organization])
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    <div class="form-group my-auto">
                      <div class="row mb-2">
                        <label class="form-label col-2 my-auto text-uppercase">Payee</label>
                        <div class="col">
                          @livewire('masterlist.vendors.component.select-input', [
                            'is_detail_show' => true,
                            'defaultValue' => $voucher->payee_id,
                            'form_type' => 'edit'
                          ])
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-12 order-1 order-md-2">
                    <h2 class="text-center text-uppercase">Check Voucher</h2>
                    <div class="form-group row">
                      <label class="form-label col-3">CHV No.</label>
                      <div class="col">
                        <strong><u>{{ $voucher->code }}</u></strong>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Reference Code</label>
                      <div class="col">
                        <input type="text"
                          id="code_optional_field"
                          name="code_optional"
                          value="{{ $voucher->code_optional ?? old('code_optional') }}"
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
                        <input type="date" name="request_date" class="form-control form-control-sm"
                        id="datepicker-2" value="{{ $voucher->request_date ?? date('Y-m-d') }}" required/>
                        @include('_partials.validation', [
                          'invalid' => 'enter date'
                        ])
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Invoice Date:</label>
                      <div class="col">
                        <input type="date" name="invoice_date" class="form-control form-control-sm"
                        value="{{ old('invoice_date', $voucher->invoice_date?->format('Y-m-d')) }}"/>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-3">Branch Code:</label>
                  <div class="col">
                    @include('_partials.displays.org-branch', ['branchOwner' => $voucher])
                  </div>
                </div>
                <div class="row cvitem-repeater repeater">
                  @livewire('outflows.outflow-components.particular-item-input', [
                    'form_type' => 'edit',
                    'payment_request_id' => $voucher->paymentRequests->isNotEmpty() ? $voucher->paymentRequests->first()?->id : null,
                    'voucher_id' => $voucher->id,
                    'modelClass' => get_class($voucher)
                  ])
                </div>
                {{-- <div class="form-label mb-2">Distribution of Account:</div> --}}
                <div class="row">
                  <div class="col-lg-6 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label">Received From <i class="text-muted fs-6">(Optional)</i></label>
                      <input type="text" value="{{ $voucher->received_from }}" class="form-control" name="received_from">
                      @include('_partials.validation', [
                          'invalid' => 'enter received from'
                      ])
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Remarks <i class="text-muted fs-6">(Optional)</i></label>
                      <textarea name="remarks" class="form-control" id="" cols="30" rows="10">{{ $voucher->remarks }}</textarea>
                    </div>
                  </div>
                  <div class="col-lg-6 col-sm-12">
                    {{-- <div class="form-group mb-1 row">
                      <label class="form-label col-3">PESOS</label>
                      <div class="col">
                        <textarea class="form-control" data-bs-toggle="autosize"></textarea>
                      </div>
                    </div> --}}
                    <div class="form-group row">
                      <label class="form-label col-3">Bank</label>
                      <div class="col-lg-9 col-sm-12 mb-1" >
                        @livewire('task-select', [
                          'name'        => 'bank_id',
                          'placeholder' => '--Select--',
                          'required'    => false,
                          'searchable'  => true,
                          'clearable'   => true,
                          'options'     => $banks,
                          'preselected' => $voucher->bank_id,
                        ])
                        @include('_partials.validation', [
                          'invalid' => 'select bank'
                        ])
                      </div>

                      <label class="form-label col-3">Check No.</label>
                      <div class="col-lg-9 col-sm-12 mb-1">
                        <input type="text" name="check_num" class="form-control" value="{{ $voucher->check_num }}">
                        @include('_partials.validation', [
                          'invalid' => 'enter check #'
                        ])
                      </div>
                      <label class="form-label col-3">Date</label>
                      <div class="col-lg-9 col-sm-12">
                        <input type="date" name="check_date" class="form-control mb-3" value="{{ \Carbon\Carbon::parse($voucher->check_date)->format('Y-m-d') ?? date('Y-m-d') }}">
                        @include('_partials.validation', [
                          'invalid' => 'enter date'
                        ])
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Received Payment By:</label>
                      <input type="text" class="form-control" name="receiver" value="{{ $voucher->receiver }}">
                      @include('_partials.validation', [
                        'invalid' => 'enter received by'
                      ])
                    </div>
                  </div>
                </div>

                <!-- VAT Breakdown -->
                <div class="row">
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    <!-- Blank for space -->
                  </div>
                  
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    @livewire('outflows.outflow-components.vat-breakdown-input', [
                      'selected_atc' => $voucher->taxCode?->id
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
            'pr' => $pr
          ])
        @endif
        @if ($voucher->latestStatus->name == 'draft')
          @include('_partials.form-group-buttons', [
            'removeSubmit' => false
          ])
        @endif
        @if ($voucher->latestStatus->name == 'review' && $voucher->isApprovalPolicyEnabled())
          @include('_partials.form-group-buttons', [
            'removeDraft' => false,
            'submitText' => 'Update for Review',
            'submitIcon' => 'circle-dashed-check',
            'removeSubmit' => true
          ])
        @endif
        @if ($voucher->latestStatus->name == 'submitted')
          @include('_partials.form-group-buttons', [
            'removeDraft' => false,
            'submitText' => 'Set For Approval',
            'submitIcon' => 'circle-dashed-check',
            'removeSubmit' => true
          ])
        @endif
      </div>
    </div>
  </div>
@endsection

@section('modals')
@include('_partials.modals.repeater-delete')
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

  <div class="modal modal-blur fade" id="modal_vendor_address_book" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <!-- Header -->
        <div class="modal-header">
          <h5 class="modal-title">Select Vendor Address</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Body -->
        <div class="modal-body">
          @livewire('core.address.vendor-address-modal')
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.amount-masking-repeater-js')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'check-vouchers',
  'entry' => $voucher->id,
  'modelClass' => get_class($voucher)
])
@include('_partials.jshelpers.currency-format-js')
  <script type="text/javascript">
    $(".bankselect").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
  </script>
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
      event.preventDefault();
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = response.message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
      document.getElementById('cv-form').reset()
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
