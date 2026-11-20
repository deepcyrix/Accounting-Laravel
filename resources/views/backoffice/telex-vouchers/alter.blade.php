@extends('_layouts.portal')

@section('title', 'Alter Telex Voucher')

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
  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
      <a class="nav-link active" data-bs-toggle="tab" href="#tab-document-data" role="tab">Document Data</a>
    </li>
    <li class="nav-item" role="presentation">
      <a class="nav-link" data-bs-toggle="tab" href="#tab-audit-trail" role="tab">Audit Trail</a>
    </li>
  </ul>

  <div class="tab-content">
    {{-- ========================= DOCUMENT DATA TAB ========================= --}}
    <div class="tab-pane fade show active" id="tab-document-data" role="tabpanel">
      <div class="row mb-3">
        <div class="col-lg-9 col-sm-12 mb-2">
          <div class="row">
            <div class="card">
              <form class="project-repeater needs-validation" novalidation id="cv-form" action="{{ route('portal.backoffice.telex-vouchers.update', ['voucherType' => 'telex-vouchers', 'telex_voucher' => encrypt($voucher->code)]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="card-body">
                  <div class="row d-flex justify-content-between">
                    @include('_partials.displays.org-info', ['organization' => $organization])
                    <div class="col-lg-6 col-sm-12 order-2 order-md-1">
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
                            'defaultValue' => $voucher->payee_id,
                            'form_type' => 'edit'
                          ])
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="form-label col-3">Address</label>
                        <div class="col">
                          <input type="text" id="address-field" name="address" class="form-control form-control-sm"
                          value="{{ $voucher->address }}" required>
                          @include('_partials.validation', [
                            'invalid' => "enter address"
                          ])
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-sm-12 order-last">
                      <h1 class="text-center">TELEX VOUCHER</h1>
                      <div class="form-group row">
                        <label class="form-label col-3">TXV No.</label>
                        <div class="col">
                          <strong><u>{{ $voucher->code }}</u></strong>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="form-label col-3">Reference Code:</label>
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
                            'invalid' => "enter reference code"
                          ])
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="form-label col col-3">Voucher Date: </label>
                        <div class="col">
                          <input type="date" name="request_date" class="form-control form-control-sm"
                          id="datepicker-2" value="{{ $voucher->request_date ?? date('Y-m-d') }}" required/>
                          @include('_partials.validation', [
                            'invalid' => "enter request date"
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
                  <div class="row">
                    <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                      <p>
                        Received From <i class="text-muted fs-6">(Optional)</i>
                        <input type="text" name="received_from" value="{{ $voucher->received_from }}" class="form-control form-control-sm d-inline" style="width: 75%">
                        @include('_partials.validation', [
                          'invalid' => 'enter received from'
                        ])
                      </p>
                    </div>
                    <div class="col-lg-6 col-sm-12 order-1 order-md-2">
                      <p>
                          Received Payment By
                          <input type="text" name="receiver" class="form-control form-control-sm d-inline"
                          style="width: 75%" value="{{ $voucher->receiver }}" required>
                          @include('_partials.validation', [
                            'invalid' => "enter received by"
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
                        <textarea name="remarks" class="form-control" id="" cols="30" rows="10">{{ $voucher->remarks }}</textarea>
                      </div>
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
        <div class="col-lg-3 col-sm-12 mb-2">
          <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
            @include('_partials.error-alert')
            @include('_partials.warning-alert')
            @include('_partials.danger-alert')
            @include('_partials.info-alert')
          </div>
          @if($pr ?? null)
            @include('_particles.related-prf', [
              'side' => 'portal',
              'pr' => $pr
            ])
          @endif

          @include('_partials.form-group-buttons', [
            'removeDraft' => false,
            'submitId' => 'submit-btn',
            'submitText' => 'Save',
            'submitIcon' => 'device-floppy',
            'removeSubmit' => true
          ])
          @include('backoffice._partials.related-module-entries', [
            'entries' => $voucher->paymentRequests->map(fn ($p) => [
              'module' => 'Payment Request',
              'code' => $p->code,
              'url' => route('portal.backoffice.payment-requests.alter', encrypt($p->code)),
            ])->all(),
          ])
        </div>
      </div>
    </div>

    {{-- ========================= AUDIT TRAIL TAB ========================= --}}
    <div class="tab-pane fade" id="tab-audit-trail" role="tabpanel">
      @php($auditChecklistStatus = $auditChecklists['status'] ?? 'this status')
      @php($auditChecklists = array_merge($auditChecklists, \App\Support\BackofficeChecklist\VoucherChecklist::build($voucher, $auditChecklistStatus)))
      @include('backoffice._partials.document-audit-trail', ['entity' => $voucher, 'routePrefix' => 'portal.backoffice.telex-vouchers', 'allowedStatuses' => $allowedStatuses, 'auditChecklists' => $auditChecklists, 'checklistStatus' => $auditChecklistStatus, 'descriptionOptions' => \App\Support\BackofficeChecklist\VoucherChecklist::descriptions()])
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
  'module' => 'telex-vouchers',
  'entry' => $voucher->id,
  'modelClass' => get_class($voucher)
])
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
      event.preventDefault();
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = response.message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);      document.getElementById('cv-form').reset()
    });

    $('#submit-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        var maxDisburseAmt = parseFloat({{ $maxDisbursementAmt ?? 999999999.99 }}) || 999999999.99;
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
  </script>
@endsection
