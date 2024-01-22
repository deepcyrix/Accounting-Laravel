@extends('_layouts.deep')

@section('title', 'Edit Progress Billing Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/forms/ckeditor4.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@include('_partials.solarform-style')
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
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-9">
      <div class="row invoice-add">
        <!-- Invoice Add-->
        <div class="card invoice-preview-card">
          <form  class="needs-validation source-item py-sm-1" novalidate id="invoice-form" action="{{ route('deep.progress-billing-invoices.update', encrypt($invoice->code)) }}" method="POST" enctype="multipart/form-data">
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
                    @include('_partials.forms.fields.customers-dropdown')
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
                      <div class="w-100{{-- w-px-150 --}}">
                        <input type="date" name="inv_date" class="form-control" value="{{ date('Y-m-d') }}" />
                        @include('_partials.validation', [
                          'invalid' => 'Enter invoice date',
                        ])
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Due Date:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="w-100{{-- w-px-150 --}}">
                        <input type="date" name="due_date" value="{{ date( 'Y-m-d', strtotime( '+5 days' ) ) }}" class="form-control" />
                        @include('_partials.validation', [
                          'invalid' => 'Enter due date',
                        ])
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Project:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      @include('_partials.forms.fields.projects-dropdown-billing')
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
                      <th style="background: #fff; color: #206bc4;">Percentage</th>
                      <th style="background: #fff; color: #206bc4;" class="text-end">Subtotal</th>
                      {{-- <th style="background: #fff; color: #206bc4;">Subtotal</th> --}}
                      <th class="text-center" style="background: #fff; color: #206bc4;" width='10%'>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="body-lines" data-bind='foreach: lines'>
                    <td>
                      <input type="text" data-bind='value: item' class="form-control @error('item') is-invalid @enderror" value="{{ old('item') }}" placeholder="Enter item name.." required>
                      @include('_partials.validation', [
                          'invalid' => 'Select item',
                      ])
                      {{-- <input type="hidden" data-bind="value: vat_type" name="vat_type" id="vat_type" value="VATable"> --}}
                      <table>
                        <tbody>
                          <tr>
                            <td>
                              <select name="vat_type" id="vat_type" class="form-control mt-1" data-bind="value: vat_type">
                                {{-- <option value="" selected disabled>Select VAT Type</option> --}}
                                <option value="VATable" selected>VAT Sales</option>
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
                      @include('_partials.validation', [
                        'invalid' => 'Enter description',
                      ])
                      <table>
                        <tbody data-bind="foreach: breakdowns">
                            <tr>
                              <td>
                                <input placeholder="description" data-bind='value: brk_desc'
                                class="form-control form-control-sm d-inline" style="width: 100%" required/>
                                @include('_partials.validation', [
                                  'invalid' => 'enter description',
                                ])
                              </td>
                              <td>
                                <input type="text" placeholder="quantity" data-bind='value: brk_qty'
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                onkeypress="validateInput(event)" required/>
                                @include('_partials.validation', [
                                  'invalid' => 'enter quantity',
                                ])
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
                      <div class="input-group">
                        <span class="input-group-text" style="height: 36px; background-color: transparent;">
                          &#8369;
                        </span>
                        <input type="number" data-bind='value: $root.projectAmt()' class="form-control money-format input-rigth-radius" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type='currency' placeholder="Project Amount" value="0.00" step="0.1" readonly>
                      </div>

                      {{-- <input type="number" name="currency-field" id="currency-field" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" value="" data-type="currency" placeholder="$1,000,000.00" value="0.00" step="0.1"> --}}

                      {{-- <div class="input-group">
                        <div class="input-group">
                          <span class="input-group-text" style="height: 36px; background-color: transparent;">
                            &#8369;
                          </span>
                          <input type="number" data-bind='value: $root.projectAmt()' class="form-control @error('unit_cost') is-invalid @enderror" placeholder="Unit Cost" value="0.00" step="0.1" readonly>
                          <span class="m-1">x</span>
                          @error('unit_cost')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </div>
                      </div> --}}
                    </td>
                    <td>
                      <select id="termSelect" class="form-control termSelect" data-bind='value: percentage, valueUpdate: "afterkeydown"'>
                        <!-- dynamic elements -->
                        <option value="" disabled selected>Select %</option>
                      </select>
                      @include('_partials.validation', [
                        'invalid' => 'Select term percentage',
                      ])
                      {{-- <div class="input-icon">
                        <input type="number" data-bind='value: quantity, valueUpdate: "afterkeydown" ,event: { keyup: restrictToRange }' value="1" class="form-control" placeholder="Quantity"  min="1" step="0.1">
                        <span class="input-icon-addon">
                          <!-- Download SVG icon from http://tabler-icons.io/i/percentage -->
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="17" cy="17" r="1" /><circle cx="7" cy="7" r="1" /><line x1="6" y1="18" x2="18" y2="6" /></svg>
                        </span>
                      </div> --}}
                      {{-- <div class="input-group">
                        <input type="number" data-bind='value: quantity, valueUpdate: "afterkeydown" ,event: { keyup: restrictToRange }' class="form-control @error('quantity') is-invalid @enderror" style="width:60px;" placeholder="Quantity" min="1" step="0.1">
                        <span class="m-1">%</span>
                        @error('quantity')
                          <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                          </span>
                        @enderror
                      </div> --}}
                    </td>
                    <td>
                      <div class="input-group">
                        <span class="input-group-text" style="height: 36px; background-color: transparent;">
                          &#8369;
                        </span>
                        <input type="text" data-bind='value: unit_cost, valueUpdate: "afterkeydown"' data-type='currency' class="form-control money-format unitcost input-rigth-radius" placeholder="Unit Cost" value="0.00" step="0.1" readonly>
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
                  {{-- <button type="button" class="btn btn-primary" data-bind='click: addLine'>Add Item</button> --}}
                </div>
              </div>
              <hr class="my-2 mx-n4" />
              <div class="row py-sm-3">
                <div class="col-md-6 mb-md-0 mb-1">
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Public Notes:</label>
                    <textarea class="editor form-control border-0" name="public_notes" id="public-notes-editor" placeholder="Invoice Public Notes">{{ $invoice->public_notes }}</textarea>
                  </div>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                  <div class="invoice-calculations ms-5">
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="invStatus" data-bind='value: invStatus'>
                      <input type="hidden" name="invLines" data-bind='value: invItems' required>
                      <input type="hidden" name="downpayments" data-bind='value: invDowns'>
                      <input type="hidden" name="subtotal" id="subtotal" data-bind='value: grandSubtotal()' required>
                      <span class="w-px-100">Total Amount</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandSubtotal())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vatable" data-bind='value: vaTable()'>
                      <span class="w-px-100">VAT Sales</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(vaTable())'></span>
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
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(subtotalSales())'></span>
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
                    <input type="hidden" data-bind="value: percentTotal()">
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
                      <input type="hidden" name="project_amt" id="project_amt" data-bind='value: projectAmt' required>
                      <input type="hidden" name="total_lewt" data-bind='value: amtDueTotal()' required>
                      <span class="w-px-100"><strong>Total Amount Due For Withholding Tax Agent</strong></span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(amtDueTotal())'></span>
                    </div>

                    {{-- <div data-bind="foreach: downlines">
                      <div class="d-flex justify-content-end mb-2">
                        <input placeholder="description" data-bind='value: dwn_desc' class="form-control form-control-sm d-inline" />
                        <div class="input-group" style="width:30%">
                          <input type="number" class="form-control form-control-sm d-inline" data-bind='value: dwn_percent, valueUpdate: "afterkeydown",event: { keyup: restrictToRange }' max="100" maxlength="3" placeholder="%" step="0.1" />
                          <span class="me-1">%</span>
                        </div>
                        <input type="number" placeholder="amount" id="ewt_amt" data-bind='value: dwn_amt, valueUpdate: "afterkeydown"' class="form-control form-control-sm d-inline" style="width:50%" step="0.1" readonly/>
                        <a class="icon" href="javascript:void(0);" data-bind='click: $root.removeDownline'><i class="ti ti-trash text-danger"></i></a>
                      </div>
                    </div>
                    <a href='#' data-bind='click: $root.addDownline'>Add Progress Billing Percentage</a> --}}

                    <hr class="mb-3 mt-3" />
                    <div class="d-flex justify-content-between">
                      <input type="hidden" name="totalDue" data-bind='value: grandTotal()' required>
                      <span class="w-px-100"><strong>Balance</strong></span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandTotal())'></span>
                    </div>
                  </div>
                </div>
              </div>
              @include('_partials.signatories.create-page')
            </div>
          </form>
        </div>
        @include('_partials.forms.fields.private-notes')
      </div>
    </div>
    <div class="col-3">
      @include('_partials.alert')
      @include('_partials.form-group-buttons', ['hasKnockout' => true])
    </div>
  </div>
</div>
@include('_partials.validation-js')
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
  @include('_partials.modals.project-create')
  @include('_partials.modals.customer-create-nullable')
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>
  <script src="{{ asset('doi/js/vendors/editor/ckeditor4-full/ckeditor.js') }}"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  @include('_partials.modals.customer-project-js')
  @include('_partials.modals.term-amount-js')
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')

@include('_partials.signatories.edit-page-js', [
  'module' => 'progress-billing-invoices',
  'entry' => $invoice->id,
  'modelClass' => get_class($invoice) ])
@include('_partials.signatories.create-page-js', [
  'module' => 'progress-billing-invoices'
])
@include('_partials.forms.fields.basic-ckeditor', ['field_id' => 'public-notes-editor'])
@include('_partials.jshelpers.currency-format-js')
<script type="text/javascript">
  $('.money-format').on('blur', function() {
    const value = this.value.replace(/,/g, '');
    this.value = parseFloat(value).toLocaleString('en-US', {
      style: 'decimal',
      maximumFractionDigits: 2,
      minimumFractionDigits: 2
  });
});
</script>

<script type="text/javascript">
  $(".atcselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select ATC"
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
    self.brk_desc = ko.observable(item ? item.description : '').extend({ required: {message: 'Description Breakdown is required '} });
    self.brk_qty = ko.observable(item ? item.qty : '').extend({ required: {message:'Quantity Breakdown is required '} });
    self.errors = ko.validation.group(self);
  }

  var DownLine = function(rootViewModel,item){
    var self = this;

    self.id = ko.observable(item ? item.id : '');
    self.dwn_desc = ko.observable(item ? item.description : '').extend({
      required: {message:'Progress Percentage Description is required '},
    });
    self.dwn_percent = ko.observable( item ? item.amt_percentage : parseFloat(1));
    self.restrictToRange = function (data, event) {
          var value = parseFloat(self.dwn_percent());
          if(rootViewModel.percentTotal() > 100){
            toastr.warning('Total percent should not be greater than 100%', { "progressBar": true, positionClass: 'toast-top-center' });
            self.dwn_percent(1);
          }
          // Check if the value is less than 1, set it to 1
          if (value < 1) {
              self.dwn_percent(1);
          }
          // Check if the value is greater than 100, set it to 100
          else if (value > 100) {
              self.dwn_percent(1);
          }
      };
      self.dwn_amt = ko.pureComputed(function (){
        var projectAmt = rootViewModel.projectAmt(); // This should fetch the updated value
        var rtn = rootViewModel.amtDueTotal();
        num = self.dwn_percent();
        if(num){
          less = projectAmt * num /100;
        }
        else{
          less = 0;
        }
        return less.toFixed(2);
      });
      self.errors = ko.validation.group(self);
  }

  var ItemLine = function(rootViewModel,invItem) {
    var self = this;

    self.id = ko.observable(invItem ? invItem.id : '');
    self.item = ko.observable(invItem ? invItem.item : '').extend({
      required: {message:'Item Name is required '} ,
    });
    self.description = ko.observable(invItem ? invItem.description : '').extend({
      required: {message:'Item Description is required '} ,
    });
    self.quantity = ko.observable(invItem ? invItem.qty : 1);
    self.percentage = ko.observable(invItem ? invItem.qty : 1);
    // self.unit_cost = ko.pureComputed(function (){
    //   var projectAmt = rootViewModel.projectAmt(); // This should fetch the updated value
    //   num = self.quantity();
    //   if(projectAmt != 0){
    //     less = projectAmt * num /100;
    //   }
    //   else{
    //     less = 0;
    //   }
    //   return less.toFixed(2);
    // });
    self.unit_cost = ko.observable(0);
    self.subtotal = ko.pureComputed(function() {
      if(isNaN(self.unit_cost())) {
        return 0.00
      }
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
    }).extend({
      notGreater: {
        params: self.quantity,
        message: 'Quantity Breakdown must not be greater than quantity '
      }
    }).extend({validatable: true});

    self.errors = ko.validation.group(self);

    self.vat_type = ko.observable(invItem ? invItem.vat_type : '');
    self.vatableTotal = ko.computed(function() {
        var rtn = 0;
        if(self.vat_type() == 'VATable'){
          // rtn = self.unit_cost() * self.quantity() * (100/112);
          rtn = self.unit_cost() * (100/112);
        }
        return rtn;
    });
    self.vatExempt = ko.computed(function() {
      var rtn = 0;
      if(self.vat_type() == 'VAT Exempt'){
        //rtn = self.unit_cost() * self.quantity();
        rtn = self.unit_cost();
      }
      return parseFloat(rtn);
    });

    self.zeroRated = ko.computed(function() {
      var rtn = 0;
      if(self.vat_type() == 'VAT Zero_Rated'){
        //rtn = self.unit_cost() * self.quantity();
        rtn = self.unit_cost();
      }
      return parseFloat(rtn);
    });
    self.vatTotal = ko.computed(function() {
        var rtn = 0;
        if(self.vat_type() == 'VATable'){
          //rtn = self.unit_cost() * self.quantity() * (12/112);
          rtn = self.unit_cost() * (12/112);
        }
        return parseFloat(rtn);
      });
  };
  var taxcodes = @json($taxcodes);

  var ItemTotal = function() {
    var self = this;
    self.projectAmt = ko.observable(0);
    var inv_items = @json($invoice->invoiceItems);
    var inv_downs = @json($invoice->downpayments);
    var mappedLine = $.map(inv_items, function(item) { return new ItemLine(self,item) });
    var mappedDown = $.map(inv_downs, function(item) { return new DownLine(self,item) });
    var taxcodes = @json($taxcodes);
    self.taxcodesx = ko.observableArray(taxcodes);
    self.invItems = ko.observable();
    self.invStatus = ko.observable();
    self.invDowns = ko.observable();
    self.approver = ko.observable();
    self.atcPercent = ko.observable({{$invoice->tax_code_id}});
    self.downlines = ko.observableArray(mappedDown);
    self.downlinesNew = ko.observableArray();
    self.lines = ko.observableArray(mappedLine);
    self.grandSubtotal = ko.pureComputed(function() {
          var total = 0;
          $.each(self.lines(), function() { total += this.subtotal() });
          var dataToSave = $.map(self.lines(), function(line) {
            var brkdowns = $.map(line.breakdowns(), function(brkline) {
              return { id:brkline.id() ,brk_desc: brkline.brk_desc(), brk_qty: brkline.brk_qty() }
            });
            return {
              id: line.id(),
              item: line.item(),
              description: line.description(),
              quantity: line.quantity(),
              percentage: line.percentage(),
              unit_cost: line.unit_cost(),
              subtotal: line.subtotal(),
              vat_type: line.vat_type(),
              breakdowns: brkdowns
            }
          });
          self.invItems(JSON.stringify(dataToSave));
          return total;
      });

      self.vaTable = ko.pureComputed(function() {
        var vat = 0;
        $.each(self.lines(), function() { vat += this.vatableTotal()});
        return vat.toFixed(2);
    });
    self.zeroRated = ko.pureComputed(function() {
        var vat = 0;
        $.each(self.lines(), function() { vat += this.zeroRated()});
        return vat.toFixed(2);
    });
    self.vatExempt = ko.pureComputed(function() {
        var vat = 0;
        $.each(self.lines(), function() { vat += this.vatExempt()});
        return vat.toFixed(2);
    });

    self.grandVatTotal = ko.pureComputed(function() {
      var vat = 0;
      $.each(self.lines(), function() { vat += this.vatTotal()});
      return vat.toFixed(2);
    });

    //subtotal sales
    self.subtotalSales = ko.pureComputed(function() {
      var rtn = parseFloat(self.vaTable()) + parseFloat(self.zeroRated())
        + parseFloat(self.vatExempt());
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
      rtn = parseFloat(self.grandSubtotal());
      return rtn.toFixed(2);
    });

    self.amtDueTotal = ko.pureComputed(function() {
      var total = 0;
      // $.each(self.downlines(), function() {
      //   total += parseFloat(this.dwn_amt());
      // });
      if(total > 0){
        var rtn = parseFloat(self.grandTotal()) - parseFloat(total);
        return rtn.toFixed(2);
      } else {
        return self.grandTotal() - parseFloat(self.lessEwt());
      }
    });

    self.remainingTotal = ko.pureComputed(function() {
      var total = 0;
      $.each(self.downlines(), function() {
        total += parseFloat(this.dwn_amt());
      });
      if(total > 0){
        var rtn = parseFloat(total);
        return rtn.toFixed(2);
      } else {
        return 0;
      }
    });

    self.amtDownNewTotal = ko.pureComputed(function() {
      var total = 0;
      $.each(self.downlinesNew(), function() {
        total += parseFloat(this.dwn_amt());
      });
      if(total > 0){
        var rtn = parseFloat(total);
        return rtn.toFixed(2);
      } else {
        return 0;
      }
    });

    self.amtDownTotal = ko.pureComputed(function() {
      var total = 0;
      $.each(self.downlinesNew(), function() {
        total += parseFloat(this.dwn_amt());
      });
      $.each(self.downlines(), function() {
        total += parseFloat(this.dwn_amt());
      });
      if(total > 0){
        total =  self.projectAmt() - total;
        var rtn = parseFloat(total);
        return rtn.toFixed(2);
      } else {
        return 0;
      }
    });

    self.percentTotal = ko.pureComputed(function() {
      var total = 0; //var chs = 0;
      $.each(self.downlines(), function() {
        total += parseFloat(this.dwn_percent());
      });
      $.each(self.downlinesNew(), function() {
        total += parseFloat(this.dwn_percent());
      });
      return total;
    });

    self.addDownline = function() {
      if(self.percentTotal() >= 100){
        toastr.warning('Total percent should not be greater than 100%', { "progressBar": true, positionClass: 'toast-top-center' });
      } else {
        self.downlinesNew.push(new DownLine(self))
      }
    };

    self.removeDownline = function(downline) {
      $.each(self.downlinesNew(), function() { self.downlinesNew.remove(downline) })
    };

    self.addBreakline = function(line) {
      line.breakdowns.push(new ItemBreakdown())
    };

    self.removeBreakline = function(breakline) {
      $.each(self.lines(), function() { this.breakdowns.remove(breakline) })
    };

    self.addLine = function() { self.lines.push(new ItemLine(self)) };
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
      var down = $.map(self.downlines(), function(line){
      var length = line.errors().length;
        var messages = line.errors();
        return {
          length: length,
          messages: messages
        }
      });
      return dataToSave,down;
    })

  self.draftForm = function() {
    var errorMessages = self.errors().map(function(error) {
      return error['messages'];
    });
    var uniqueMessages = [...new Set(errorMessages.flat())];
      if(self.grandTotal() > 0){
        if (self.errors().every(function(value) { return value['length'] === 0 })) {
          Swal.fire({
            title: "Are you sure to save form as draft?",
            text: "Confirm to proceed..",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, submit!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true,
            }).then(function(result) {
            if (result.value) {
              var downs = $.map(self.downlines(), function(down) {
                return {
                  id: down.id(),
                  dwn_desc: down.dwn_desc(),
                  dwn_percent: down.dwn_percent(),
                  dwn_amt: down.dwn_amt(),
                }
              });
              self.invDowns(JSON.stringify(downs));
              self.invStatus('draft');
              $("#invoice-form")[0].submit();
            } else if (result.dismiss === "cancel") {
            }
          });
        }
        else {
          var warning =`
          <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
                <div class="d-flex">
                  <div class="me-1">
                    <i class="ti ti-alert-triangle icon"></i>
                  </div>
                  <div>
                   ${uniqueMessages},'Please check your submission.
                  </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
          </div>
          `;
          $('#alert-con').append(warning);  
        }
      } else {
        var errorToast = `
        <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
              <div class="d-flex">
              <div class="me-1">
                  <i class="ti ti-alert-circle icon"></i>
              </div>
              <div id="error-msg" class="error-msg">
              Invalid amount should be greater than zero.
              </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
          </div>
        `;
        $('#alert-con').append(errorToast);         
      }
    }

  
    self.draftForm = function() {
      var errorMessages = self.errors().map(function(error) {
        return error['messages'];
      });
      var uniqueMessages = [...new Set(errorMessages.flat())];
        if(self.grandTotal() > 0){
          if (self.errors().every(function(value) { return value['length'] === 0 })) {
            var downs = $.map(self.downlines().concat(self.downlinesNew()), function(down) {
              return {
                id: down.id(),
                dwn_desc: down.dwn_desc(),
                dwn_percent: down.dwn_percent(),
                dwn_amt: down.dwn_amt(),
              }
            });
            self.invDowns(JSON.stringify(downs));
            self.invStatus('draft');
            $('input[name="customer_id"]').val({{ $invoice->customer_id }});
            $('input[name="project_id"]').val({{ $invoice->project_id }});
            document.getElementById('invoice-form').dispatchEvent(new Event('submit'));
          }
          else {
            toastr.warning(uniqueMessages,'Please check your submission.', { "progressBar": true, positionClass: 'toast-top-center' });
            var warning =`
            <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
                  <div class="d-flex">
                    <div class="me-1">
                    <i class="ti ti-alert-triangle icon"></i>
                    </div>
                    <div>
                    ${uniqueMessages},'Please check your submission.
                    </div>
                  </div>
                  <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            `;
            $('#alert-con').append(warning); 
          }
        } else {
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  Invalid amount should be greater than zero.
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
          $('#alert-con').append(errorToast);         
        }
        else {
          var warning =`
          <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
                <div class="d-flex">
                  <div class="me-1">
                  <i class="ti ti-alert-triangle icon"></i>
                  </div>
                  <div>
                   ${uniqueMessages},'Please check your submission.
                  </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
          </div>
          `;
          $('#alert-con').append(warning);  
        }
      } 
      else {
      var errorToast = `
        <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
              <div class="d-flex">
              <div class="me-1">
                  <i class="ti ti-alert-circle icon"></i>
              </div>
              <div id="error-msg" class="error-msg">
                Invalid amount should be greater than zero.
              </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
          </div>
        `;
        $('#alert-con').append(errorToast);         
      }
    }
    

      self.submitForm = function() {
        var errorMessages = self.errors().map(function(error) {
          return error['messages'];
        });
        var uniqueMessages = [...new Set(errorMessages.flat())];
        if(self.grandTotal() > 0){
          if (self.errors().every(function(value) { return value['length'] === 0 })) {
            var downs = $.map(self.downlines().concat(self.downlinesNew()), function(down) {
              return {
                id: down.id(),
                dwn_desc: down.dwn_desc(),
                dwn_percent: down.dwn_percent(),
                dwn_amt: down.dwn_amt(),
              }
            });
            self.invDowns(JSON.stringify(downs));
            self.invStatus('sent');
            document.getElementById('invoice-form').dispatchEvent(new Event('submit'));
          }
          else {
            var warning =`
            <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
                  <div class="d-flex">
                    <div class="me-1">
                    <i class="ti ti-alert-triangle icon"></i>
                    </div>
                    <div>
                    ${uniqueMessages},'Please check your submission.
                    </div>
                  </div>
                  <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            `;
            $('#alert-con').append(warning);
          }
        } else {
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  Invalid amount should be greater than zero.
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
          $('#alert-con').append(errorToast);  
       }
      }

      self.resetForm = function(){
        toastr.success('Form Reset!', 'Success!', { "progressBar": true });
        document.getElementById('invoice-form').reset()
      }

      self.clearSelection = function() {
        // Check if the selected option is the default caption
        if (self.atcPercent() === 0) {
          // Clear the selection
          self.atcPercent(null);
        }
      };
  

  ko.applyBindings(new ItemTotal());
</script>
@endsection
