<!-- AI-CONTEXT-NOTE:{"R":"Edit form for Job Orders using Knockout.js repeater lines with per-line AJAX-loaded service item selects.","IDD":[{"?":"Each ItemLine loads its own availableItems via AJAX (options binding), unlike create form which uses global getServiceItems() jQuery filler - do NOT reintroduce getServiceItems() here, its race with per-line loads corrupts existing lines' itemText (all items get renamed to first list item on save)"}],"A":[{"!!!":"app/Http/Controllers/Inflows/BaseOrderController.php","CRITICAL":"update() persists so_lines JSON built by grandTotal computed - renaming fields breaks save"},{"!!":"resources/views/_partials/order-service-items.blade.php","How":"defines getServiceItems(), intentionally not called on this page"},{"!":"routes/core.php","How":"serviceItems.fetch and service.fetch endpoints feed the selects"}],"AB":[{"!!!":"App\Models\Inflows\ServiceItem list via InterfaceController@getServiceItems/getServiceDetails","CRITICAL":"response shape (id/text/itemText/description/quantity/amount/breakdowns) is consumed directly by ItemLine"},{"?":"_layouts.portal","How":"layout sections vendor-scripts/page-scripts"}],"E":[{"!!!":"Open edit page for an order with multiple distinct items, wait for load, verify each line keeps its own name (inspect input[name=so_lines] JSON) - regression here renames all items to the first service item","!!":"Add a new line, select an item, change an unrelated field, save draft, verify DB sales_order_items names/item_ids stay correct","!":"Verify select2 dropdowns populate and selecting an item autofills description/cost/breakdowns","*":"Verify removing a line works"}]} -->
@extends('_layouts.portal')

