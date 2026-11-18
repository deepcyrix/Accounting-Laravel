@extends('_layouts.portal')

@section('title', 'Alter Sales Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">

<style>
  #fr-logo{
    display: none;
  }
</style>
@include('_partials.solarform-style')
<style type="text/css">
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
  input[type=number] {
    -moz-appearance: textfield;
  }
  .alert-container .alert{
    width: 100%;
  }
  .ck-editor__main .ck-editor__editable{
    height: 200px;
  }
  .calculation-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
  }
  .calculation-value {
    font-weight: 600;
  }
  .total-due {
    border-bottom: double 3px;
  }
  .invalid-feedback.d-block {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #dc3545;
  }
  .is-invalid {
    border-color: #dc3545;
  }
  .text-red {
    color: #dc3545;
  }
  .breakdown-validation {
    font-size: 0.75rem;
    margin-top: 2px;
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
      <div class="row">
        <div class="col-9">
          <div class="row invoice-add">
            <div class="card invoice-preview-card">
              <form  class="needs-validation source-item py-sm-1" novalidate id="invoice-form" action="{{ route('portal.backoffice.sales-invoices.update', ['sales_invoice' => encrypt($invoice->code), 'category' => 'sales']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="card-body">
                  @include('_partials.displays.org-info', ['organization' => $organization])
                  <div class="row">
                    <div class="col-md-6">
                      <div class="col-auto mb-sm-0">
                        <h4>Invoice To: </h4>
                      </div>
                      <div class="col-md-8">
                        @livewire('masterlist.customers.component.select-input', [
                          'is_detail_show' => true,
                          'defaultValue' => $invoice->customer_id
                        ])
                      </div>
                    </div>
                      <div class="col-md-6">
                        <dl class="row mb-2 ms-5">
                          <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                          <span class="h4 text-capitalize mb-0 text-nowrap">Invoice No:</span>
                          </dt>
                          <dd class="col-sm-6 d-flex justify-content-md-end">
                            <div class="w-px-150">
                              <strong>{{ $invoice->code }}</strong>
                            </div>
                          </dd>
                          <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                            <span class="fw-normal">Reference Code:</span>
                          </dt>
                          <dd class="col-sm-6 d-flex justify-content-md-end">
                            <div class="w-100">
                              <input type="text"
                                id="code_optional_field"
                                name="code_optional"
                                value="{{ old('code_optional', $invoice->code_optional) }}"
                                class="form-control"
                                maxlength="30"
                                pattern="^[A-Za-z0-9 _\\-()]{0,30}$"
                                placeholder="Enter reference code" />
                              <small class="text-muted">Up to 30 alphanumeric characters, spaces, underscores, dashes, and parentheses.</small>
                            </div>
                          </dd>
                          <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                            <span class="fw-normal">Invoice Date:</span>
                          </dt>
                          <dd class="col-sm-6 d-flex justify-content-md-end">
                          <div class="w-100">
                            <input type="date" name="inv_date" class="form-control" value="{{ date('Y-m-d', strtotime($invoice->inv_date)) }}" />
                            @include('_partials.validation', [
                              'invalid' => 'enter invoice date'
                            ])
                          </div>
                          </dd>
                          <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                            <span class="fw-normal">Due Date:</span>
                          </dt>
                          <dd class="col-sm-6 d-flex justify-content-md-end">
                          <div class="w-100">
                            <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime($invoice->due_date)) }}" class="form-control" />
                            @include('_partials.validation', [
                              'invalid' => 'enter due date'
                            ])
                          </div>
                          </dd>
                          <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                            <span class="fw-normal">Project:</span>
                          </dt>
                          <dd class="col-sm-6 d-flex justify-content-md-end">
                            @livewire('masterlist.projects.component.select-input', [
                              'notDisabled' => true,
                              'req' => false,
                              'defaultValue' => $invoice->project_id
                            ])
                          </dd>
                          <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                            <span class="fw-normal">Branch Code:</span>
                          </dt>
                          <dd class="col-sm-6 d-flex justify-content-md-end">
                            @include('_partials.displays.org-branch')
                          </dd>
                        </dl>
                      </div>
                    </div>
                  <hr class="my-2"/>

                    <div>
                      @livewire('inflows.inflow-components.inflow-item-input', [
                        'customer_id' => old('customer_id'),
                        'invoice_id' => $invoice->id
                      ])
                    </div>

                    <hr class="my-2 mx-n4" />

                    <div class="row py-sm-3">
                      <div class="col-md-6 mb-md-0 mb-1">
                        <div class="mb-3">
                          <label class="form-label fw-semibold">Public Notes:</label>
                          <textarea class="editor form-control border-0" name="public_notes" id="public-notes-editor" placeholder="Invoice public notes..">{{$invoice->public_notes}}</textarea>
                        </div>
                      </div>
                      <div class="col-md-6 d-flex justify-content-end">
                        @livewire('inflows.inflow-components.inflow-vat-breakdown', [
                          'invoice_id' => $invoice->id,
                          'selected_atc' => old('tax_code_id') ?? $invoice->taxCode?->id,
                          'discount_type' => old('discount_type'),
                          'discount_value' => old('discount_value')
                        ])
                      </div>
                    </div>
                </div>
              </form>
            </div>
            @include('_partials.forms.fields.private-notes')
          </div>
        </div>

        <div class="col-3">
          <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
            @include('_partials.error-alert')
            @include('_partials.warning-alert')
            @include('_partials.danger-alert')
            @include('_partials.info-alert')
          </div>

          @include('_partials.form-group-buttons', [
            'removeDraft' => false,
            'submitId' => 'submit-btn',
            'submitText' => 'Save',
            'submitIcon' => 'device-floppy',
            'removeSubmit' => true
          ])
          @php($relatedOrder = $invoice->salesOrder)
          @include('backoffice._partials.related-module-entries', [
            'entries' => $relatedOrder ? [[
              'module' => 'Sales Order',
              'code' => $relatedOrder->code,
              'url' => route('portal.backoffice.sales-orders.alter', encrypt($relatedOrder->code)),
            ]] : [],
          ])
        </div>
      </div>
    </div>

    {{-- ========================= AUDIT TRAIL TAB ========================= --}}
    <div class="tab-pane fade" id="tab-audit-trail" role="tabpanel">
      @php($auditChecklistStatus = $auditChecklists['status'] ?? 'this status')
      @php($auditChecklists = array_merge($auditChecklists, \App\Support\BackofficeChecklist\InvoiceChecklist::build($invoice, $auditChecklistStatus)))
      @include('backoffice._partials.document-audit-trail', [
          'entity' => $invoice,
          'routePrefix' => 'portal.backoffice.sales-invoices',
          'allowedStatuses' => $allowedStatuses,
          'auditChecklists' => $auditChecklists,
          'checklistStatus' => $auditChecklistStatus,
          'descriptionOptions' => \App\Support\BackofficeChecklist\InvoiceChecklist::descriptions(),
          'auditStatusWarning' => [
              'currentStatus' => $invoice->currentStatus()?->name,
              'fromStatuses' => ['Partially collected', 'Fully collected', 'Tax certificate on-hand'],
              'toStatuses' => ['Draft', 'For Review', 'For Approval', 'Approved', 'Sent to client'],
              'hasLinked' => $invoice->histories()->exists(),
              'message' => 'Related collection entries should be deleted first before moving that status back.',
          ],
      ])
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

  <div class="modal modal-blur fade" id="modal_customer_address_book" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Select Customer Address</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @livewire('core.address.customer-address-modal')
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>
   <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
  <script src="{{ asset('doi/js/vendors/jquery.repeater.min.js') }}"></script>
  @can('list product-items')
  @endcan
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'sales-invoices',
  'entry' => $invoice->id,
  'modelClass' => get_class($invoice)
])
<script>
  ClassicEditor
  .create( document.querySelector( '#public-notes-editor' ),{
    toolbar: {
      removeItems: [ 'imageUpload','uploadImage','mediaEmbed','insertTable','heading' ]
    }
    } )
  .catch( error => {
      console.error( error );
  } );
