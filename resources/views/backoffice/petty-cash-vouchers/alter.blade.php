@extends('_layouts.portal')

@section('title', 'Alter Petty Cash Voucher')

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
              <form class="project-repeater needs-validation" novalidation id="cv-form" action="{{ route('portal.backoffice.petty-cash-vouchers.update',['voucherType' => 'petty-cash-vouchers', 'petty_cash_voucher' => encrypt($voucher->code)]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="card-body">
                  <div class="row d-flex justify-content-between">
                    <div class="col-lg-6 col-sm-12 order-2 order-md-1 mt-4">
                      <div class="form-group my-auto">
                        <div class="mb-2 row">
                          <label class="form-label col-2">TO</label>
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
                    <div class="col-lg-4 col-sm-12 order-last">
                      <h1 class="text-center">PETTY CASH VOUCHER</h1>
                      <div class="form-group row">
                        <label class="form-label col-3">PCV No.</label>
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
                  <div class="row">
                    <div class="col-lg-4 col-sm-12">
                      <div class="mb-3">
                        <label class="form-label">Approved For Payment By:</label>
                        {{-- FIX: $approvers is not forwarded by backoffice edit(); guard with @isset --}}
                        <select id="approver-select" class="selectDrop form-select" name="approved_payment_by" required>
                          <option value="" disabled>--Select Approver--</option>
                          @isset($approvers)
                            @foreach ($approvers as $approver)
                            <option value="{{ obfuscate($approver->id) }}"
                              {{ $approver->id == $voucher->approved_payment_by ? 'selected':''}}
                            >
                              {{ $approver->name }}
                            </option>
                            @endforeach
                          @endisset
                          <option value="custom">Enter a name..</option>
                        </select>
                          @include('_partials.validation', [
                            'invalid' => 'Select approver',
                          ])
                        <input type="hidden" id="approved_payment_by_text" name="payment_approver" class="form-control mt-2" required>
                      </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                      <div class="mb-3">
                        <label class="form-label">Released Payment By: </label>
                        <select id="custodian-select" class="selectDrop form-select" name="released_payment_by" required>
                          <option value="" disabled>--Select Custodian--</option>
                          @isset($custodians)
                            @foreach ($custodians as $custodian)
                            <option value="{{ obfuscate($custodian->id) }}"
                              {{ $custodian->id == $voucher->released_payment_by ? 'selected':''}}
                            >
                              {{ $custodian->name }}
                            </option>
                            @endforeach
                          @endisset
                          <option value="custom" selected>Enter a name..</option>
                        </select>
                        @include('_partials.validation', [
                          'invalid' => 'Select released payment by'
                        ])
                        <input type="hidden" id="released_payment_by_text" name="payment_releaser" class="form-control mt-2" required>
                      </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                      <div class="mb-3">
                        <label class="form-label">Received Payment By: </label>
                        <select id="receiver-select" class="selectDrop form-select" name="received_payment_by" required>
                          <option value="" disabled>--Select Receiver--</option>
                          @isset($receivers)
                            @foreach ($receivers as $receiver)
                            <option value="{{ obfuscate($receiver->id) }}"
                              {{ $receiver->id == $voucher->received_payment_by ? 'selected':''}}
                            >
                              {{ $receiver->first_name }} {{ $receiver->last_name }}
                            </option>
                            @endforeach
                          @endisset
                          <option value="custom">Enter a name..</option>
                        </select>
                        @include('_partials.validation', [
                            'invalid' => 'Select received payment by'
                          ])
                        <input type="hidden" id="received_payment_by_text" class="form-control mt-2" name="payment_receiver" required>
                      </div>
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

                  @if($voucher->pettyCashItems()->count() > 0)
                  <!-- Uploaded File -->
                  <div class="row mt-3">
                    <div class="col-3"></div>
                    <div class="col-6 text-center">
                      <h1 style="font-weight: 800">ATTACHMENTS</h1>
                    </div>
                    <div class="col-3"></div>
                  </div>
                  <div class="row mt-3 mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      @foreach ($voucher->pettyCashItems as $item)
                        @php
                          $attachments = $item->attachments;
                        @endphp
                        @if(count($attachments) > 0)
                          @include('_partials.attachment-display', ['model' => $item, 'type' => 'uploaded-file'])
                        @else
                          <h3 class="mt-3">{{ $item->code }}</h3>
                          @livewire('outflows.petty-cash-voucher.item-upload-file', ['pettyCashItem' => $item])
                        @endif
                      @endforeach
                    </div>
                    <div class="col-1"></div>
                  </div>

                  <!-- Document Link -->
                  @php
                    $hasDocLink = $voucher->pettyCashItems->some(function ($item) {
                      return $item->attachments->contains(fn($a) => !empty($a->document_link));
                    });
                  @endphp

                  @if ($hasDocLink)
                  <div class="row mt-3">
                    <div class="col-3"></div>
                    <div class="col-6 text-center">
                      <h1 style="font-weight: 800">PRF ALTERNATIVE DOC REFERENCE LINK</h1>
                    </div>
                    <div class="col-3"></div>
                  </div>
                  <div class="row mt-3 mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      @foreach ($voucher->pettyCashItems as $item)
                        @php
                          $attachments = $item->attachments;
                        @endphp
                        @if (count($attachments) > 0)
                          @include('_partials.attachment-display', ['model' => $item, 'type' => 'document-link'])
                        @endif
                      @endforeach
                    </div>
                    <div class="col-1"></div>
                  </div>
                  @endif
                  @endif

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
      @include('backoffice._partials.document-audit-trail', ['entity' => $voucher, 'routePrefix' => 'portal.backoffice.petty-cash-vouchers', 'allowedStatuses' => $allowedStatuses, 'auditChecklists' => $auditChecklists, 'checklistStatus' => $auditChecklistStatus, 'descriptionOptions' => \App\Support\BackofficeChecklist\VoucherChecklist::descriptions()])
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
        <div class="modal-header">
          <h5 class="modal-title">Select Vendor Address</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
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
  'module' => 'petty-cash-vouchers',
  'entry' => $voucher->id,
  'modelClass' => get_class($voucher)
])