@section('title', 'Edit Job Order')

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
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="row">
          <div class="card card-lg">
            <form id="so-form" class="needs-validation" novalidate action="{{ route('portal.job-orders.update', encrypt($order->code)) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="card-body p-3">
                @include('_partials.displays.org-info', ['organization' => $organization])
                <section id="doc-title">
                  <h1 class="text-center">JOB ORDER FORM</h1>
                  <div id="doc-id" class="text-center mb-3">
                    <strong>JO No.
                      <span class="text-muted fs-4"><span> {{ $order->code }} <span></span>
                    </strong>
                  </div>
                </section>
                <div class="row mb-3">
                  <div class="col"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <table class="table">
                        <tbody>
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Project:</td>
                            <td class="col-9 p-1 no-bb">
                              <div class="position-relative">
                                @livewire('masterlist.projects.component.select-input', [
                                  'notDisabled' => true,
                                  'req' => true,
                                  'defaultValue' => $order->project_id
                                  // 'note' =>
                                ])
                                <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                                  <div class="spinner-border" role="status"></div>
                                </div>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Customer:<x-req /></td>
                            <td class="col-9 p-1 no-bb">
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
                            <td class="col-3 trlabel ps-2 no-bb">Date:<x-req /></td>
                            <td class="col-9 p-1 no-bb">
                              <input type="date" class="form-control @error('date') is-invalid @enderror" name="date" required value="{{ date('Y-m-d', strtotime($order->date)) }}">
                              @include('_partials.validation', [
                                'invalid' => 'Enter date',
                              ])
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Reference Code:</td>
                            <td class="col-9 p-1 no-bb">
                              <input type="text"
                                name="code_optional"
                                class="form-control"
                                maxlength="30"
                                pattern="^[A-Za-z0-9 _\\-()]{0,30}$"
                                value="{{ old('code_optional', $order->code_optional) }}"
                                placeholder="Enter reference code" />
                              <small class="text-muted">Up to 30 alphanumeric characters, spaces, underscores, dashes, and parentheses.</small>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Branch Code:</td>
                            <td class="col-9 p-1 no-bb">
                              @include('_partials.displays.org-branch')
                            </td>
                          </tr>
                          <input type="hidden" id="so-status" name="status" value="{{ $order->currentStatus()->name }}">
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
                    <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-bind='click: addLine'><i class="ti ti-code-plus"></i>Add Job Order Item</button>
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
                          <tr valign="top">
                          <td>
                            <select name="item" class="orderservices form-select form-control mt-1"
                              {{-- data-bind='value: item'  --}}
                              data-bind="options: availableItems, optionsText: 'text', optionsValue: 'id', optionsCaption: 'Select Item', value: item"
                              required>
                              <option value="" disabled>Select Item</option>
                            </select>
                            {{-- <input type="text" data-bind='value: item' class="form-control @error('item') is-invalid @enderror" name="item" value="{{ old('item') }}" placeholder="Enter item name.." required> --}}
                            @include('_partials.validation', [
                              'invalid' => 'enter item'
                            ])
                            <input type="hidden" name="itemText" class="itemText" data-bind="value: itemText">
                          </td>
                          <td>
                            <input type="text" data-bind='value: description' class="form-control @error('description') is-invalid @enderror" name="description" value="{{ old('item') }}" placeholder="Enter item description.." required>
                            @include('_partials.validation', [
                              'invalid' => 'enter description',
                            ])
                            <table style="border-collapse: separate">
                              <tbody data-bind="foreach: breakdowns">
                                  <tr>
                                    <td style="padding:0px;">
                                      <input placeholder="description" data-bind='value: brk_desc'
                                      class="form-control form-control-sm d-inline" style="width: 100%" />
                                      @include('_partials.validation', [
                                        'invalid' => 'enter description',
                                      ])
                                    </td>
                                    <td style="padding:0px;">
                                      <input type="text" placeholder="quantity" data-bind='value: brk_qty'
                                      class="form-control form-control-sm d-inline" style="width: 100%"
                                      onkeypress="validateInput(event)"/>
                                      @include('_partials.validation', [
                                        'invalid' => 'enter quantity',
                                      ])
                                    </td>
                                    <td class="text-center" style="padding:0px;">
                                      <a class="icon" href="javascript:void(0);" data-bind='click: $root.removeBreakline'><i class="ti ti-trash text-danger"></i></a>
                                    </td>
                                  </tr>
                              </tbody>
                            </table>
                        <a href='#' class="addBreakdown" data-bind='click: $root.addBreakline'><small>Add Breakdown</small></a>
                          </td>
                          <td>
                            <input type="number" data-bind='value: quantity, valueUpdate: "afterkeydown"' name="quantity" class="form-control @error('quantity') is-invalid @enderror" placeholder="Quantity" min="1" step="0.1">
                            @include('_partials.validation', [
                              'invalid' => 'enter quantity',
                            ])
                          </td>
                          <td>
                            <div class="input-group">
                              <span class="input-group-text" style="height: 36px; background-color: transparent">
                                {{ getCurrencySymbol() }}
                              </span>
                              <input class="maskedInput form-control display_cost rounded-end" data-bind="value: displayCost, event: { input: updateMaskedNumber }" />
                              <input type="hidden" data-bind='value: unit_cost, valueUpdate: "afterkeydown"' name="unit_cost">
                              @include('_partials.validation', [
                                'invalid' => 'enter unit cost',
                              ])
                            </div>
                          </td>
                          <td>
                            <input type="hidden" data-bind='value: subtotal()'>
                            <h4 class="mt-2 text-end" data-bind='text: formatCurrency(subtotal())' > </h4>
                          </td>
                          <td>
                            <button data-bind='click: $parent.removeLine' class="btn btn-icon btn-ghost-danger" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete">
                              <i class="ti ti-trash icon"></i>
                            </button>
                          </td>
                          </tr>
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
                @include('_partials.signatories.create-page')
              </div>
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
        @include('_partials.form-group-buttons', ['hasKnockout' => true])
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
  {{-- @include('_partials.modals.project-create')
  @include('_partials.modals.customer-create-nullable') --}}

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
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>
  <script src="{{ asset('doi/js/vendors/jquery.repeater.min.js') }}"></script>
  @include('_partials.order-service-items')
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

{{-- NOTE: do NOT call getServiceItems() on this page. Every line populates its own
     options via the per-line availableItems AJAX (options binding). The global jQuery
     filler races with those loads and causes change events that rename existing items. --}}

