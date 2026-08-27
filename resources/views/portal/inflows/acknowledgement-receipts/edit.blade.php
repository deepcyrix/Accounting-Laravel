@extends('_layouts.portal')

@section('title', 'Edit Acknowledgement Receipt')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<style>
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  h1.doc-title {
    font-weight: 800;
  }
  #ack-code {
    font-size: 1.2em;
    font-weight: 500;
  }
  #ack-rep-body {
    padding: 0 4em;
  }
  #ack-footer {
    border-top: 2px dotted grey;
    color: grey;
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
          <div class="card" id="form-printable">
            <form class="needs-validation source-itemp py-sm-1" novalidate id="ar-form" action="{{ route('portal.acknowledgement-receipts.update', encrypt($receipt->code)) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="card" id="form-printable">
                <div class="card-body px-4">
                  @include('_partials.displays.org-info', ['organization' => $organization])
                    <p align="center" style="margin:0 50px; ">&nbsp;</p>
                    <section id="doc-title">
                      <h1 class="text-center">ACKNOWLEDGEMENT RECEIPT</h1>
                      <div id="doc-id" class="text-center mb-3">
                        <strong>AR No.
                          <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                        </strong>
                      </div>
                    </section>
                    <p align="center" style="margin:0 50px; ">&nbsp;</p>
                    <div class="container py-3">
                      <div class="row mb-3">
                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Reference Code</label>
                          <input type="text"
                            id="code_optional_field"
                            name="code_optional"
                            value="{{ old('code_optional', $receipt->code_optional) }}"
                            class="form-control"
                            maxlength="30"
                            pattern="^[A-Za-z0-9 _\\-()]{0,30}$"
                            placeholder="Enter reference code" />
                          @include('_partials.validation', ['invalid' => 'enter where you received from'])
                        </div>
                      </div>
                      <div class="row mb-3">
                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Branch Code</label>
                          @include('_partials.displays.org-branch', ['branchOwner' => $receipt])
                        </div>
                      </div>
                      <!-- Row: Received From + Amount -->
                      <div class="row mb-3">
                        <div class="col-md-6">
                          <label class="form-label fw-semibold required">Received From</label>
                          <input type="text" 
                                name="received_from" 
                                value="{{ old('received_from') ?? $receipt->received_from }}" 
                                placeholder="Enter sender name"
                                class="form-control" 
                                required>
                          @include('_partials.validation', ['invalid' => 'enter where you received from'])
                        </div>

                        <div class="col-md-6">
                          <label class="form-label fw-semibold required">Total Amount</label>
                          <input class="maskedInput form-control" 
                                id="budget-amount" 
                                data-hidden-input="amount" 
                                min="1" 
                                placeholder="Amount" 
                                value="{{ old('amount') ?? $receipt->amount }}"
                                required 
                                oninput="checkZero(this)" 
                                step="0.01">
                          <input type="hidden" id="amount" name="amount" value="{{ old('amount') }}" data-bind='value:amount' />
                        </div>
                      </div>

                      <!-- Row: Bank Details -->
                      <div class="row mb-3">
                        <div class="col-md-4">
                          <label class="form-label fw-semibold">Bank</label>
                          <select name="bank_id" class="form-control selectDrop">
                            <option value="" disabled selected>Select Bank...</option>
                            @foreach($banks as $bank)
                              <option value="{{ $bank->id }}" @selected($receipt->bank_id == $bank->id)>
                                {{ $bank->name }}
                              </option>
                            @endforeach
                          </select>
                          @include('_partials.validation', ['invalid' => 'select your bank'])
                        </div>

                        <div class="col-md-4">
                          <label class="form-label fw-semibold">Branch</label>
                          <input type="text" name="branch" value="{{ old('branch') ?? $receipt->branch }}" placeholder="Bank branch" class="form-control">
                          @include('_partials.validation', ['invalid' => 'enter bank branch'])
                        </div>

                        <div class="col-md-4">
                          <label class="form-label fw-semibold">Bank Account #</label>
                          <input type="text" name="reference" value="{{ old('reference') ?? $receipt->reference }}" placeholder="Reference number" class="form-control">
                          @include('_partials.validation', ['invalid' => 'enter reference#'])
                        </div>
                      </div>

                      <!-- Row: Date Received -->
                      <div class="row mb-3">
                        <div class="col-md-4">
                          <label class="form-label fw-semibold required">Date Received</label>
                          <input type="date" name="received_date" value="{{ date('Y-m-d', strtotime($receipt->received_date)) }}" class="form-control" required>
                          @include('_partials.validation', ['invalid' => 'enter the date received'])
                        </div>
                      </div>

                      <!-- Row: Payment Info -->
                      <div class="row mb-3">
                        <div class="col-md-6">
                          <label class="form-label fw-semibold required">Terms</label>
                          <input type="text" name="terms" value="{{ old('terms') ?? $receipt->terms }}" placeholder="Write terms..." class="form-control" required>
                          @include('_partials.validation', ['invalid' => 'enter term'])
                        </div>

                        <div class="col-md-6">
                          <label class="form-label fw-semibold required">Purpose</label>
                          <input type="text" name="purpose" value="{{ old('purpose') ?? $receipt->purpose }}" placeholder="Write purpose..." class="form-control" required>
                          @include('_partials.validation', ['invalid' => 'enter your purpose'])
                        </div>
                      </div>

                      <!-- Row: Receiver -->
                      <div class="row mb-3">
                        {{-- <div class="col-md-6">
                          <label class="form-label fw-semibold required">Received By</label>
                          <input type="text" name="receiver" value="{{ old('receiver') ?? $receipt->receiver }}" placeholder="Receiver name" class="form-control" required>
                          @include('_partials.validation', ['invalid' => 'enter the receiver'])
                        </div>

                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Position</label>
                          <input type="text" name="receiver_position" value="{{ old('receiver_position') ?? $receipt->receiver_position }}" placeholder="Position" class="form-control">
                          @include('_partials.validation', ['invalid' => 'enter position'])
                        </div> --}}
                      </div>

                      <!-- Row: Project & Type -->
                      <div class="row mb-4">
                        <div class="col-md-6">
                          <label for="project_id" class="form-label fw-semibold">Project</label>
                          <select id="project_id" name="project_id" class="form-control select2">
                            <option value="" disabled selected>Select a Project...</option>
                            @foreach($projects as $project)
                              <option value="{{ $project->id }}" 
                                @selected($receipt->project_id == $project->id)
                                >
                                {{ $project->name }}
                              </option>
                            @endforeach
                          </select>
                          @include('_partials.validation', ['invalid' => 'please select a project'])
                        </div>

                        <div class="col-md-6">
                          <label for="type" class="form-label fw-semibold">Type</label>
                          <select id="type" name="type" class="form-control" disabled>
                            <option value="" disabled selected>Select Type...</option>
                            <option value="guarantee_deposit" @selected($receipt->type == 'guarantee_deposit')>Guarantee Deposit</option>
                            <option value="downpayment" @selected($receipt->type == 'downpayment')>Downpayment</option>
                            <option value="customer_deposit" @selected($receipt->type == 'customer_deposit')>Customer Deposit</option>
                            <option value="border_payments" @selected($receipt->type == 'border_payments')>Boarder Payments</option>
                            <option value="rental" @selected($receipt->type == 'rental')>Rental</option>
                            <option value="milestone_payment" @selected($receipt->type == 'milestone_payment')>Milestone Payment</option>
                          </select>
                          @include('_partials.validation', ['invalid' => 'please select a type'])
                        </div>
                      </div>

                      <font face="Bookman Old Style" size="2">
                        <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                        <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                      </font>
                      <section id="ack-footer">
                        <p class="pt-2"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.</p>
                      </section>
                    </div>
                </div>
                <div class="row d-flex justify-content-center text-center px-3">
                  @include('_partials.signatories.create-page')
                </div>
              </div>
              <input type="hidden" name="status" value="Draft" id="status">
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
        @include('_partials.form-group-buttons', ['hasKnockout' => true, 'submitText' => 'Update as Pending', 'draftText' => 'Update as Draft'])

        <div class="card">
          <div class="card-body">
            <button type="button" id="preview-btn" class="btn btn-outline-primary w-100 mt-2" data-bs-toggle="modal" data-bs-target="#previewModal">
              <i class="ti ti-eye me-1"></i> Preview the Document
            </button>
          </div>
        </div>
        <!-- Livewire Preview Component -->
        @livewire('inflows.acknowledgement-receipt.document-preview', ['organization' => $organization])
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
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{ asset('doi/js/vendors/jquery.repeater.min.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.amount-masking-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'acknowledgment-receipts',
  'entry' => $receipt->id,
  'modelClass' => get_class($receipt)
])
<script type="text/javascript" defer>
  $('.selectDrop').select2({
    placeholder: 'Select a Bank...',
    dropdownAutoWidth: true,
    width: 'resolve',
  });
