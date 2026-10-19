@extends('_layouts.portal')

@section('title', 'New Petty Cash Voucher')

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
            <form class="project-repeater needs-validation" novalidate id="cv-form" action="{{ route('portal.petty-cash-vouchers.store', ['voucherType' => 'petty-cash-vouchers']) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
              @csrf
              <div class="card-body">
                <div class="row d-flex justify-content-between">
                  @include('_partials.displays.org-info', ['organization' => $organization])
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1 mt-4">
                    <div class="form-group row">
                      <label class="form-label col-2">TO</label>
                      <div class="col">
                        @livewire('masterlist.vendors.component.select-input', [
                          'defaultValue' => isset($pr) ? $pr->payee_id : null,
                          'is_detail_show' => true
                        ])
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-12 order-last">
                    <h1 class="text-center">PETTY CASH VOUCHER</h1>
                    <div class="form-group row">
                      <label class="form-label col-3">PCV No.</label>
                      <div class="col">
                        <small>{{ '<<Auto>>' }}</small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col-3">Reference Code:</label>
                      <div class="col">
                        <input type="text"
                          id="code_optional_field"
                          name="code_optional"
                          value="{{ old('code_optional') }}"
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
                        <input type="date" name="request_date" value="{{ old('request_date') }}" class="form-control form-control-sm" id="datepicker-2" value="" required/>
                        @include('_partials.validation', [
                          'invalid' => 'enter date'
                        ])
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Invoice Date:</label>
                      <div class="col">
                        <input type="date" name="invoice_date" value="{{ old('invoice_date') }}" class="form-control form-control-sm"/>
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
                <div class="row cvitem-repeater repeater">
                  @livewire('outflows.outflow-components.particular-item-input', [
                    'form_type' => 'create',
                    'payment_request_id' => isset($pr) ? $prid : null,
                  ])
                </div>
                <div class="row">
                  {{-- Approved For Payment By --}}
                  <div class="col-lg-4 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label">Approved For Payment By:</label>
                      @php
                        $approverOptions = $approvers->mapWithKeys(fn($a) => [obfuscate($a->id) => $a->name])->toArray();
                        $approverOptions['custom'] = 'Enter a name..';
                      @endphp
                      @livewire('task-select', [
                        'name'        => 'approved_payment_by',
                        'placeholder' => '--Select Approver--',
                        'required'    => true,
                        'searchable'  => true,
                        'clearable'   => false,
                        'options'     => $approverOptions,
                        'preselected' => old('approved_payment_by'),
                      ])
                      @include('_partials.validation', [
                        'invalid' => 'Select approver',
                      ])
                      <input type="hidden" id="approved_payment_by_text" name="payment_approver" class="form-control mt-2" required>
                      <input type="text" id="approved_payment_by_custom" name="payment_approver_custom" class="form-control mt-2 d-none" placeholder="Enter approver name..">
                    </div>
                  </div>

                  {{-- Released Payment By --}}
                  <div class="col-lg-4 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label">Released Payment By:</label>
                      @php
                        $custodianOptions = $custodians->mapWithKeys(fn($c) => [obfuscate($c->id) => $c->name])->toArray();
                        $custodianOptions['custom'] = 'Enter a name..';
                      @endphp
                      @livewire('task-select', [
                        'name'        => 'released_payment_by',
                        'placeholder' => '--Select Custodian--',
                        'required'    => true,
                        'searchable'  => true,
                        'clearable'   => false,
                        'options'     => $custodianOptions,
                        'preselected' => old('released_payment_by'),
                      ])
                      @include('_partials.validation', [
                        'invalid' => 'Select released payment by'
                      ])
                      <input type="hidden" id="released_payment_by_text" name="payment_releaser" value="{{ old('payor') }}" class="form-control mt-2" required>
                      <input type="text" id="released_payment_by_custom" name="payment_releaser_custom" class="form-control mt-2 d-none" placeholder="Enter custodian name..">
                    </div>
                  </div>

                  {{-- Received Payment By --}}
                  <div class="col-lg-4 col-sm-12">
                    <div class="mb-3">
                      <label class="form-label">Received Payment By:</label>
                      @php
                        $receiverOptions = $receivers->mapWithKeys(fn($r) => [obfuscate($r->id) => $r->first_name . ' ' . $r->last_name])->toArray();
                        $receiverOptions['custom'] = 'Enter a name..';
                      @endphp
                      @livewire('task-select', [
                        'name'        => 'received_payment_by',
                        'placeholder' => '--Select Receiver--',
                        'required'    => true,
                        'searchable'  => true,
                        'clearable'   => false,
                        'options'     => $receiverOptions,
                        'preselected' => old('received_payment_by'),
                      ])
                      @include('_partials.validation', [
                        'invalid' => 'Select received payment by'
                      ])
                      <input type="hidden" id="received_payment_by_text" class="form-control mt-2" name="payment_receiver" required>
                      <input type="text" id="received_payment_by_custom" name="payment_receiver_custom" class="form-control mt-2 d-none" placeholder="Enter receiver name..">
                    </div>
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
          // 'submitText' => 'Save for Printing',
          // 'submitIcon' => 'printer',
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
@include('_partials.signatories.create-page-js', [
  'module' => 'petty-cash-vouchers'
])
@include('_partials.jshelpers.currency-format-js')

<script>
  // Map of task-select name => { hiddenInput, customInput, labelMap }
  const tsPersonSelects = {
    'approved_payment_by': {
      hidden:  '#approved_payment_by_text',
      custom:  '#approved_payment_by_custom',
    },
    'released_payment_by': {
      hidden:  '#released_payment_by_text',
      custom:  '#released_payment_by_custom',
    },
    'received_payment_by': {
      hidden:  '#received_payment_by_text',
      custom:  '#received_payment_by_custom',
    },
  };

  document.addEventListener('livewire:init', function () {
    Livewire.on('taskSelectChanged', function (payload) {
      const data  = Array.isArray(payload) ? payload[0] : payload;
      const field = tsPersonSelects[data.name];
      if (!field) return;

      const value  = data.value;
      const $hidden = $(field.hidden);
      const $custom = $(field.custom);

      if (value === 'custom') {
        // Show free-text input, clear hidden
        $hidden.val('').attr('type', 'hidden');
        $custom.removeClass('d-none').attr('required', true).val('').focus();
        // Sync custom input to hidden on type
        $custom.off('input.ts').on('input.ts', function () {
          $hidden.val($(this).val());
        });
      } else if (value) {
        // Get label text from the selected option
        const label = $('select[name="' + data.name + '"] option[value="' + value + '"]').text().trim();
        $hidden.val(label).attr('type', 'hidden');
        $custom.addClass('d-none').removeAttr('required').val('');
      } else {
        $hidden.val('').attr('type', 'hidden');
        $custom.addClass('d-none').removeAttr('required').val('');
      }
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
</script>
@endsection