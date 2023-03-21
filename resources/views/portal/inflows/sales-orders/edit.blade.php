@extends('_layouts.portal')

@section('title', 'Edit Sales Order')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endsection

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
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
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="client_logo" src="{{ route('portal.logo.retrieve', $org->uuid) }}">
              </div>
            </div>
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
                          <select id="customer-select" class="customerselect" name="customer_id" required>
                            <option value="" disabled selected>--Select--</option>
                            @foreach($customers as $customer)
                              <option value="{{ $customer->id }}" {{ $customer->id == $so->customer_id? 'selected':'' }}>{{ $customer->name }}</option>
                            @endforeach
                          </select>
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
                      <input type="hidden" id="so-status" name="status" value="{{ $so->currentStatus->status }}">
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
                  {{-- <button>Submit order</button> --}}
                </div>
              </div>
              <div class="col"></div>
            </div>
          </div>
        </div>
        </form>
      </div>
      
      <div class="col-lg-3">
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <button class="btn btn-outline-secondary" data-bind='click: draftForm'><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save as Draft" data-bs-placement="top">Update Draft</span></button>
                <button class="btn btn-outline-primary" data-bind='click: submitForm'><i class="ti ti-send icon"></i> <span data-bs-toggle="tooltip" title="Mark as Sent to Client" data-bs-placement="top">Mark as Sent to Client</span></button>
                <button data-bind='click: resetForm' class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script>
  // Example starter JavaScript for disabling form submissions if there are invalid fields
 (function () {
   'use strict'
   // Fetch all the forms we want to apply custom Bootstrap validation styles to
   var forms = document.querySelectorAll('.needs-validation');
   // Loop over them and prevent submission
   Array.prototype.slice.call(forms)
     .forEach(function (form) {
       form.addEventListener('submit', function (event) {
         if (!form.checkValidity()) {
           event.preventDefault();
           event.stopPropagation();
         }
 
         form.classList.add('was-validated')
       }, false);
     });
 })()
 </script>
<script type="text/javascript">
  $(".customerselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script type="text/javascript" defer>
  $('#sof-reset').click(function(event) {
    event.preventDefault();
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
  });
  $('#sof-submit').click(function() {
    var total_amt = parseFloat($('#total_amount').val());
    if(total_amt > 0){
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
          $("#so-form")[0].submit();
        } else if (result.dismiss === "cancel") {
        }
      });
    } else {
      toastr.error('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
    }
  });
</script>

<script type="text/javascript">
function formatCurrency(value) {
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    return formatter.format(value);
}

var ItemLine = function(soItem) {
  var self = this;

  // self.url = route('portal.sales-orders.removeItem',soItem.id);
  self.id = ko.observable(soItem? soItem.id : '');
  self.item = ko.observable(soItem? soItem.item:'');
  self.description = ko.observable(soItem? soItem.description:'');
  self.quantity = ko.observable(soItem? soItem.qty:1 );
  self.unit_cost = ko.observable(soItem? soItem.unit_cost:1);
  self.subtotal = ko.pureComputed( function () {
    return self.quantity() * self.unit_cost();
  }, self);
};

var ItemTotal = function() {
    var self = this;
    var salesorders = @json($so->salesOrderItems);
    //will return constructor of Item Line
    var mappedOrders = $.map(salesorders, function(item) { return new ItemLine(item) });

    self.soItems = ko.observable();
    self.initialize = ko.observable(true);
    self.lines = ko.observableArray(mappedOrders);
    self.grandTotal = ko.pureComputed(function() {
        var total = 0;
        $.each(self.lines(), function() { total += this.subtotal() });
        var dataToSave = $.map(self.lines(), function(line) {
          return {
            id: line.id(),
            item: line.item(),
            description: line.description(),
            quantity: line.quantity(),
            unit_cost: line.unit_cost(),
            subtotal: line.subtotal()
          }
        });
        self.soItems(JSON.stringify(dataToSave));
        return total;
    });

    self.draftForm = function() {
      if(self.grandTotal() > 0){
        Swal.fire({
          title: "Are you sure to submit form as draft?",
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
      } else {
        toastr.error('Invalid amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    }

    self.submitForm = function() {
      if(self.grandTotal() > 0){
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
      } else {
        toastr.error('Invalid amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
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
              url: route('portal.sales-orders.removeItem',line.id()),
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