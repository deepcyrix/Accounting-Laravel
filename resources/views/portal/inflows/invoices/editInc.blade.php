@extends('_layouts.portal')

@section('title', 'Edit VAT Inclusive Invoice')

@section('vendor-styles')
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
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-9">
      <div class="row invoice-add">
        <!-- Invoice Add-->
        <div class="card invoice-preview-card">
          <form class="needs-validation source-item py-sm-1" novalidate id="invoice-form" action="{{ route('portal.invoices.updateInc',vaultin($inv->code)) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="card-body">
              <div class="row p-sm-3 p-0">
                <div class="col-md-6 mb-md-0 mb-4">
                  <div class="d-flex svg-illustration mb-4 gap-2">
                    <span class="app-brand-text h3 mb-0 fw-bold">
                       <img width="50%" id="client_logo" src="{{ route('portal.logo.retrieve', $org->uuid) }}">
                    </span>
                  </div>
                  <div class="row">
                    <div class="col-auto">
                      <p class="mb-1">TIN: <strong>010-088-875</strong></p>
                      <p class="mb-1">https://deepofficegroup.com</p>
                      <p class="mb-1">p.esquivel@deepofficegroup.com</p>
                      <p class="mb-0">+632 683 7565</p>
                    </div>
                    <div class="col">
                      <p>7th Flr 8 Rockwell, Hidalgo Drive,
                        Rockwell Center<br>
                        Makati, Metro Manila 1210<br>
                        Philippines
                      </p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <dl class="row mb-2 ms-5">
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="h4 text-capitalize mb-0 text-nowrap">Invoice #:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="w-px-150">
                        <strong>{{ $invoiceNum }}</strong>
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Invoice Date:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="w-px-150">
                        <input type="date" name="inv_date" class="form-control"
                        value="{{ date("Y-m-d",strtotime($inv->inv_date)) }}" />
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Due Date:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="w-px-150">
                        <input type="date" name="due_date" 
                        value="{{ date( "Y-m-d", strtotime( $inv->due_date ) ) }}" class="form-control" />
                      </div>
                    </dd>
                  </dl>
                </div>
              </div>

              <hr class="my-2 mx-n4" />

              <div class="row p-sm-3 p-0">
                <div class="col-auto mb-sm-0 mb-1">
                  <h4 class="pb-2">Invoice To: </h4>
                </div>
                <div class="col-md-5 col-sm-7">
                  <select id="customer-select" class="customerselect" name="customer_id" required>
                    <option value="" disabled selected>--Select--</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                      {{ $customer->id == $inv->customer_id? 'selected':'' }}>
                      {{ $customer->name }}
                    </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="mb-3 mt-1" data-bind='foreach: lines'>
                <div class="repeater-wrapper pt-0 pt-md-0">
                  <div class="d-flex border rounded position-relative pe-0">
                    <div class="row w-100 m-0 p-3">
                      <div class="col-md-6 col-12 mb-md-0 mb-3 ps-md-0">
                        <p class="mb-2 repeater-title">Item</p>
                        <select class="form-control mb-2" 
                        data-bind='options: serviceItemsx, 
                        optionsText: "name", 
                        optionsValue: "id",
                        optionsCaption: "Select..", 
                        value: item'></select>
                        <textarea data-bind='value: description()' class="form-control mt-1" rows="2" placeholder="Item description"></textarea>
                        
                      </div>
                      <div class="col-md-3 col-12 mb-md-0 mb-2">
                        <p class="mb-2 repeater-title">VAT Inclusive Amount</p>
                        <div class="input-icon">
                          <span class="input-icon-addon" style="width:10px">
                            ₱
                          </span>
                            <input type="number" data-bind='value: decimaly(amount())' class="form-control" placeholder="0.0" step="0.1" readonly>
                        </div>
                        <select class="form-control mt-2" 
                        data-bind='options: periods,
                        optionsText: "name",
                        optionsValue: "id",
                        value: invPeriod' required>
                          {{-- <option selected disabled>Select Period..</option>
                          @foreach($invoicePeriods as $ip)
                          <option value="{{ $ip->id }}">{{ $ip->name }}</option>
                          @endforeach --}}
                        </select>
                      </div>
                      <div class="col-md-2 col-12 mb-md-0 mb-2">
                        <p class="mb-2 repeater-title">Quantity</p>
                        <input type="number" data-bind='value: quantity, valueUpdate: "afterkeydown"' class="form-control" step="0.1" min="1" />
                      </div>
                      <div class="col-md-1 col-12 pe-0">
                        <p class="mb-2 repeater-title">Price</p>
                        <span class="mb-0" data-bind='text: formatCurrency(subtotal())'></span>
                      </div>
                    </div>
                    <div class="d-flex flex-column align-items-center justify-content-between border-start">
                      <a class="me-1 icon" href="javascript:void(0);" data-bind='click: $parent.removeLine'><i class="ti ti-trash text-danger"></i></a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <button type="button" class="btn btn-primary" data-bind='click: addLine'>Add Item</button>
                </div>
              </div>

              <hr class="my-2 mx-n4" />
              <div class="row py-sm-3">
                <div class="col-md-6 mb-md-0 mb-3">
                  <div class="d-flex align-items-center mb-3">
                    <label for="salesperson" class="form-label me-2 fw-semibold">Paid to Date:</label>
                    <div class="input-icon">
                      <span class="input-icon-addon" style="width:10px">
                        ₱
                      </span>
                        <input type="number" name="ptd" class="form-control" placeholder="0.0" 
                        step="0.1" value="{{ $inv->ptd }}">
                    </div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Project:</label>
                    <select name="project_id" class="form-control mt-2 mb-2">
                      <option selected disabled></option>
                      @foreach($projects as $project)
                        <option value="{{ $project->id }}"
                          {{ $project->id == $inv->project_id? 'selected':'' }}>
                          {{ $project->name }}
                        </option>
                      @endforeach
                    </select>
                    <label class="form-label fw-semibold">Private Notes:</label>
                    <textarea class="form-control" name="private_notes" rows="3" id="note" placeholder="Invoice note">{{ $inv->private_notes }}</textarea>
                  </div>
                  {{-- <input type="text" class="form-control" id="invoiceMsg" placeholder="Thanks for your business" /> --}}
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                  <div class="invoice-calculations">
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="invStatus" data-bind='value: invStatus'>
                      <input type="hidden" name="invLines" data-bind='value: invItems'>
                      <input type="hidden" name="approver_id" id="approver_inp">
                      <input type="hidden" name="subtotal" id="subtotal" data-bind='value: grandSubtotal()'>
                      <span class="w-px-100">Subtotal:</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandSubtotal())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vatable" data-bind='value: grandVatabletotal()'>
                      <span class="w-px-100">VATable:</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandVatabletotal())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vatz" data-bind='value: grandVatzTotal()'>
                      <span class="w-px-100">VAT Exempt:</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandVatxTotal())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vatx" data-bind='value: grandVatxTotal()'>
                      <span class="w-px-100">VAT Zero-rated:</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandVatzTotal())'></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                      <input type="hidden" name="vat" data-bind='value: grandVatTotal()'>
                      <span class="w-px-100">VAT:</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandVatTotal())'></span>
                    </div>
                    <hr class="mb-3 mt-3" />
                    <div class="d-flex justify-content-between">
                      <input type="hidden" name="total" id="total" data-bind='value: grandSubtotal()'>
                      <span class="w-px-100">Total:</span>
                      <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandSubtotal())'></span>
                    </div>
                  </div>
                </div>
              </div>

              {{-- <hr class="mb-1 mt-0" /> --}}

              <div class="row">
                <div class="col-12">
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Public Notes:</label>
                    <textarea class="form-control" name="public_notes" rows="2" id="note" placeholder="Invoice note">{{ $inv->public_notes }}</textarea>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-3">
      <div class="card border-0 mb-3 ms-2">
        <div class="card-body row m-1">
          <div class="col-12">
            {{-- <div class="col-12 mb-2">
              <label class="form-label">Select Approver</label>
              <select id="approver-select" data-bind='value: approver' class="approverselect">
                <option value="" disabled selected>--Select--</option>
                @foreach($org->users as $user)
                  <option value="{{ $user->id }}" data-logo="{{ route('account.users.retrieve', $user->uuid) }}">{{ $user->full_name }}</option>
                @endforeach
              </select>
            </div> --}}
            <div class="d-grid gap-2">
              <button data-bind='click: submitForm' class="btn btn-outline-yellow mb-1"><i class="ti ti-send icon"></i> Update Invoice</button>
            </div>
            <div class="d-grid gap-2">
              <hr class="m-0">
              <button data-bind='click: draftForm' class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="top">Save As Draft</span></button>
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
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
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
  // Select2 Client with Logo
  $(".approverselect").select2({
    templateResult: formatResult,
    templateSelection: formatSelect,
    dropdownAutoWidth: true,
    width: '100%'
  });
  function formatSelect (avatar) {
    if (!avatar.id) {
      return avatar.text;
    }

    var clientlogo = avatar.element.dataset.logo;
    var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
    return $avatar;
  };
  function formatResult (avatar) {
    if (!avatar.id) {
      return avatar.text;
    }
    var clientlogo = avatar.element.dataset.logo;
    var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
    return $avatar;
  };
