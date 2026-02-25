@extends('_layouts.portal')

@section('title', 'New Progress Billing Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
{{-- <link rel="stylesheet" href="{{ asset ('doi/css/styles/forms/ckeditor4.css') }}"> --}}

<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<style>
  #fr-logo{
    display: none;
  }
</style>
<style type="text/css">
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  .alert-container .alert{
    width: 100%;
  }
  .ck-editor__main .ck-editor__editable{
  height: 200px;
}
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-9">
      <div class="row invoice-add">
        <!-- Invoice Add-->
        <div class="card invoice-preview-card">
          <form  class="needs-validation source-item py-sm-1" novalidate id="invoice-form" action="{{ route('portal.progress-billing-invoices.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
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
                      'for_progress_billing' => true,
                      'defaultValue' => $invoice->customer_id,
                    ])
                  </div>
                </div>
                <div class="col-md-6">
                  <dl class="row mb-2 ms-5">
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="h4 text-capitalize mb-0 text-nowrap">Invoice No:</span>
                    </dt>
                    <dd class="col-sm-6">
                      <span class="text-muted fs-4 fw-bold"><<<span> Auto <span>>></span>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Invoice Date:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="w-100">
                        <input type="date" id="inv_date_field" name="inv_date" class="form-control" value="{{ date('Y-m-d') }}" />
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Due Date:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="w-100{{-- w-px-150 --}}">
                        {{-- <input type="date" id="due_date_field" name="due_date" value="{{ date( 'Y-m-d', strtotime( '+5 days' ) ) }}" class="form-control" /> --}}
                        <input type="date" 
                          id="due_date_field" 
                          name="due_date" 
                          value="{{ old('due_date') ?? date('Y-m-d', strtotime('+'. ($organization->paymentTerms->where('is_global', true)->first()?->number_in_days ?? 7) .' days')) }}" 
                          class="form-control" required />
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Project:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      @livewire('masterlist.projects.component.select-input', [
                        'notDisabled' => true,
                        'req' => true,
                        'is_customer_dependent' => true,
                        'defaultValue' => $invoice->project_id,
                      ])
                      {{-- <div class="row">
                        <div class="col-12" id="project-dd">
                          <select id="project-select" class="projectselect col-" data-progress='true' name="project_id" required readonly>
                            <option value="" disabled selected>--Select--</option>
                          </select>
                        </div>
                        <div class="col d-flex align-items-center">
                          <a href="#" id="project-edit" class="d-none"  data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-pencil"></i> Edit</a>
                        </div>
                        <p class="text-muted form-text">
                          Can't find the project?<br><a href="#" data-bs-toggle="modal" data-bs-target="#project-create-modal" id="project-create">Click Here</a> to create.
                          <a href="#" id="term-add" class="d-none">Add Term? <i class="ti ti-external-link"></i></a>
                        </p>
                      </div> --}}
                      {{-- <input type="hidden" name="project_id" id="project_id" value="{{ $invoice->project_id }}">
                      {{ $invoice->project->name }} --}}
                    </dd>
                  </dl>
                </div>
              </div>
              <hr class="my-2"/>
              <div class="row p-sm-3 p-0">
              </div>
              <div class="mb-3 mt-1">
                <table class="table">
                  <thead>
                    <tr>
                      <th style="background: #fff; color: #206bc4;">Item</th>
                      <th style="background: #fff; color: #206bc4;">Description</th>
                      <th style="background: #fff; color: #206bc4;">Project Contract Amount</th>
                      <th style="background: #fff; color: #206bc4;">Contract Payment Terms</th>
                      <th style="background: #fff; color: #206bc4;">Subtotal</th>
                      {{-- <th style="background: #fff; color: #206bc4;">Subtotal</th> --}}
                      <th class="text-center" style="background: #fff; color: #206bc4;" width='10%'>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="body-lines" data-bind='foreach: lines'>
                    <td>
                      <select name="item" class="serviceselect form-control mt-1" data-bind="value: item" required>
                        <option value="" selected disabled>Select Item</option>
                      </select>
                      @include('_partials.validation', [
                          'invalid' => 'Select item',
                      ])
                      {{-- <input type="hidden" data-bind="value: vat_type" name="vat_type" id="vat_type" value="VATable"> --}}
                      <table>
                        <tbody>
                          <tr>
                            <td>
                              <input type="hidden" name="itemText" class="itemText" data-bind="value: itemText">
                              <select name="vat_type" id="vat_type" class="form-control mt-2 vat_type" data-bind="value: vat_type" required>
                                <option value="" selected disabled>Select VAT Type</option>
                                <option value="VATable">VAT Sales</option>
                                <option value="VAT Zero_Rated">Zero Rated</option>
                                <option value="VAT Exempt">VAT Exempt</option>
                                <option value="NVS">NVS</option>
                              </select>
                              @include('_partials.validation', [
                                  'invalid' => 'Select VAT Type',
                              ])
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </td>
                    <td>
                      <input type="text" data-bind='value: description' class="form-control @error('description') is-invalid @enderror" value="{{ old('item') }}" placeholder="Enter item description.." required>
                      @error('description')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                      <table>
                        <tbody data-bind="foreach: breakdowns">
                            <tr>
                              <td>
                                <input placeholder="description" data-bind='value: brk_desc'
                                class="form-control form-control-sm d-inline" style="width: 100%" />
                              </td>
                              <td>
                                <input type="text" placeholder="quantity" data-bind='value: brk_qty'
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                onkeypress="validateInput(event)" />
                              </td>
                              <td class="text-center">
                                <a class="icon" href="javascript:void(0);" data-bind='click: $root.removeBreakline'><i class="ti ti-trash text-danger"></i></a>
                              </td>
                            </tr>
                        </tbody>
                    </table>
                    <a href='#' data-bind='click: $root.addBreakline'>Add Breakdown</a>
                    </td>
                    <td>
                      <div class="input-icon">
                        <span class="input-icon-addon" style="width:10px">
                          {{ getCurrencySymbol() }}
                        </span>
                        <input class="maskedInput form-control input-right-radius" data-bind='value: $root.projectAmtDisc(), valueUpdate: "input"' data-hidden-input="projectAmt" value="0.00" readonly />
                        <input type="hidden" id="projectAmt" name="amount" data-bind='value: $root.projectAmt(), valueUpdate: "input"'/>
                      </div>
                    </td>
                    <td>
                      <select id="termSelect" class="form-control termSelect" data-bind='value: percentage, valueUpdate: "afterkeydown"' readonly required>
                        <!-- dynamic elements -->
                        <option value="" disabled selected>Select %</option>
                      </select>
                    </td>
                    <td>
                      <div class="input-icon">
                        <span class="input-icon-addon" style="width:10px">
                          {{ getCurrencySymbol() }}
                        </span>
                        <input class="unitcost maskedInput form-control input-right-radius" data-bind='value: unit_cost_dis, valueUpdate: "input"' readonly/>
                        <input type="hidden" class="unitcost" id="unitCost" name="amount" data-bind='value: unit_cost, valueUpdate: "input"'/>
                        @include('_partials.validation', [
                            'invalid' => 'Enter Amount',
                        ])
                      </div>
                      <i id="vat-sales-info"><small><i class="ti ti-info-circle"></i> ExVAT.</small></i>
                    </td>
                    {{-- <td> --}}
                      <input type="hidden" data-bind='value: subtotal()'>
                      {{-- <h4 class="mt-2 text-end" data-bind='text: formatCurrency(subtotal())' > </h4>
                    </td> --}}
                    <td class="text-center">
                      <a class="me-1 icon" href="javascript:void(0);" data-bind='click: $parent.removeLine'><i class="ti ti-trash text-danger"></i></a>
                    </td>
                  </tbody>
                </table>
              </div>
              <div class="row">
                <div class="col-12">
                  <button type="button" class="btn btn-primary me-1" data-bind='click: addLine'>Add Item</button>
                  <a id="service_anchor" class="d-none" href="{{ route('portal.service-items.index') }}" target="_blank">
                    <i class="ti ti-external-link"></i> Manage Service Items
                  </a>
                </div>
              </div>
              <hr class="my-2 mx-n4" />
              <div class="row py-sm-3">
                <div class="col-md-6 mb-md-0 mb-1">
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Public Notes:</label>
                    <textarea class="editor form-control border-0" name="public_notes" id="public-notes-editor" placeholder="Invoice public notes.."></textarea>
                  </div>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                  <div class="invoice-calculations ms-5">
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="invStatus" id="invStatus" data-bind='value: invStatus'>
                      <input type="hidden" name="invLines" data-bind='value: invItems' required>
                      <input type="hidden" name="subtotal" id="subtotal" data-bind='value: grandSubtotal()' required>
                      <span class="w-px-100">Subtotal Amount</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandSubtotal())'></span>
                    </div>
                    <input type="hidden" name="invDiscount" data-bind='value: invDiscount'>
                    {{-- <div class="d-flex align-items-center mb-2">
                      <input type="hidden" name="invDiscount" data-bind='value: invDiscount'>
                      <span class="me-2">Discount</span>
                      <div class="input-group w-50">
                        <input type="text" id="discount-amt" name="discountAmt" class="form-control" aria-label="Discount input" data-bind='textInput: discountAmt, valueUpdate: "afterkeydown", event: {input: updateDiscountAmt}'>
                        <button id="btn-discount" type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="height:36px;">%</button>
                        <input type="hidden" name="discountType" id="discount-type" data-bind='value: discountType, valueUpdate: "afterkeydown"'>
                        <div class="dropdown-menu">
                          <a class="dropdown-item" onclick="changeDiscountType('%')">%</a>
                          <a class="dropdown-item" onclick="changeDiscountType('Amount')">Amount</a>
                        </div>
                      </div>
                      <span class="align-items-center fw-semibold ms-auto text-red text-end">- <span data-bind='text: formatCurrency(invDiscount())'>0.00</span></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <span class="w-px-100">Discounted Subtotal Amount</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(discGrandSubtotal())'></span>
                    </div> --}}
                    <hr class="mb-3 mt-3" />
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vatable" data-bind='value: vaTable()'>
                      <span class="w-px-100">VAT Sales</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(vaTable())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="nvs" data-bind='value: NVS()'>
                      <span class="w-px-100">Non VAT</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(NVS())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vatz" data-bind='value: zeroRated()'>
                      <span class="w-px-100">VAT Zero Rated</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(zeroRated())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vatx" data-bind='value: vatExempt()'>
                      <span class="w-px-100">VAT Exempt</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(vatExempt())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="subtotalSales" id="subtotalSales" data-bind='value: subtotalSales()'>
                      <span class="w-px-100">Subtotal Sales</span>
                      <span class="fw-semibold ms-5 text-end" id="subtotalSalesSpan" data-bind='text: formatCurrency(subtotalSales())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vat" data-bind='value: grandVatTotal()'>
                      <span class="w-px-100">VAT</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandVatTotal())'></span>
                    </div>
                    <hr class="mb-3 mt-3" />
                    <div class="d-flex justify-content-between mb-3">
                      <input type="hidden" name="total" data-bind='value: grandTotal()'>
                      <span class="w-px-100"><strong>Total Amount Due for Non withholding Tax Agent</strong></span>
                      <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandTotal())'></span>
                    </div>
                    <div class="d-flex justify-content-start mb-2">
                      <div class="d-inline">Select ATC</div>
                      <select name="tax_code_id" class="atcselect form-control"
                      data-bind="options:taxcodes,
                      optionsText: 'atc_entry',
                      optionsCaption: 'Select..',
                      optionsValue: 'id',
                      value:atcPercent,
                      event: { change: clearSelection },
                      optionsAfterRender: setOptionRate">
                      </select>
                    </div>
                    <div class="d-flex justify-content-end mb-2">
                      <div class="d-inline">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong id="inv-atc"></strong>)<i><small><i class="ti ti-info-circle"></i> Based on Subtotal Sales</small></i></div>
                      <input type="hidden" name="ewt" data-bind='value: $root.lessEwt()'>
                      <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency($root.lessEwt())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                      <input type="hidden" name="project_amt" class="project_amt" id="project_amt" data-bind='value: projectAmt' required>
                      <input type="hidden" name="project_amt" class="project_amt" id="project_amt" data-bind='value: projectAmtDisc' required>
                      <input type="hidden" name="total_lewt" data-bind='value: amtDueTotal()' required>
                      <span class="w-px-100"><strong>Total Amount Due For Withholding Tax Agent</strong></span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(amtDueTotal())'></span>
                    </div>
                    <hr class="mb-3 mt-3" />
                    <div class="d-flex justify-content-between">
                      <input type="hidden" name="totalDue" id="grandTotalAmt" data-bind='value: grandTotal()' required>
                      <span class="w-px-100"><strong>Balance</strong></span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(amtDueTotal())'></span>
                    </div>
                  </div>
                </div>
              </div>
              @include('_partials.signatories.create-page')
            </div>
          </form>
        </div>
        <div class="card mt-3">
          <div class="card-body">
            <div id="private-notes" class="row no-print">
              <div class="col-12">
                <div class="mb-2">
                  <label for="private_notes" class="form-label fw-semibold">Private Notes:</label>
                  <textarea class="form-control" form="invoice-form" name="private_notes" rows="2" id="private-notes" placeholder="Invoice private notes...">{{ $invoice->private_notes }}</textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
    <div class="col-3">
      <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>
      @include('_partials.form-group-buttons', 
        [
          'hasKnockout' => true,
          'hasDirectEmail' => true,
          'removeSubmit' => false
        ]
      )

      {{-- !! This is the email-invoice feature component !! --}}
      @include('_partials.components.email-invoice-form', 
      [
        'category' => 'progress-billing',
        'organization' => $organization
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
  {{-- @include('_partials.modals.customer-create-nullable')
  @include('_partials.modals.project-create') --}}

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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>
  {{-- <script src="{{ asset('doi/js/vendors/editor/ckeditor4-full/ckeditor.js') }}"></script> --}}
{{-- ckedito5 --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  @include('_partials.service-items')
  @include('_partials.modals.project-term-js')
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.amount-masking-js')
@include('_partials.amount-masking-repeater-js')
@include('_partials.signatories.create-page-js', [
  'module' => 'progress-billing-invoices'
])
{{-- @include('_partials.forms.fields.basic-ckeditor', ['field_id' => 'public-notes-editor']) --}}
{{-- ckeditor5 --}}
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
  $(".projectselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Project",
    tags: true
  });
  $(".atcselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select ATC"
  });
  $(document).ready(function () {
    $('.serviceselect').select2({
      dropdownAutoWidth: true,
      width: '100%',
    });
  });
  $(document).ready(function () {
    $('#vat_type').change(function(){
      var selectedValue = $(this).val();
      if (selectedValue === 'NVS') {
        $('#subtotalSalesSpan').text(formatCurrency($('#grandTotalAmt').val()));
      }
    });
  });
</script>

<script type="text/javascript">
  function validateInput(event) {
    const specialChars = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]+/;
    const input = event.key;

    if (specialChars.test(input)) {
      event.preventDefault();
    }
  }
  function decimaly(value) {
    return value.toFixed(2);
  }
  function formatCurrency(value) {
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    return formatter.format(value);
  }

  //Register Custom Validation
  ko.validation.rules['notGreater'] = {
      validator: function (val, params) {
        if(isNaN(val)){
          val = 0;
        }
        return parseFloat(val) <= parseInt(params);
      },
      message: 'The field must not be greater than quantity'
  };
  ko.validation.registerExtenders();

  ko.validation.init({
    messagesOnModified: true,
    insertMessages: false,
  })

  var ItemBreakdown = function(item){
    var self = this;

    self.id = ko.observable(item ? item.id : '');
    self.brk_desc = ko.observable(item ? item.brk_desc : '').extend({ required: {message: 'Description Breakdown is required '} });
    self.brk_qty = ko.observable(item ? item.brk_qty : '');
    // .extend({ required: {message:'Quantity Breakdown is required '} });
    self.errors = ko.validation.group(self);
  }

  var ItemLine = function(rootViewModel,invItem) {
    var self = this;

    self.formatNumber = function (value) {
        var parts = value.toString().split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        return parts.join('.');
    };

    self.id = ko.observable(invItem ? invItem.id : '');
    self.itemId = ko.observable();
    self.item = ko.observable();
    self.item.triggerSub = true;
    self.itemText = ko.observable();

    self.item.subscribe(function (serviceItemId) {
      if (serviceItemId && self.item.triggerSub == true) {
        $.ajax({
          url: route('service.fetch', serviceItemId),
          method: 'GET',
          dataType: 'json',
          success: function (data) {
            self.itemId(data.itemId);
            self.itemText(data.itemText);
            self.description(data.description);
            self.vat_type(data.vat_type);
            self.breakdowns.removeAll();
            if (data.breakdowns && data.breakdowns.length > 0) {
              data.breakdowns.forEach(function (breakdown) {
                var newBreakdown = new ItemBreakdown();
                newBreakdown.brk_desc(breakdown.description);
                newBreakdown.brk_qty(breakdown.qty);
                self.breakdowns.push(newBreakdown);
              });
            }
          },
          error: function (error) {
            console.error(error);
          }
        });
      }
    });
    self.description = ko.observable().extend({
      required: {message:'Item Description is required '} ,
    });
    self.quantity = ko.observable(1);
    self.percentage = ko.observable();
    self.percentage.triggerSub = true;
    self.percentage.subscribe(function(id){
      if(id && self.percentage.triggerSub == true){
        // selectValueDuplicated($('.termSelect'),id);
        var selectedValues = $('.termSelect option:selected').map(function() {
            return $(this).val();
        }).get();
        function hasDuplicates(array) {
          let filteredArray = array.filter(value => value !== ''); // Exclude empty strings
          return (new Set(filteredArray)).size !== filteredArray.length;
        }
        if (hasDuplicates(selectedValues)) {
          flashAlert('This item is already selected in another row.', 'warning');
          self.percentage(null); // Clear the selected item
          $.each(rootViewModel.lines(), function() { this.unit_cost(0)});
          $.each(rootViewModel.lines(), function() { this.unit_cost_dis(0)});
          $.each(rootViewModel.lines(), function() { this.percentage(null)});
        } else {
          $.ajax({
            type: 'GET',
            url: route('term.amount', id),
          }).then(function (response) {
            self.unit_cost(response.amount);
            var parts = response.amount.toString().split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            self.unit_cost_dis(parts.join('.'));
          });
        }
      }
    });
    self.unit_cost = ko.observable(0);
    self.unit_cost_dis = ko.observable(0);
    self.subtotal = ko.pureComputed(function() {
      return self.unit_cost();
    });
    self.breakdowns = ko.observableArray();
    if(invItem){
      var mappedBreak = $.map(invItem.item_breakdowns, function(item){ return new ItemBreakdown(item)});
      self.breakdowns = ko.observableArray(mappedBreak);
    }
    else{
      self.breakdowns = ko.observableArray([new ItemBreakdown()]);
    }
    // Subscribe to changes in the quantity value and update the breakdowns
    self.total_breakdown = ko.pureComputed(function(){
      var vat = 0;
      $.each(self.breakdowns(), function() {
        var brkQty = parseFloat(this.brk_qty());
        if (!isNaN(brkQty)) {
          vat += brkQty;
        }
      });
      return vat
    })
    .extend({validatable: true});

    self.errors = ko.validation.group(self);
    self.errors = ko.validation.group(self);
    function discountedValue(rtn){
      const dscntType = rootViewModel.discountType();
      let vamt = parseFloat(rootViewModel.discountAmt()) || 0;
      let discountedValue = 0;

      if (dscntType === 'percent') {
        vamt = Math.min(100, Math.max(0, vamt));
        rtn = parseFloat(rtn);
        discountedValue = (vamt > 0 && vamt <= 100) ? (vamt / 100) * rtn.toFixed(2) : 0;

      } else { // dscntType === 'amount'
          // if(self.vat_type() == 'VATable'){
          //   // if(vamt <= rootViewModel.grandSubtotal()){
          //   //   discountedValue = Math.min(vamt,rtn);
          //   // }
          // }
      }
      return rtn -= discountedValue;
    }

  self.vat_type = ko.observable(invItem ? invItem.vat_type : '');
  self.vatableTotal = ko.computed(function(){
    var rtn = 0;
    if(self.vat_type() == 'VATable'){
      rtn = self.unit_cost();
      rtn = discountedValue(rtn);
      rtn = rtn * (100/112);
    }
    return rtn;
  });
  //No VAT Breakdown & Discount
  self.vatableTotalNot = ko.computed(function(){
      var rtn = 0;
      if(self.vat_type() == 'VATable'){
        rtn = self.unit_cost();
      }
      return rtn;
  });
  self.vatExempt = ko.computed(function() {
    var rtn = 0;
    if(self.vat_type() == 'VAT Exempt'){
      rtn = self.unit_cost();
    }
    rtn = discountedValue(rtn);
    return rtn;
  });

  self.zeroRated = ko.computed(function() {
    var rtn = 0;
    if(self.vat_type() == 'VAT Zero_Rated'){
      rtn = self.unit_cost();
    }
    rtn = discountedValue(rtn);
    return rtn;
  });

  //No Discount
  self.zeroRatedNot = ko.computed(function() {
    var rtn = 0;
    if(self.vat_type() == 'VAT Zero_Rated'){
      rtn = self.unit_cost();
    }
    return rtn;
  });

  self.vatTotal = ko.computed(function() {
      var rtn = 0;
      if(self.vat_type() == 'VATable'){
        rtn = self.unit_cost();
      }
      rtn = discountedValue(rtn);
      if(self.vat_type() == 'VATable'){
        rtn = rtn * (12/112);
      }
      return rtn;
    });

  self.NVSTotal = ko.computed(function(){
    var rtn = 0;
      if(self.vat_type() == 'NVS'){
        rtn = self.unit_cost();
      }
    return rtn;
  });

  var nLine = {
    item : invItem ? invItem.item : '',
    itemId : invItem ? invItem.itemId : '',
    description: invItem ? invItem.description : '',
    unit_cost: invItem ? invItem.unit_cost : 1.0,
    displayCost: invItem ? self.formatNumber(invItem.unit_cost) : '1.0',
    percentage: invItem ? invItem.percentage : undefined
  };
  if(invItem) {
    if(invItem.breakdowns instanceof Array && invItem.breakdowns.length > 0) {
      var lineBrk = invItem.breakdowns.map((brk) => {return new ItemBreakdown(brk)})
    }
  } else {
    var lineBrk = undefined;
  }

  var runOnce = true;

  $('#project-select').on('change', function () {
    if(invItem != null && runOnce == true) {
      self.item.triggerSub = false;
      self.percentage.triggerSub = false;
      getServiceItems(1, 1, () => {
        self.item(nLine.itemId);
        self.itemId(nLine.itemId);
        self.description(nLine.description);
        self.breakdowns(lineBrk);
        self.item.triggerSub = true;
      })

      var proj_id = $('#project-select').val();
      termPopulate(proj_id, () => {
        self.percentage(nLine.percentage)
        self.unit_cost(nLine.unit_cost);
        var parts2 = nLine.unit_cost.toString().split('.');
        parts2[0] = parts2[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        self.unit_cost_dis(parts2.join('.'));
        self.percentage.triggerSub = true;
      })
      runOnce = false;
    }
  })
};
  var taxcodes = @json($taxcodes);

  var ItemTotal = function(items) {
    var self = this;
    self.flashAlert = function (msg, type = 'error') { flashAlert(msg, type) };
    self.flashAlertZero = function () { flashAlert('Invalid, amount should be greater than zero.') };
    self.projectAmt = ko.observable(0);
    self.projectAmtDisc = ko.pureComputed(function(){
      var parts = self.projectAmt().toString().split('.');
      parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      return parts.join('.');
    });
    var discountAmount = parseFloat('{{ old("discountAmt", 0) }}');
    self.discountAmt = ko.observable(discountAmount);
    self.discountType = ko.observable('{{ old("discountType") ?? "percent" }}');
    var taxcodes = @json($taxcodes);
    self.taxcodesx = ko.observableArray(taxcodes);
    if(items instanceof Array) {
      var itemLine = items.map((item) => {return new ItemLine(self, item) })
    } else {
      var itemLine = [new ItemLine(self)];
    }

    self.invItems = ko.observable();
    self.invStatus = ko.observable();
    self.approver = ko.observable();
    self.atcPercent = ko.observable({{$invoice->tax_code_id}});
    self.lines = ko.observableArray(itemLine);
    self.grandSubtotal = ko.pureComputed(function() {
          var total = 0;
          $.each(self.lines(), function() { total += parseFloat(this.subtotal()) });
          var dataToSave = $.map(self.lines(), function(line) {
            var brkdowns = $.map(line.breakdowns(), function(brkline) {
              return { id:brkline.id() ,brk_desc: brkline.brk_desc(), brk_qty: brkline.brk_qty() }
            });
            return {
              id: line.id(),
              itemId: line.itemId(),
              item: line.item(),
              description: line.description(),
              quantity: line.quantity(),
              percentage: line.percentage(),
              unit_cost: line.unit_cost(),
              subtotal: line.subtotal(),
              vat_type: line.vat_type(),
              breakdowns: brkdowns,
              category: 'progress-billing',
              item_id: line.item(),
            }
          });
          self.invItems(JSON.stringify(dataToSave));
          return total;
      });

    self.updateDiscountAmt = function (data, event) {
      var inputElement = event.target; // Get the current input element
      var inputValue = inputElement.value.replace(/[^\d.]/g, '');

      self.discountAmt(inputValue);
    };

    self.invDiscount = ko.pureComputed(function() {
      const dscntType = self.discountType();
      let vamt = parseFloat(self.discountAmt()) || 0;
      const grandSubtotal = self.grandSubtotal();

      if (dscntType === 'percent') {
        vamt = Math.min(100, Math.max(0, vamt));
        const discountedValue = (vamt > 0 && vamt <= 100) ? (vamt / 100) * grandSubtotal : 0;
        return discountedValue.toFixed(2);
      } else { // dscntType === 'amount'
        let discountedValue = (vamt <= grandSubtotal) ? vamt.toFixed(2) : 0 ;
        discountedValue = parseFloat(discountedValue);
        return discountedValue.toFixed(2);
      }
    }).extend({ notify: 'always' });

    self.discGrandSubtotal = ko.pureComputed(function(){
    var rtn = parseFloat(self.grandSubtotal());
    rtn -= parseFloat(self.invDiscount());
    return rtn.toFixed(2);
  });

    self.vaTable = ko.pureComputed(function() {
      var vat = 0;
      if(self.discountType() === 'amount'){
        $.each(self.lines(), function() { vat += this.vatableTotalNot()});
        vat = parseFloat(vat);
        discount = parseFloat(self.invDiscount());
        if(discount <= self.grandSubtotal()){
          discountedValue = Math.min(discount,vat);
        }
        vat -= parseFloat(discountedValue);
        vat = vat * (100/112);
      }
      else{
        $.each(self.lines(), function() { vat += this.vatableTotal()});
        vat = parseFloat(vat);
      }
      return vat.toFixed(2);
    });
  //Get VAT sales no discount & VAT breakdown
    self.vaTableNot = ko.pureComputed(function() {
      var vat = 0;
      $.each(self.lines(), function() { vat += this.vatableTotalNot()});
      vat = parseFloat(vat);
      return vat.toFixed(2);
    });
    self.zeroRated = ko.pureComputed(function() {
      var vat = 0;
      $.each(self.lines(), function() { vat += this.zeroRated()});
      //Second Prio if vat sales totals is less than discount amount
      if(self.discountType() === 'amount' && parseFloat(self.vaTableNot()) < parseFloat(self.invDiscount())){
        vamt = parseFloat(self.invDiscount()) - parseFloat(self.vaTableNot());
        discountedValue = Math.min(vamt, vat);
        vat -= parseFloat(discountedValue);
      }
      return vat.toFixed(2);
    });
    self.zeroRatedNot = ko.pureComputed(function() {
      var vat = 0;
      $.each(self.lines(), function() { vat += this.zeroRatedNot()});
      vat = parseFloat(vat);
      return vat.toFixed(2);
    });
    self.vatExempt = ko.pureComputed(function() {
      var vat = 0;
      $.each(self.lines(), function() { vat += this.vatExempt()});
      //Last Prio if vat sales & zero rated totals is less than discount amount
      if(self.discountType() === 'amount'){
        discount = parseFloat(self.invDiscount());
        var totallyTotal = parseFloat(self.vaTableNot()) + parseFloat(self.zeroRatedNot());
        if(parseFloat(self.vaTableNot()) < discount &&
          parseFloat(self.zeroRatedNot()) < discount &&
          totallyTotal < discount){
            vamt = parseFloat(self.invDiscount()) - (parseFloat(self.vaTableNot()) + parseFloat(self.zeroRatedNot()));
            discountedValue = Math.min(vamt, vat);
            vat -= parseFloat(discountedValue);
        }
      }
      return vat.toFixed(2);
    });

    self.grandVatTotal = ko.pureComputed(function() {
      var vat = 0;
      if(self.discountType() === 'amount'){
        $.each(self.lines(), function() { vat += this.vatableTotalNot()});
        vat = parseFloat(vat);
        discount = parseFloat(self.invDiscount());
        if(discount <= self.grandSubtotal()){
          discountedValue = Math.min(discount,vat);
        }
        vat -= parseFloat(discountedValue);
        vat = vat * (12/112);
      }
      else{ // 'percent'
        $.each(self.lines(), function() { vat += this.vatTotal()});
      }
      return vat.toFixed(2);
    });

    self.NVS = ko.pureComputed(function() {
      var vat = 0;
      $.each(self.lines(), function() { vat += parseFloat(this.NVSTotal())});
      return vat.toFixed(2);
    });

    //subtotal sales
    self.subtotalSales = ko.pureComputed(function() {
      var rtn = parseFloat(self.vaTable()) + parseFloat(self.zeroRated())
        + parseFloat(self.vatExempt()) + parseFloat(self.NVS());
      return rtn.toFixed(2);
    });

      self.setOptionRate = function(option, item) {
      if(item && item.decimal_rate){
        ko.applyBindingsToNode(option, {
          attr: {
              'data-rate': item.decimal_rate
          }
        });
      }
    }
    self.lessEwt = ko.pureComputed(function (){
      var rtn = self.subtotalSales();
      num = self.atcPercent();
      var atc = $('.atcselect option:selected').data('rate');
      // const numx = parseInt(atc.split(": ")[1]);
      if(atc){
        // less = rtn * ( numx /100);
        less = rtn * atc;
      }
      else{
        less = 0;
      }
      return less.toFixed(2);
    });

    self.grandTotal = ko.pureComputed(function() {
      dscnt = self.invDiscount();
      rtn = parseFloat(self.grandSubtotal()) - parseFloat(dscnt);
      return rtn.toFixed(2);
    });

    self.amtDueTotal = ko.pureComputed(function() {
      var total = 0;
      if(total > 0){
        var rtn = parseFloat(self.grandTotal()) - parseFloat(total);
        return rtn.toFixed(2);
      } else {
        return self.grandTotal() - parseFloat(self.lessEwt());
      }
    });

    self.remainingTotal = ko.pureComputed(function() {
      var total = 0;
      if(total > 0){
        var rtn = parseFloat(total);
        return rtn.toFixed(2);
      } else {
        return 0;
      }
    });

    self.amtDownTotal = ko.pureComputed(function() {
      var total = 0;
      if(total > 0){
        total =  self.projectAmt() - total;
        var rtn = parseFloat(total);
        return rtn.toFixed(2);
      } else {
        return 0;
      }
    });

    self.percentTotal = ko.pureComputed(function() {
      var total = 0;
      $.each(self.lines(), function() {
        total += parseFloat(this.quantity());
      });
      return total;
    });

    self.addBreakline = function(line) {
      line.breakdowns.push(new ItemBreakdown())
    };

    self.removeBreakline = function(breakline) {
      $.each(self.lines(), function() { this.breakdowns.remove(breakline) })
    };

    self.addLine = function() {
      if(self.percentTotal() >= 100){
        self.flashAlert('Total percent should not be greater than 100%', 'warning');
      } else {
        self.lines.push(new ItemLine(self))
        setTimeout(function () {
          $('.serviceselect').select2({
            dropdownAutoWidth: true,
            width: '100%',
          });
        }, 100);
        var proj_id = $('#project-select').val();
        termPopulate(proj_id);
        getServiceItems(proj_id);
        $.each(self.lines(), function() { this.unit_cost(0)});
        $.each(self.lines(), function() { this.unit_cost_dis(0)});
        $.each(self.lines(), function() { this.percentage(null)});
      }
    };
    self.removeLine = function(line) { self.lines.remove(line) };

    //Getting all the validation errors
    self.errors = ko.pureComputed(function() {
      var dataToSave = $.map(self.lines(), function(line) {
        var brkdowns = $.map(line.breakdowns(), function(brkline) {
          var length = brkline.errors().length + line.errors().length;
          var messages = brkline.errors().concat(line.errors());
          return {
            length: length,
            messages: messages
          }
        });
        return brkdowns
      })
      return dataToSave;
    })

    self.draftForm = function() {
      var errorMessages = self.errors().map(function(error) {
        return error['messages'];
      });
      var uniqueMessages = [...new Set(errorMessages.flat())];
      if(self.grandTotal() > 0){
        if (self.errors().every(function(value) { return value['length'] === 0 })) {
          self.invStatus('draft');
          $('input[name="customer_id"]').val({{ $invoice->customer_id }});
          $('input[name="project_id"]').val({{ $invoice->project_id }});
          $("#invoice-form")[0].submit();
        } else {
          self.flashAlert(`${uniqueMessages}, Please check your submission`);
        }
      } else {
        self.flashAlertZero();
      }
    }

    self.submitForm = function() {
      var errorMessages = self.errors().map(function(error) {
        return error['messages'];
      });
      var uniqueMessages = [...new Set(errorMessages.flat())];
      if(self.grandTotal() > 0){
        if (self.errors().every(function(value) { return value['length'] === 0 })) {
          self.invStatus('sent');
          $("#invoice-form")[0].submit();
        }
        else {
          self.flashAlert(`${uniqueMessages}, Please check your submission`);
        }
      } else {
        self.flashAlertZero();
      }
    }

    self.emailSentForm = function() {
      var errorMessages = self.errors().map(function(error) {
        return error['messages'];
      });
      var uniqueMessages = [...new Set(errorMessages.flat())];
      if(self.grandTotal() > 0){
        if (self.errors().every(function(value) { return value['length'] === 0 })) {
          self.invStatus('direct');
          document.getElementById('invoice-form').dispatchEvent(new Event('submit'));
        } else {
          self.flashAlert(`${uniqueMessages}, Please check your submission.`, 'warning');
        }
      } else {
        self.flashAlertZero();
      }
    }

    self.resetForm = function(){
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = response.message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
      document.getElementById('invoice-form').reset()
    }

    self.clearSelection = function() {
      // Check if the selected option is the default caption
      if (self.atcPercent() === 0) {
        // Clear the selection
        self.atcPercent(null);

      }
    };
  };

@if(old('invLines'))
var items = @json(old('invLines'))

ko.applyBindings(new ItemTotal(JSON.parse(items)))
@else
ko.applyBindings(new ItemTotal());
@endif
$(function () {
  $('.serviceselect').each(function() {
    if (!$(this).val()) { // Check if it doesn't have a selected value
      $(this).empty();
      $(this).select2({
        placeholder: 'Select Item',
        width: '100%'
      })
    }
  });
})
</script>
{{-- <script>
  function changeDiscountType(type) {
      document.querySelector('#btn-discount').innerText = type;
      dsctype = type == '%'? 'percent':'amount';
      $('#discount-type').val(dsctype).trigger('change');
  }
  changeDiscountType('{{ old("discountType") == 'amount' ? 'Amount' : '%' }}');

</script> --}}
@endsection