</script>

@include('_partials.jshelpers.currency-format-js')
<script type="text/javascript">
  $(document).ready(function() {

    $('#draft-btn').click(function(e) {
      e.preventDefault();
      setFormStatus('draft');
      validateAndSubmitForm('draft');
    });

    $('#submit-btn').click(function(e) {
      e.preventDefault();
      setFormStatus('sent');
      validateAndSubmitForm('sent');
    });

    function setFormStatus(status) {
      if (!$('#form-status').length) {
        $('<input>').attr({ type: 'hidden', id: 'form-status', name: 'status', value: status }).appendTo('#invoice-form');
      } else {
        $('#form-status').val(status);
      }

      if (!$('#inv-status-field').length) {
        $('<input>').attr({ type: 'hidden', id: 'inv-status-field', name: 'invStatus', value: status }).appendTo('#invoice-form');
      } else {
        $('#inv-status-field').val(status);
      }
    }

    function validateAndSubmitForm(status) {
      let totalElement = $('input[name="total_due"]');
      if (totalElement.length && parseFloat(totalElement.val()) <= 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Invalid Amount',
          text: 'Total amount should be greater than zero.',
          showConfirmButton: true
        });
        return;
      }

      Livewire.dispatch('validate-form', { status: status });
    }
  });

  Livewire.on('form-validated', (data) => {
      const payload = data[0] ?? data;

      if (payload.isValid) {
        if (payload.errors && Object.keys(payload.errors).length > 0) {
          let errorMessages = [];
          Object.values(payload.errors).forEach(itemErrors => {
            Object.values(itemErrors).forEach(msg => { errorMessages.push(msg); });
          });
          Swal.fire({
            icon: 'warning',
            title: 'Validation Error',
            html: errorMessages.join('<br>'),
            showConfirmButton: true
          });
        } else {
          setTimeout(function() {
            $('#invoice-form').submit();
          }, 300);
        }
      } else {
        let errorMessage = 'Please fill in all required fields correctly';
        if (payload.errors && Object.keys(payload.errors).length > 0) {
          let errorMessages = [];
          Object.values(payload.errors).forEach(itemErrors => {
            Object.values(itemErrors).forEach(msg => { errorMessages.push(msg); });
          });
          errorMessage = errorMessages.join('<br>');
        }
        Swal.fire({
          icon: 'warning',
          title: 'Validation Error',
          html: errorMessage,
          showConfirmButton: true
        });
      }
  });

  function flashAlert(message, type = 'error') {
    Swal.fire({
      icon: type,
      title: message,
      showConfirmButton: false,
      timer: 3000
    });
  }
  window.flashAlert = flashAlert;
</script>

<script>
  $(document).ready(function() {
    $('.atcselect').select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select ATC",
      allowClear: true
    });

    Livewire.hook('morph.updated', ({ component }) => {
      if (component.name === 'inflows.inflow-components.inflow-vat-breakdown') {
        $('.atcselect').select2({
          dropdownAutoWidth: true,
          width: '100%',
          placeholder: "Select ATC",
          allowClear: true
        });
      }
    });
  });
</script>

@endsection
