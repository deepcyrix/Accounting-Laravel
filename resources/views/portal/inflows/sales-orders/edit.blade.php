@extends('_layouts.portal')

@section('title', 'Edit Sales Order')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<style type="text/css">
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
  /*input{}*/
  input {
    height:40px;
    /*padding: 0;*/
    margin-bottom: 2px;
    /*outline: 0;*/
    border-width: 1px;
    border-color: gray;
  }
  input:focus {
    border-color: #1ea1f1;
    border-width: 1px;
  }
  /*input {height:30px;border:0;outline:0;}
  input:focus {outline:none!important;}*/
  textarea {
    width: 314px;
    height: 100px;
  }
  .trlabel {
    text-align: left;
    font-weight: 800;
    font-size: 16px;
  }
  .trstrong {
    text-align: left;
    font-weight: 500;
    font-size: 15px;
  }
  .trline {
    text-align: left;
    font-weight: 500;
    font-size: 16px;
  }
  .trnorm {
    line-height: -10px;
    font-weight: 400;
  }
  .trhead {
    text-align: center;
    font-weight: 600;
    font-size: 16px;
  }
  .cb-custom{
    width: 18px !important;
    height: 18px !important;
    background-size: 18px !important;
    border-width: 4px !important;
    border-radius: 0px !important;
  }
  .no-bb{
    border-bottom-width:0px !important;;
  }
</style>
@endsection