</script>
<script type="text/javascript">
  $(".customerselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script type="text/javascript">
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

//var serviceItemsx = @json($serviceItems);
var ItemLine = function(invItem) {
    var self = this;

    var serviceItems = @json($serviceItems);
    var invoicePeriods = @json($invoicePeriods);
    self.serviceItemsx = ko.observableArray(serviceItems);

    self.id = ko.observable(invItem ? invItem.id : '');
    self.item = ko.observable();
    self.item(invItem ? invItem.service_item.id : '');
    self.quantity = ko.observable(invItem ? invItem.qty : 1);
    self.unit_cost = ko.observable(invItem ? invItem.unit_cost : 1);
    //self.description = ko.observable(invItem ? invItem.service_item.description : '');
    self.description = ko.computed(function(){
      var description = '';
      $.each(self.serviceItemsx(),function(){
        if(self.item() == this.id){
          description = this.description;
        }
      });
      return description
    });

    //self.amount = ko.observable(invItem ? invItem.service_item.amount : '');
    self.amount = ko.computed(function(){
      var amount = 0;
      $.each(self.serviceItemsx(),function(){
        if(self.item() == this.id){
          amount = this.amount;
        }
      });
      return amount
    });

    self.periods = ko.observableArray(invoicePeriods);
    self.invPeriod = ko.observable(invItem ? invItem.invoice_period_id : '');

    self.subtotal = ko.computed(function() {
        return self.item() ? (self.amount() * self.quantity()) : 0;
    });

    self.vatableTotal = ko.computed(function() {
      var rtn = 0;
      if(self.item()){
        if(invItem.service_item.vat_type == 'VATable'){
          rtn = self.amount() * self.quantity() * (100/112);
        }
      }
      return rtn;
    });

    self.vatTotal = ko.computed(function() {
      var rtn = 0;
      if(self.item()){
        if(invItem.service_item.vat_type == 'VATable'){
          rtn = self.amount() * self.quantity() * (12/112);
        }
      }
      return rtn;
    });

    self.vatxTotal = ko.computed(function() {
      var rtn = 0;
      if(self.item()){
        if(invItem.service_item.vat_type == 'VAT Exempt'){
          rtn = self.amount() * self.quantity();
        }
      }
      return rtn;
    });

    self.vatzTotal = ko.computed(function() {
      var rtn = 0;
      if(self.item()){
        if(invItem.service_item.vat_type == 'VAT Zero_Rated'){
          rtn = self.amount() * self.quantity();
        }
      }
      return rtn;
    });
};
 
var ItemTotal = function() {
    var self = this;

    var inv_items = @json($inv->invoiceItems);
    var mappedLine = $.map(inv_items, function(item) { return new ItemLine(item) });

    
    self.invItems = ko.observable();
    self.invStatus = ko.observable();
    self.approver = ko.observable();
    self.lines = ko.observableArray(mappedLine);
    
    self.grandSubtotal = ko.pureComputed(function() {
        var total = 0;
        $.each(self.lines(), function() {
          total += this.subtotal();
        });
        var dataToSave = $.map(self.lines(), function(line) {
          return {
            id: line.id(),
            item: line.item(),
            invoice_period_id: line.invPeriod(),
            quantity: line.quantity(),
            subtotal: line.subtotal()
          }
        });
        self.invItems(JSON.stringify(dataToSave));
        return total.toFixed(2);
    });

    self.grandVatabletotal = ko.pureComputed(function() {
        var vatable = 0;
        $.each(self.lines(), function() { vatable += this.vatableTotal()});
        return vatable.toFixed(2);
    });

    self.grandVatTotal = ko.pureComputed(function() {
        var vat = 0;
        $.each(self.lines(), function() { vat += this.vatTotal()});
        return vat.toFixed(2);
    });

    self.grandVatxTotal = ko.pureComputed(function() {
        var vatx = 0;
        $.each(self.lines(), function() { vatx += this.vatxTotal()});
        return vatx.toFixed(2);
    });

    self.grandVatzTotal = ko.pureComputed(function() {
        var vatz = 0;
        $.each(self.lines(), function() { vatz += this.vatzTotal()});
        return vatz.toFixed(2);
    });

    self.addLine = function() { self.lines.push(new ItemLine()) };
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
              url: route('portal.invoices.removeItem',line.id()),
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
    
    self.draftForm = function() {
      if(self.grandSubtotal() > 0){
        Swal.fire({
          title: "Are you sure to submit form?",
          // text: "Selected approver shall be notified..",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            self.invStatus('draft');
            $("#invoice-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
        toastr.error('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    }

    self.submitForm = function() {
      if(self.grandSubtotal() > 0){
        Swal.fire({
          title: "Are you sure to submit form?",
          text: "Selected approver shall be notified..",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            $('#approver_inp').val(self.approver());
            self.invStatus('submitted');
            $("#invoice-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
        toastr.error('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    }

    self.resetForm = function(){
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
          $("#invoice-form")[0].reset();
        } else if (result.dismiss === "cancel") {
        }
      });
    }
};

ko.applyBindings(new ItemTotal());
</script>
@endsection