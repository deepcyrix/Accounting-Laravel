@extends('_layouts.portal')

@section('title', 'Alter Sales Order')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@include('_partials.solarform-style')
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
      <div class="row">
        <div class="col-lg-9 mb-3">
          <div class="row">
            <div class="card card-lg">
              <form id="so-form" class="needs-validation" novalidate action="{{ route('portal.backoffice.sales-orders.update', encrypt($order->code)) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="card-body p-3">
                  @include('_partials.displays.org-info', ['organization' => $organization])
                  <section id="doc-title">
                    <h1 class="text-center">SALES ORDER FORM</h1>
                    <div id="doc-id" class="text-center mb-3">
                      <strong>SO No.
                        <span class="text-muted fs-4"><span> {{ $order->code }} <span></span>
                      </strong>
                    </div>
                  </section>
                  <div class="row mb-3">
                    <div class="col"></div>
                    <div class="col-10">
                      <div class="card-table">
                        <table class="table">
                          <tbody>
                            <tr>
                              <td class="col-3 trlabel no-bb ps-2" style="border:none">Project:</td>
                              <td class="col-9 p-1 no-bb" style="border:none">
                                <div class="position-relative">
                                  @livewire('masterlist.projects.component.select-input', [
                                    'notDisabled' => true,
                                    'req' => true,
                                    'defaultValue' => $order->project_id
                                  ])
                                  <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                                    <div class="spinner-border" role="status"></div>
                                  </div>
                                </div>
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel no-bb ps-2" style="border:none">Customer:<x-req /></td>
                              <td class="col-9 p-1 no-bb" style="border:none">
                                <div class="position-relative">
                                  @livewire('masterlist.customers.component.select-input', [
                                    'is_detail_show' => true,
                                    'defaultValue' => $order->customer_id
                                  ])
                                  <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                                    <div class="spinner-border" role="status"></div>
                                  </div>
                                </div>
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2 no-bb" style="border:none">Date:<x-req /></td>
                              <td class="col-9 p-1 no-bb" style="border:none">
                                <input type="date" class="form-control @error('date') is-invalid @enderror" name="date" required value="{{ date('Y-m-d') }}">
                                @error('date')
                                  <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                  </span>
                                @enderror
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2 no-bb" style="border:none">Reference Code:</td>
                              <td class="col-9 p-1 no-bb" style="border:none">
                                <input type="text"
                                  name="code_optional"
                                  class="form-control"
                                  maxlength="30"
                                  pattern="^[A-Za-z0-9 _\-\(\)]{0,30}$"
                                  value="{{ old('code_optional', $order->code_optional) }}"
                                  placeholder="Enter reference code" />
                                <small class="text-muted">Up to 30 alphanumeric characters, spaces, underscores, dashes, and parentheses.</small>
                              </td>
                            </tr>
                            <tr>
                              <td class="col-3 trlabel ps-2 no-bb" style="border:none">Branch Code:</td>
                              <td class="col-9 p-1 no-bb" style="border:none">
                                @include('_partials.displays.org-branch')
                              </td>
                            </tr>
                            <input type="hidden" id="so-status" name="status" value="{{ $order->currentStatus()->name }}">
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col"></div>
                  </div>

                  <div class="row">
                    <div class="col"></div>
                    <div class="col-10 text-center"><h3>Particulars</h3></div>
                    <div class="col"></div>
                  </div>
                  <div class="row">
                    <div class="col">
                      @livewire('inflows.order-components.order-item-input', [
                        'type'    => 'sales',
                        'orderId' => $order->id,
                      ])
                    </div>
                  </div>
                  @include('_partials.signatories.create-page')
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="alert-container p-0 m-0" id="alert-con">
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
          @php($relatedInvoices = \App\Models\Inflows\Invoice::where('sales_order_id', $order->id)->where('category', 'sales')->orderByDesc('id')->get())
          @include('backoffice._partials.related-module-entries', [
            'entries' => $relatedInvoices->map(fn ($inv) => [
              'module' => 'Sales Invoice',
              'code' => $inv->code,
              'url' => route('portal.backoffice.sales-invoices.alter', encrypt($inv->code)),
            ])->all(),
          ])
        </div>
      </div>
    </div>

    {{-- ========================= AUDIT TRAIL TAB ========================= --}}
    <div class="tab-pane fade" id="tab-audit-trail" role="tabpanel">
      @php($auditChecklistStatus = $auditChecklists['status'] ?? 'this status')
      @php($auditChecklists = array_merge($auditChecklists, \App\Support\BackofficeChecklist\SalesOrderChecklist::build($order, $auditChecklistStatus)))
      @php($linkedInvoice = $order->invoice)
      @include('backoffice._partials.document-audit-trail', [
          'entity' => $order,
          'routePrefix' => 'portal.backoffice.sales-orders',
          'allowedStatuses' => $allowedStatuses,
          'auditChecklists' => $auditChecklists,
          'checklistStatus' => $auditChecklistStatus,
          'hideReviewTrail' => true,
          'hideSignatoryTrail' => true,
          'descriptionOptions' => \App\Support\BackofficeChecklist\SalesOrderChecklist::descriptions(),
          'auditStatusWarning' => [
              'currentStatus' => $order->currentStatus()?->name,
              'fromStatuses' => ['With invoice', 'Fulfilled'],
              'toStatuses' => ['Draft', 'Sent to client', 'Approved by client'],
              'hasLinked' => (bool) $linkedInvoice,
              'label' => 'sales invoice',
              'invoiceCode' => $linkedInvoice?->code,
              'invoiceUrl' => $linkedInvoice?->route_link,
          ],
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
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{ asset('doi/js/vendors/jquery.repeater.min.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'sales-orders',
  'entry' => $order->id,
  'modelClass' => get_class($order)
])

@include('_partials.jshelpers.currency-format-js')

@include('_partials.order-items-submit-js', ['submitStatus' => $order->currentStatus()?->name === 'Sent to client' ? 'sent' : 'draft'])
@endsection