<script type="text/javascript" defer>
  $('.selectDrop').select2({
    dropdownAutoWidth: true,
    width: '100%',
  });
</script>
<script type="text/javascript" defer>
  $(document).ready(function() {
    function handleSelectChange(selectId, inputId) {
        var selectedValue = $(selectId).val();
        var $inputElement = $(inputId);

        if (selectedValue === 'custom') {
            $inputElement.val('');
            $inputElement.attr('type', 'text');
        } else if (selectedValue !== '') {
            $inputElement.val($(selectId + ' option:selected').text().trim());
            $inputElement.attr('type', 'hidden');
        } else {
            $inputElement.attr('type', 'hidden');
        }
    }

    function initializeField(selectId, inputId, idField, textField) {
        if (idField === '') {
          $(selectId).val('custom').trigger('change');
          $(inputId).attr('type', 'text');
        } else {
          $(selectId).val(obfuscate(idField)).trigger('change');
          $(inputId).attr('type', 'hidden');
        }
        $(inputId).val(textField);
    }

    initializeField('#approver-select', '#approved_payment_by_text', '{{ $voucher->approved_payment_by }}', '{{ $voucher->payment_approver }}');
    initializeField('#custodian-select', '#released_payment_by_text', '{{ $voucher->released_payment_by }}', '{{ $voucher->payment_releaser }}');
    initializeField('#receiver-select', '#received_payment_by_text', '{{ $voucher->received_payment_by }}', '{{ $voucher->payment_receiver }}');

    $('#custodian-select').trigger('change');
    $('#approver-select').trigger('change');
    $('#receiver-select').trigger('change');

    $('#custodian-select').change(function() {
        handleSelectChange('#custodian-select', '#released_payment_by_text');
    });

    $('#approver-select').change(function() {
        handleSelectChange('#approver-select', '#approved_payment_by_text');
    });

    $('#receiver-select').change(function() {
        handleSelectChange('#receiver-select', '#received_payment_by_text');
    });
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