<script type="text/javascript">
  $(document).ready(function () {
    $('.orderservices').select2({
      // dropdownAutoWidth: true,
      // width: '100%',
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
  self.brk_qty = ko.observable(item ? item.qty : '');
  // .extend({
  //   required: {message:'Quantity Breakdown is required '} ,
  // });

  self.errors = ko.validation.group(self);
}

var ItemLine = function(soItem) {
  var self = this;

  self.id = ko.observable(soItem? soItem.id : '');
  self.item = ko.observable(soItem ? soItem.item : '');
  self.itemText = ko.observable(soItem? soItem.item:'');
  self.availableItems = ko.observableArray([]);
  self.isExistingItem = soItem ? true : false;  // Track if this is existing data
  self.triggerSub = true;
  self.resolvedId = null;      // Authoritative item id once availableItems load resolves
  self.detailsReqSeq = 0;      // Token to discard stale service-details responses
  // Load available items via AJAX
  $.ajax({
    url: route('serviceItems.fetch'),
    success: function(data) {
      self.availableItems(data);
      // Set the 'item' observable to the current value of 'soItem.item', if it exists in 'availableItems'
      var item = ko.utils.arrayFirst(self.availableItems(), function(item) {
        return soItem ? item.id === soItem.item_id : false;
      });
      if (item) {
        self.triggerSub = false;
        self.item(item.id);
        self.resolvedId = item.id;
        self.triggerSub = true;
      }
    }
  });

  self.item.subscribe(function (serviceItemId) {
    if (serviceItemId && self.triggerSub == true) {
      if (self.isExistingItem && (self.resolvedId === null || serviceItemId == self.resolvedId)) {
        // Existing line still initializing or no real user change: never refetch,
        // otherwise a spurious change event overwrites this line's saved name/cost.
        return;
      }
      var reqSeq = ++self.detailsReqSeq;
      self.resolvedId = serviceItemId;
      $.ajax({
        url: route('service.fetch', serviceItemId),
        method: 'GET',
        dataType: 'json',
        success: function (data) {
          if (reqSeq !== self.detailsReqSeq) return; // a newer selection superseded this response
          self.itemText(data.itemText);
          self.description(data.description);
          self.breakdowns.removeAll();
          // Only update quantity if this is a new item, not when editing existing
          if (!self.isExistingItem) {
            self.quantity(data.quantity);
          }
          self.displayCost(data.amount);
          $('.display_cost').trigger('input');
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
    if(self.triggerSub == false) {
      self.triggerSub = true;
    }
  }, self);

  self.description = ko.observable(soItem? soItem.description:'');
  self.quantity = ko.observable(soItem? soItem.qty:1 );
  self.maskedNumber = ko.observable(soItem? soItem.unit_cost:1);
  self.unit_cost = ko.observable(soItem? soItem.unit_cost:1);
  self.updateMaskedNumber = function (data, event) {
      var inputElement = event.target; // Get the current input element
      var inputValue = inputElement.value.replace(/,/g, '');
      var formattedValue = self.formatNumber(inputValue);

      self.maskedNumber(formattedValue);
      self.unit_cost(inputValue);
  };
  self.formatNumber = function (value) {
      var parts = value.toString().split('.');
      parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      return parts.join('.');
  };
  self.displayCost = ko.computed({
      read: function () {
          return self.formatNumber(self.maskedNumber());
      },
      write: function (value) {
          var cleanedValue = value.replace(/[^\d.]/g, '');
          self.maskedNumber(cleanedValue);
          self.unit_cost(cleanedValue);
      }
  });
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
    var salesorders = @json($order->salesOrderItems);
    //will return constructor of Item Line
    var mappedOrders = $.map(salesorders, function(item) { return new ItemLine(item) });

    self.flashAlert = function (msg, type = 'error') { flashAlert(msg, type) }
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
          // Resolve the item name from the options list so a stale UI value can
          // never persist the wrong name against this line's item_id.
          var opt = ko.utils.arrayFirst(line.availableItems(), function(o) { return o.id == line.item(); });
          return {
            id: line.id(),
            item: opt ? opt.text : line.itemText(),
            description: line.description(),
            quantity: line.quantity(),
            unit_cost: line.unit_cost(),
            subtotal: line.subtotal(),
            breakdowns: brkdowns,
            item_id: line.item()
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
          $('#so-status').val('draft');
          document.getElementById('so-form').dispatchEvent(new Event('submit'));
        }
        else{
          self.flashAlert(uniqueMessages + 'Please check your submission.', 'warning');
        }
      } else {
        self.flashAlert('Invalid, amount should be greater than zero.');
      }
    }

    self.submitForm = function() {
      if(self.grandTotal() > 0){
        if (self.errors().every(function(value) { return value['length'] === 0 })) {
          $('#so-status').val('sent');
          document.getElementById('so-form').dispatchEvent(new Event('submit'));
        }
        else{
          self.flashAlert(`${uniqueMessages},Please check your submission.`, 'warning');
        }
      } else {
        self.flashAlert('Invalid, amount should be greater than zero');
      }
    }

    self.resetForm = function(event){
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = 'Form Reset, Success!'
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
      document.getElementById('so-form').reset()
    }

    self.addLine = function() {
      self.lines.push(new ItemLine())
      setTimeout(function () {
        // Only initialize select2 on selects that don't have it yet; re-initializing
        // existing ones can fire change events that corrupt line state.
        $('.orderservices').not('.select2-hidden-accessible').select2({
          dropdownAutoWidth: true,
          width: '100%',
        });
      }, 100);
    };
    self.removeLine = function(line) {
      if(line.id()){
        document.getElementById('repeater-delete').addEventListener('click', function(){
          $.ajax({
            url: route('portal.orders.removeItem',line.id()),
            type: 'DELETE',
            success: function(result){
              self.lines.remove(line)
            }
          });
        })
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
