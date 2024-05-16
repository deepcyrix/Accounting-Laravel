<?php $__env->startSection('title', 'Edit Sales Order'); ?>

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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="row">
          <div class="card card-lg">
            <form id="so-form" class="needs-validation" novalidate action="<?php echo e(route('deep.sales-orders.update', encrypt($order->code))); ?>" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>
              <div class="card-body p-3">
                <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <section id="doc-title">
                  <h1 class="text-center">SALES ORDER FORM</h1>
                  <div id="doc-id" class="text-center mb-3">
                    <strong>SO No.
                      <span class="text-muted fs-4"><span> <?php echo e($order->code); ?> <span></span>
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
                            <td class="col-3 trlabel no-bb ps-2" style="border:none">Customer:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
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
                            <td class="col-9 p-1 no-bb" style="border:none">
                              <div class="position-relative">
                                <?php echo $__env->make('_partials.forms.fields.customers-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                                  <div class="spinner-border" role="status"></div>
                                </div>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2" style="border:none">Project:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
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
                            <td class="col-9 p-1 no-bb" style="border:none">
                              <div class="position-relative">
                                  <?php echo $__env->make('_partials.forms.fields.projects-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                                  <div class="spinner-border" role="status"></div>
                                </div>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb" style="border:none">Date:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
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
                            <td class="col-9 p-1 no-bb" style="border:none">
                              <input type="date" class="form-control <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="date" required value="<?php echo e(date('Y-m-d')); ?>">
                              <!-- <input type="text" name="date" id="" class="form-control"> -->
                              <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="invalid-feedback">
                                  <strong><?php echo e($message); ?></strong>
                                </span>
                              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </td>
                          </tr>
                          <input type="hidden" id="so-status" name="status" value="<?php echo e($order->currentStatus()->name); ?>">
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
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('order-component',['orderId' => $order->id]);

$__html = app('livewire')->mount($__name, $__params, 'lw-2634782760-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                  </div>
                </div>
              <?php echo $__env->make('_partials.signatories.create-page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        
        <?php echo $__env->make('_partials.form-group-buttons', ['hasKnockout' => false], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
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
  <?php echo $__env->make('_partials.modals.customer-project-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.amount-masking-repeater-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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

<script>
  $('#draft-btn').click(function() {
    $('#so-status').val('draft');
    document.getElementById('so-form').dispatchEvent(new Event('submit'));
  });
  $('#submit-btn').click(function() {
    $('#so-status').val('draft');
    document.getElementById('so-form').dispatchEvent(new Event('submit'));
  });
  $('#reset-btn').click(function() {
    toastr.success('Form Reset!', 'Success!', { "progressBar": true });
    document.getElementById('so-form').reset()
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
  self.maskedNumber = ko.observable(soItem? soItem.unit_cost:1);
  self.unit_cost = ko.observable(soItem? soItem.unit_cost:1);
  self.subtotal = ko.pureComputed( function () {
    return self.quantity() * self.unit_cost();
  }, self);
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
          toastr.warning(uniqueMessages,'Please check your submission.', { "progressBar": true, positionClass: 'toast-top-center' });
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
     $('#alert-con').append(errorToast);       }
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
          toastr.warning(uniqueMessages,'Please check your submission.', { "progressBar": true, positionClass: 'toast-top-center' });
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
     $('#alert-con').append(errorToast);       }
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
              url: route('deep.orders.removeItem',line.id()),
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/inflows/sales-orders/edit.blade.php ENDPATH**/ ?>