<?php $__env->startSection('title', 'New Progress Billing Invoice'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/badge.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/forms/ckeditor4.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-9">
      <div class="row invoice-add">
        <!-- Invoice Add-->
        <div class="card invoice-preview-card">
          <form  class="needs-validation source-item py-sm-1" novalidate id="invoice-form" action="<?php echo e(route('deep.progress-billing-invoices.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="card-body">
              <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <div class="row">
                <div class="col-md-6">
                  <div class="col-auto mb-sm-0">
                    <h4>Invoice To: </h4>
                      </div>
                  <div class="col-md-8">
                    
                    
                    
                    
                    <?php echo $__env->make('_partials.forms.fields.customers-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
                        <input type="date" name="inv_date" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" />
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Due Date:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="w-100">
                        <input type="date" name="due_date" value="<?php echo e(date( 'Y-m-d', strtotime( '+5 days' ) )); ?>" class="form-control" />
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Project:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="row">
                        <div class="col-12" id="project-dd">
                          <select id="project-select" class="projectselect col-" name="project_id" required>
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
                      </div>
                      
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
                      <th style="background: #fff; color: #206bc4;">Subtotal</th>
                      
                      <th class="text-center" style="background: #fff; color: #206bc4;" width='10%'>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="body-lines" data-bind='foreach: lines'>
                    <td>
                      <input type="text" data-bind='value: item' class="form-control <?php $__errorArgs = ['item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('item')); ?>" placeholder="Enter item name.." required>
                      <?php $__errorArgs = ['item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="invalid-feedback" role="alert">
                          <strong><?php echo e($message); ?></strong>
                        </span>
                      <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                      
                      <table>
                        <tbody>
                          <tr>
                            <td>
                              <select name="vat_type" id="vat_type" class="form-control mt-1" data-bind="value: vat_type">
                                
                                <option value="VATable" selected>VAT Sales</option>
                              </select>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </td>
                    <td>
                      <input type="text" data-bind='value: description' class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('item')); ?>" placeholder="Enter item description.." required>
                      <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="invalid-feedback" role="alert">
                          <strong><?php echo e($message); ?></strong>
                        </span>
                      <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                                <a class="icon" href="javascript:void(0);" data-bind='click: $root.removeBreakline'><i class="ti ti-trash text-decoration-none text-danger"></i></a>
                              </td>
                            </tr>
                        </tbody>
                    </table>
                    <a href='#' data-bind='click: $root.addBreakline'>Add Breakdown</a>
                    </td>
                    <td>
                      <div class="input-icon">
                        <span class="input-icon-addon" style="width:10px">
                          &#8369;
                        </span>
                        <input type="number" data-bind='value: $root.projectAmt()' class="form-control money-format" pattern="^\$\d{1,3}(,\d{3})*(\.\d+)?$" data-type='currency' placeholder="Project Amount" value="0.00" step="0.01" readonly>
                      </div>

                      

                      
                    </td>
                    <td>
                      <select id="termSelect" class="form-control termSelect" data-bind='value: percentage, valueUpdate: "afterkeydown"' readonly>
                        <!-- dynamic elements -->
                        <option value="" disabled selected>Select %</option>
                      </select>
                      
                      
                    </td>
                    <td>
                      <div class="input-icon">
                        <span class="input-icon-addon" style="width:10px">
                          &#8369;
                        </span>
                        <input type="text" data-bind='value: unit_cost, valueUpdate: "afterkeydown"' data-type='currency' class="form-control money-format unitcost" placeholder="Unit Cost" value="0.00" step="0.01" readonly>
                        
                      </div>
                      <i id="vat-sales-info"><small><i class="ti ti-info-circle"></i> ExVAT.</small></i>
                    </td>
                    
                      <input type="hidden" data-bind='value: subtotal()'>
                      
                    <td class="text-center">
                      <a class="me-1 icon" href="javascript:void(0);" data-bind='click: $parent.removeLine'><i class="ti ti-trash text-decoration-none text-danger"></i></a>
                    </td>
                  </tbody>
                </table>
              </div>
              <div class="row">
                <div class="col-12">
                  
                </div>
              </div>
              <hr class="my-2 mx-n4" />
              <div class="row py-sm-3">
                <div class="col-md-6 mb-md-0 mb-1">
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Public Notes:</label>
                    <textarea class="editor form-control border-0" name="public_notes" id="public-notes-editor" placeholder="Invoice Public Notes"><?php echo e($invoice->public_notes); ?></textarea>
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

                    

                    <hr class="mb-3 mt-3" />
                    <div class="d-flex justify-content-between">
                      <input type="hidden" name="totalDue" data-bind='value: grandTotal()' required>
                      <span class="w-px-100"><strong>Balance</strong></span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandTotal())'></span>
                    </div>
                  </div>
                </div>
              </div>
              <?php echo $__env->make('_partials.signatories.create-page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
          </form>
        </div>
        <div class="card mt-3">
          <div class="card-body">
            <div id="private-notes" class="row no-print">
              <div class="col-12">
                <div class="mb-2">
                  <label for="private_notes" class="form-label fw-semibold">Private Notes:</label>
                  <textarea class="form-control" form="invoice-form" name="private_notes" rows="2" id="private-notes" placeholder="Invoice private notes..."><?php echo e($invoice->private_notes); ?></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
    <div class="col-3">
      <?php echo $__env->make('_partials.form-group-buttons', ['hasKnockout' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
</div>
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
  <?php echo $__env->make('_partials.modals.customer-create-nullable', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.project-create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>
  <script src="<?php echo e(asset('doi/js/vendors/editor/ckeditor4-full/ckeditor.js')); ?>"></script>
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
  <?php echo $__env->make('_partials.modals.customer-project-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.term-amount-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.create-page-js', [
  'module' => 'progress-billing-invoices'
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.fields.basic-ckeditor', ['field_id' => 'public-notes-editor'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php echo $__env->make('_partials.jshelpers.currency-format-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
  var taxcodes = <?php echo json_encode($taxcodes, 15, 512) ?>;

  var ItemTotal = function() {
    var self = this;
    self.projectAmt = ko.observable(0);
    var inv_items = <?php echo json_encode($invoice->invoiceItems, 15, 512) ?>;
    var inv_downs = <?php echo json_encode($invoice->downpayments, 15, 512) ?>;
    var mappedLine = $.map(inv_items, function(item) { return new ItemLine(self,item) });
    var mappedDown = $.map(inv_downs, function(item) { return new DownLine(self,item) });
    var taxcodes = <?php echo json_encode($taxcodes, 15, 512) ?>;
    self.taxcodesx = ko.observableArray(taxcodes);
    self.invItems = ko.observable();
    self.invStatus = ko.observable();
    self.invDowns = ko.observable();
    self.approver = ko.observable();
    self.atcPercent = ko.observable(<?php echo e($invoice->tax_code_id); ?>);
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
      // var rtn = self.grandSubtotal() * 0.12;
      // return rtn.toFixed(2);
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
                $('input[name="customer_id"]').val(<?php echo e($invoice->customer_id); ?>);
                $('input[name="project_id"]').val(<?php echo e($invoice->project_id); ?>);
                $("#invoice-form")[0].submit();
              } else if (result.dismiss === "cancel") {
              }
            });
          }
          else {
            toastr.warning(uniqueMessages,'Please check your submission.', { "progressBar": true, positionClass: 'toast-top-center' });
          }
        } else {
          toastr.warning('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
        }
      }

      self.submitForm = function() {
        var errorMessages = self.errors().map(function(error) {
          return error['messages'];
        });
        var uniqueMessages = [...new Set(errorMessages.flat())];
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
                $("#invoice-form")[0].submit();
              } else if (result.dismiss === "cancel") {
              }
            });
          }
          else {
            toastr.warning(uniqueMessages,'Please check your submission.', { "progressBar": true, positionClass: 'toast-top-center' });
          }
        } else {
          toastr.warning('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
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
      self.clearSelection = function() {
        // Check if the selected option is the default caption
        if (self.atcPercent() === 0) {
          // Clear the selection
          self.atcPercent(null);
        }
      };
  };

  ko.applyBindings(new ItemTotal());
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/inflows/progress-billing-invoices/duplicate.blade.php ENDPATH**/ ?>