</script>

<script>
  $(document).ready(function() {
    // Initialize Select2 for Project
    $('#project_id').select2({
      placeholder: 'Select a Project...',
      allowClear: true,
      width: 'resolve'
    });

    // Initially disable the Type dropdown
    $('#type').prop('disabled', true);

    // Watch for changes on the Project dropdown
    $('#project_id').on('change', function() {
      const hasProject = $(this).val() !== null && $(this).val() !== '';

      if (hasProject) {
        $('#type').prop('disabled', false); // Enable type
      } else {
        $('#type').val('').prop('disabled', true); // Disable type and reset selection
      }
    });

    @if(old('project_id'))
      $('#project_id').trigger('change');
    @elseif($receipt->project_id)
      $('#project_id').trigger('change');
    @endif
  });
</script>

<script type="text/javascript">
var AckModel = function() {
    var self = this;
    var serverData = @json($receipt);

    self.flashAlert = function (msg, type = 'error') { flashAlert(msg, type) }
    self.amount = ko.observable(serverData.amount);
    self.draftForm = function() {
      $('#status').val('Draft')
      if(self.amount() > 0){
        document.getElementById('ar-form').dispatchEvent(new Event('submit'));
      } else {
        self.flashAlert('Invalid, amount should be greater than zero.')
      }
    }
    self.submitForm = function() {
      $('#status').val('Pending')
      if(self.amount() > 0){
        document.getElementById('ar-form').dispatchEvent(new Event('submit'));
      } else {
        self.flashAlert('Invalid, amount should be greater than zero.')
      }
    }

    self.resetForm = function(){
      document.getElementById('ar-form').reset();
    }
};

ko.applyBindings(new AckModel());
</script>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('preview-btn').addEventListener('click', () => {
      const data = {
        received_from: document.querySelector('[name="received_from"]').value,
        amount: document.querySelector('[name="amount"]').value,
        reference: document.querySelector('[name="reference"]').value,
        received_date: document.querySelector('[name="received_date"]').value,
        receiver: document.querySelector('[name="receiver"]').value,
        purpose: document.querySelector('[name="purpose"]').value,
        terms: document.querySelector('[name="terms"]').value,
        bank: document.querySelector('[name="bank_id"] option:checked')?.textContent || '',
        branch: document.querySelector('[name="branch"]').value,
        receiver_position: document.querySelector('[name="receiver_position"]').value,
        project: document.querySelector('[name="project_id"] option:checked')?.textContent || '',
        type: document.querySelector('[name="type"] option:checked')?.textContent || '',
      };

      Livewire.dispatch('updatePreview', [data]);
    });
  });
</script>
@endsection