@section('content')
  <div class="container-xl">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="so-form" class="needs-validation" novalidate action="{{ route('portal.sales-orders.update', vaultin($so->code)) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <div class="card card-lg">
          <div class="card-body p-3">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row mb-3">
              <div class="col">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">SALES ORDER FORM</h1>
              </div>
              <div class="col">
              </div>
            </div>
            <div class="row mb-3">
              <div class="col"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table">
                    <tbody>
                      <tr>
                        <td class="col-3 trlabel no-bb ps-2">Customer:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <div class="position-relative">
                            @include('_partials.forms.fields.customers-dropdown')
                            {{-- <select id="customer-select" class="customerselect" name="customer_id" required>
                              <option value="" disabled selected>--Select--</option>
                              @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ $customer->id == $so->customer_id? 'selected':'' }}>{{ $customer->entry }}</option>
                              @endforeach
                            </select> --}}
                            <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                              <div class="spinner-border" role="status"></div>
                            </div>
                          </div>
                          <p class="text-muted form-text">
                            can't find the customer? <a href="#" data-bs-toggle="modal" data-bs-target="#modal-create">Click Here</a> to create.
                          </p>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel no-bb ps-2">Project:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <div class="position-relative">
                            <select id="project-select" class="projectselect" name="project_id" required>
                              <option value="" disabled selected>--Select--</option>
                              @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $project->id == $so->project_id? 'selected':'' }}>{{ $project->name }}</option>
                              @endforeach
                            </select>
                            <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                              <div class="spinner-border" role="status"></div>
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trlabel ps-2 no-bb">Date:<x-req /></td>
                        <td class="col-9 p-1 no-bb">
                          <input type="date" class="form-control @error('date') is-invalid @enderror" name="date" required value="{{ date('Y-m-d', strtotime($so->date)) }}">
                          @error('date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <input type="hidden" id="so-status" name="status" value="{{ $so->currentStatus()->name }}">
                      <tr>
                        <td class="col-3"></td>
                        <td class="col-9"></td>
                      </tr>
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
              <div class="col"></div>
              <div class="col-10">
                <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-bind='click: addLine'><i class="ti ti-code-plus"></i>Add Sales Order Item</button>
                <div class="card-table table-responsive">
                  <table class="table">
                    <thead>
                      <tr>
                        <th style="background: #fff; color: #206bc4;">Item</th>
                        <th style="background: #fff; color: #206bc4;">Description</th>
                        <th style="background: #fff; color: #206bc4;">Quantity</th>
                        <th style="background: #fff; color: #206bc4;">Unit Cost</th>
                        <th style="background: #fff; color: #206bc4;">Subtotal</th>
                        <th style="background: #fff; color: #206bc4;" width='10%'>Actions</th>
                      </tr>
                    </thead>
                    <tbody data-bind='foreach: lines'>
                      <td>
                        <input type="text" data-bind='value: item' class="form-control @error('item') is-invalid @enderror" name="item" value="{{ old('item') }}" placeholder="Enter item name.." required>
                        @error('item')
                          <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                          </span>
                        @enderror
                      </td>
                      <td>
                        <input type="text" data-bind='value: description' class="form-control @error('description') is-invalid @enderror" name="description" value="{{ old('item') }}" placeholder="Enter item description.." required>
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
                        <input type="number" data-bind='value: quantity, valueUpdate: "afterkeydown"' name="quantity" class="form-control @error('quantity') is-invalid @enderror" placeholder="Quantity" value="0.00" step="0.1">
                          @error('quantity')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                      </td>
                      <td>
                        <div class="input-icon">
                          <span class="input-icon-addon" style="width:10px">
                            ₱
                          </span>
                          <input type="number" data-bind='value: unit_cost, valueUpdate: "afterkeydown"' name="unit_cost" class="form-control @error('unit_cost') is-invalid @enderror" placeholder="Unit Cost" value="0.00" step="0.1">
                          @error('unit_cost')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </div>
                      </td>
                      <td>
                        <input type="hidden" data-bind='value: subtotal()'>
                        <h4 class="mt-2 text-end" data-bind='text: formatCurrency(subtotal())' > </h4>
                      </td>
                      <td>
                        <button data-bind='click: $parent.removeLine' class="btn btn-icon btn-ghost-danger" type="button">
                          <i class="ti ti-trash icon"></i>
                        </button>
                      </td>
                    </tbody>
                    <tfoot>
                      <td colspan="4" class="text-end">Total Amount:</td>
                      <td class="text-end">
                        <input type="hidden" name="so_lines" data-bind='value: soItems'>
                        <input type="hidden" name="total_amount" id="total_amount" data-bind='value: grandTotal()'>
                        <h4 style="border-bottom-style: double;" data-bind='text: formatCurrency(grandTotal())'></h4>
                      </td>
                      <td></td>
                    </tfoot>
                  </table>
                </div>
              </div>
              <div class="col"></div>
            </div>
          </div>
          <div class="row d-flex justify-content-center text-center px-5">
          @include('_partials.signatories.create-page')
          </div>
        </div>
        </form>
      </div>

      <div class="col-lg-3">
        @include('_partials.form-group-buttons', ['hasKnockout' => true])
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
  @include('_partials.modals.project-create')
  @include('_partials.modals.customer-create')
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>
  @include('_partials.modals.customer-create-js')
@endsection

@section('page-scripts')
@include('_partials.jshelpers.strings')
@include('_partials.validation-js')
@include('_partials.signatories.edit-page-js', [
  'module' => 'sales-orders',
  'entry' => $so->id,
  'modelClass' => get_class($so)
])
@include('_partials.forms.fields.customers-dropdown-js')
@include('_partials.jshelpers.currency-format-js')
<script type="text/javascript">
  $(".customerselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
  $(".projectselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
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
  //Extend and validation belong to validation extension
  self.id = ko.observable(item ? item.id : '');
  self.brk_desc = ko.observable(item ? item.description : '').extend({ required: {message: 'Description Breakdown is required '} });
  self.brk_qty = ko.observable(item ? item.qty : '').extend({
    required: {message:'Quantity Breakdown is required '} ,
  });

  self.errors = ko.validation.group(self);
}

var ItemLine = function(soItem) {
  var self = this;

  self.id = ko.observable(soItem? soItem.id : '');
  self.item = ko.observable(soItem? soItem.item:'');
  self.description = ko.observable(soItem? soItem.description:'');
  self.quantity = ko.observable(soItem? soItem.qty:1 );
  self.unit_cost = ko.observable(soItem? soItem.unit_cost:1);
  self.subtotal = ko.pureComputed( function () {
    return self.quantity() * self.unit_cost();
  }, self);

  if(soItem){
    var mappedBreak = $.map(soItem.item_breakdowns, function(item){ return new ItemBreakdown(item)});
    self.breakdowns = ko.observableArray(mappedBreak);
  }
  else{
    self.breakdowns = ko.observableArray();
  }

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

};

var ItemTotal = function() {
    var self = this;
    var salesorders = @json($so->salesOrderItems);
    //will return constructor of Item Line
    var mappedOrders = $.map(salesorders, function(item) { return new ItemLine(item) });

    self.soItems = ko.observable();
    self.initialize = ko.observable(true);
    self.lines = ko.observableArray(mappedOrders);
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
    self.grandTotal = ko.pureComputed(function() {
        var total = 0;
        $.each(self.lines(), function() { total += this.subtotal() });
        var dataToSave = $.map(self.lines(), function(line) {
          var brkdowns = $.map(line.breakdowns(), function(brkline) {
            return { brk_desc: brkline.brk_desc(), brk_qty: brkline.brk_qty() }
          });
          return {
            id: line.id(),
            item: line.item(),
            description: line.description(),
            quantity: line.quantity(),
            unit_cost: line.unit_cost(),
            subtotal: line.subtotal(),
            breakdowns: brkdowns
          }
        });
        self.soItems(JSON.stringify(dataToSave));
        return total;
    });

    self.addBreakline = function(line) {
      line.breakdowns.push(new ItemBreakdown())
    };

    self.removeBreakline = function(breakline) {
      $.each(self.lines(), function() { this.breakdowns.remove(breakline) })
    };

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
              $('#so-status').val('draft');
              $("#so-form")[0].submit();
            } else if (result.dismiss === "cancel") {
            }
          });
        }
        else{
          toastr.error(uniqueMessages,'Please check your submission.', { "progressBar": true, positionClass: 'toast-top-center' });
        }
      } else {
        toastr.error('Invalid amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    }

    self.submitForm = function() {
      if(self.grandTotal() > 0){
        if (self.errors().every(function(value) { return value['length'] === 0 })) {
          Swal.fire({
            title: "Are you sure to submit form?",
            text: "Confirm to proceed..",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, submit!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true,
            }).then(function(result) {
            if (result.value) {
              $('#so-status').val('sent');
              $("#so-form")[0].submit();
            } else if (result.dismiss === "cancel") {
            }
          });
        }
        else{
          toastr.error(uniqueMessages,'Please check your submission.', { "progressBar": true, positionClass: 'toast-top-center' });
        }
      } else {
        toastr.error('Invalid amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    }

    self.resetForm = function(event){
      Swal.fire({
        title: "Are you sure to reset form?",
        text: "You will lose unsaved changes..",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, reset!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true,
        }).then(function(result) {
        if (result.value) {
          toastr.success('Form Reset!', 'Success!', { "progressBar": true });
          $("#so-form")[0].reset();
        } else if (result.dismiss === "cancel") {
        }
      });
    }

    self.addLine = function() { self.lines.push(new ItemLine(this)) };
    self.removeLine = function(line) {
      if(line.id()){
        Swal.fire({
        title: "Are you sure to delete this item?",
        text: "This can never be undone..",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true,
        }).then(function(result) {
          if (result.value) {
            $.ajax({
              url: route('portal.orders.removeItem',line.id()),
              type: 'DELETE',
              success: function(result){
                self.lines.remove(line)
              }
            });
          } else if (result.dismiss === "cancel") {
          }
        });
      }
      else{
        self.lines.remove(line);
      }

    };
};
ko.applyBindings(new ItemTotal());
// $("form").validate({ submitHandler: viewModel.save });
</script>
@endsection
