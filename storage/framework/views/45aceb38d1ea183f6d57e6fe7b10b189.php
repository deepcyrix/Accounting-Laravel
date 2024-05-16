<?php $__env->startSection('title', 'Edit Job Order'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/plugins/sweetalert2.min.css')); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<?php echo $__env->make('_partials.solarform-style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="row">
          <div class="card card-lg">
            <form id="so-form" class="needs-validation" novalidate action="<?php echo e(route('portal.job-orders.update', encrypt($order->code))); ?>" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>
              <div class="card-body p-3">
                <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <section id="doc-title">
                  <h1 class="text-center">JOB ORDER FORM</h1>
                  <div id="doc-id" class="text-center mb-3">
                    <strong>JO No.
                      <span class="text-muted fs-4"><span> <?php echo e($order->code); ?> <span></span>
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
                                  <?php echo $__env->make('_partials.forms.fields.projects-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                                  <div class="spinner-border" role="status"></div>
                                </div>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Customer:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></td>
                            <td class="col-9 p-1 no-bb">
                              <div class="position-relative">
                                <?php echo $__env->make('_partials.forms.fields.customers-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                                  <div class="spinner-border" role="status"></div>
                                </div>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Date:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></td>
                            <td class="col-9 p-1 no-bb">
                              <input type="date" class="form-control <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="date" required value="<?php echo e(date('Y-m-d', strtotime($order->date))); ?>">
                              <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'Enter date',
                              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <input type="hidden" id="so-status" name="status" value="<?php echo e($order->currentStatus()->name); ?>">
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
                          <td>
                            <select name="item" class="orderservices form-select form-control mt-1" data-bind='value: item' required>
                              <option value="" disabled>Select Item</option>
                            </select>
                            
                            <?php echo $__env->make('_partials.validation', [
                              'invalid' => 'enter item'
                            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <input type="hidden" name="itemText" class="itemText" data-bind="value: itemText">
                          </td>
                          <td>
                            <input type="text" data-bind='value: description' class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="description" value="<?php echo e(old('item')); ?>" placeholder="Enter item description.." required>
                            <?php echo $__env->make('_partials.validation', [
                              'invalid' => 'enter description',
                            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <table style="border-collapse: separate">
                              <tbody data-bind="foreach: breakdowns">
                                  <tr>
                                    <td style="padding:0px;">
                                      <input placeholder="description" data-bind='value: brk_desc'
                                      class="form-control form-control-sm d-inline" style="width: 100%" />
                                      <?php echo $__env->make('_partials.validation', [
                                        'invalid' => 'enter description',
                                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </td>
                                    <td style="padding:0px;">
                                      <input type="text" placeholder="quantity" data-bind='value: brk_qty'
                                      class="form-control form-control-sm d-inline" style="width: 100%"
                                      onkeypress="validateInput(event)" required/>
                                      <?php echo $__env->make('_partials.validation', [
                                        'invalid' => 'enter quantity',
                                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
                            <input type="number" data-bind='value: quantity, valueUpdate: "afterkeydown"' name="quantity" class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Quantity" min="1" step="0.1">
                            <?php echo $__env->make('_partials.validation', [
                              'invalid' => 'enter quantity',
                            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          </td>
                          <td>
                            <div class="input-group">
                              <span class="input-group-text" style="height: 36px; background-color: transparent">
                                <?php echo e(getCurrencySymbol()); ?>

                              </span>
                              <input class="maskedInput form-control display_cost rounded-end" data-bind="value: displayCost, event: { input: updateMaskedNumber }" />
                              <input type="hidden" data-bind='value: unit_cost, valueUpdate: "afterkeydown"' name="unit_cost">
                              <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'enter unit cost',
                              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
                <?php echo $__env->make('_partials.signatories.create-page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
          <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <?php echo $__env->make('_partials.form-group-buttons', ['hasKnockout' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
  <?php echo $__env->make('_partials.modals.repeater-delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.confirm', [
    'modalId' => 'modal-remove-repeater-item',
    'modalTitle' => 'You are about to remove this signatory',
    'subline' => 'Are you sure you want to remove this item?',
    'submitBtnId' => 'remove-signatory',
    'submitBtnLabel' => 'Remove Signatory',
    'center' => false
  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.confirm', [
    'modalId' => 'modal-confirm',
    'modalTitle' => 'Your changes are not yet saved',
    'subline' => 'Are you sure you want to exit without saving your changes?',
    'submitBtnId' => 'exit-nosave',
    'submitBtnLabel' => 'Exit without saving',
    'center' => true
  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.project-create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.customer-create-nullable', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
  <?php echo $__env->make('_partials.order-service-items', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.project-create-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.customer-project-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.edit-page-js', [
  'module' => 'sales-orders',
  'entry' => $order->id,
  'modelClass' => get_class($order)
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php echo $__env->make('_partials.jshelpers.currency-format-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  $(document).ready(function () {
    $('.orderservices').select2({
      dropdownAutoWidth: true,
      width: '100%',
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
  self.brk_qty = ko.observable(item ? item.qty : '').extend({
    required: {message:'Quantity Breakdown is required '} ,
  });

  self.errors = ko.validation.group(self);
}

var ItemLine = function(soItem) {
  var self = this;

  self.id = ko.observable(soItem? soItem.id : '');
  self.item = ko.observable(soItem ? soItem.item : '');
  self.itemText = ko.observable(soItem? soItem.item:'');
  self.availableItems = ko.observableArray([]);
  self.triggerSub = true;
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
        self.triggerSub = true;
      }
    }
  });

  self.item.subscribe(function (serviceItemId) {
    if (serviceItemId && self.triggerSub == true) {
      $.ajax({
        url: route('service.fetch', serviceItemId),
        method: 'GET',
        dataType: 'json',
        success: function (data) {
          self.itemText(data.itemText);
          self.description(data.description);
          self.breakdowns.removeAll();
          self.quantity(data.quantity);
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
      self.triggerSub == true;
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
    var salesorders = <?php echo json_encode($order->salesOrderItems, 15, 512) ?>;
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
          return {
            id: line.id(),
            item: line.itemText(),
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
        $('.orderservices').select2({
          dropdownAutoWidth: true,
          width: '100%',
        });
      }, 100);
      getServiceItems();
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/job-orders/edit.blade.php ENDPATH**/ ?>