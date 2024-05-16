<?php $__env->startSection('title', 'New Sales Invoice'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/badge.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">

<style>
  #fr-logo{
    display: none;
  }
</style>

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
  .alert-container .alert{
    width: 100%;
  }
  .ck-editor__main .ck-editor__editable{
    height: 200px;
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
          <form class="needs-validation source-item py-sm-1" novalidate id="invoice-form" action="<?php echo e(route('portal.sales-invoices.store')); ?>" method="POST" enctype="multipart/form-data">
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
                        <input type="date" name="inv_date" class="form-control" value="<?php echo e(old('inv_date') ?? date('Y-m-d')); ?>" required/>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'Enter invoice date',
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Due Date:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <div class="w-100">
                        <input type="date" name="due_date" value="<?php echo e(old('due_date') ?? date( 'Y-m-d', strtotime( '+5 days' ) )); ?>" class="form-control" required />
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'Enter due date',
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </dd>
                    <dt class="col-sm-6 mb-2 mb-sm-0 text-md-end">
                      <span class="fw-normal">Project:</span>
                    </dt>
                    <dd class="col-sm-6 d-flex justify-content-md-end">
                      <?php echo $__env->make('_partials.forms.fields.projects-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
                      <th style="background: #fff; color: #206bc4;">Quantity</th>
                      <th style="background: #fff; color: #206bc4;">Amount</th>
                      <th style="background: #fff; color: #206bc4;" class="text-end">Subtotal</th>
                      <th class="text-center" style="background: #fff; color: #206bc4;" width='10%'>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="body-lines" data-bind="foreach: lines">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
                    <td>
                      <select name="item" class="productselect form-select form-control mt-1" data-bind="value: item" required>
                        <option value="" selected disabled>Select Item</option>
                      </select>
                      <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'Select Item'
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <input type="hidden" name="itemText" class="itemText" data-bind="value: itemText">
                      <select name="vat_type" id="vat_type" class="form-control mt-1" data-bind="value: vat_type" required data-cy="vat_type">
                        <option value="" selected disabled>Select VAT Type</option>
                        <option value="VATable">VAT Sales</option>
                        <option value="VAT Zero_Rated">Zero Rated</option>
                        <option value="VAT Exempt">VAT Exempt</option>
                      </select>
                      <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'Select VAT Type'
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </td>
                    <td>
                      <input type="text" name="description" data-bind='value: description' data-cy="description" class="description form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('description')); ?>" placeholder="Enter item description.." required>
                      <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'enter description'
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <table>
                        <tbody data-bind="foreach: breakdowns">
                            <tr>
                              <td>
                                <input placeholder="description" data-bind='value: brk_desc' data-cy="brk_desc"
                                class="form-control form-control-sm d-inline" style="width: 100%" required/>
                                <?php echo $__env->make('_partials.validation', [
                                  'invalid' => 'enter description',
                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                              <td>
                                <input type="text" placeholder="quantity" data-bind='value: brk_qty' data-cy="brk_qty"
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                onkeypress="validateInput(event)" required/>
                                <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'enter quantity',
                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                              <td class="text-center">
                                <a class="icon" href="javascript:void(0);" data-bind='click: $root.removeBreakline'><i class="ti ti-trash text-danger"></i></a>
                              </td>
                            </tr>
                        </tbody>
                    </table>
                    <a href='#' class="addBreakdown" data-bind='click: $root.addBreakline'><small>Add Breakdown</small></a>
                    </td>
                    <td>
                      <input type="number" data-cy="quantity" data-bind='value: quantity, valueUpdate: "afterkeydown"' class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" style="width:60px;" placeholder="Quantity" min="1" step="0.1">
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'Enter quantity'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </td>
                    <td>
                      <div class="input-group">
                        <span class="input-group-text" style="height: 36px; background-color: transparent;">
                          <?php echo e(getCurrencySymbol()); ?>

                        </span>
                        <input class="form-control display_cost input-right-radius" data-bind="textInput: displayCost, event: { input: updateMaskedNumber }" />
                        <input type="hidden" data-bind='value: unit_cost, valueUpdate: "afterkeydown"' name="unit_cost">
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'Enter Amount'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                      <i id="vat-sales-info"><small><i class="ti ti-info-circle"></i> If VAT type is VAT Sales, include tax on amount.</small></i>
                    </td>
                    <td>
                      <input type="hidden" data-bind='value: subtotal()'>
                      <h4 class="mt-2 text-end" data-bind='text: formatCurrency(subtotal())' > </h4>
                    </td>
                    <td class="text-center">
                      <a class="me-1 icon" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" href="javascript:void(0);" data-bind='click: $parent.removeLine'><i class="ti ti-trash text-danger"></i></a>
                    </td>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('list product-items')): ?>
                    <td>
                      <input type="text" name="item" data-bind="value: item" class="form-control" placeholder="Enter item name.." required data-cy="item">
                      <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'enter item'
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <div>
                        <select name="vat_type" id="vat_type" class="form-control mt-1" data-bind="value: vat_type" required data-cy="vat_type">
                          <option value="" selected disabled>Select VAT Type</option>
                          <option value="VATable">VAT Sales</option>
                          <option value="VAT Zero_Rated">Zero Rated</option>
                          <option value="VAT Exempt">VAT Exempt</option>
                        </select>
                        <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'select VAT type'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </td>
                    <td>
                      <input type="text" name="description" data-cy="description" data-bind='value: description' class="description form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('description')); ?>" placeholder="Enter item description.." required>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'enter description'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <table>
                        <tbody data-bind="foreach: breakdowns">
                            <tr>
                              <td>
                                <input placeholder="description" data-bind='value: brk_desc' class="form-control form-control-sm d-inline" style="width: 100%" data-cy="brk_desc" required/>
                                <?php echo $__env->make('_partials.validation', [
                                  'invalid' => 'enter description'
                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                              <td>
                                <input type="text" placeholder="quantity" data-bind='value: brk_qty'
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                onkeypress="validateInput(event)" data-cy="brk_qty" required/>
                                <?php echo $__env->make('_partials.validation', [
                                  'invalid' => 'enter quantity'
                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                              <td class="text-center">
                                <a class="icon" href="javascript:void(0);" data-bind='click: $root.removeBreakline'><i class="ti ti-trash text-danger"></i></a>
                              </td>
                            </tr>
                        </tbody>
                    </table>
                    <a href='#' data-bind='click: $root.addBreakline' data-cy="add-breakdown-btn">Add Breakdown</a>
                    </td>
                    <td>
                      <input type="number" data-bind='value: quantity, valueUpdate: "afterkeydown"' data-cy="quantity" class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" style="width:60px;" placeholder="Quantity" min="1" step="0.1">
                      <?php echo $__env->make('_partials.validation', [
                        'invalid' => 'enter quantity'
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </td>
                    <td>
                      <div class="input-group">
                        <span class="input-group-text" style="height: 36px; background-color: transparent;">
                          <?php echo e(getCurrencySymbol()); ?>

                        </span>
                        <input class="maskedInput form-control display_cost input-right-radius" data-bind="textInput: displayCost, event: { input: updateMaskedNumber }" data-cy="amount"/>
                        <input type="hidden" data-bind='value: unit_cost, valueUpdate: "afterkeydown"' name="unit_cost">
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'enter amount'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                      <i id="vat-sales-info"><small><i class="ti ti-info-circle"></i> If VAT type is VAT Sales, include tax on amount.</small></i>
                    </td>
                    <td>
                      <input type="hidden" data-bind='value: subtotal()'>
                      <h4 class="mt-2 text-end" data-bind='text: formatCurrency(subtotal())' data-cy="sub_total" > </h4>
                    </td>
                    <td class="text-center">
                      <a class="me-1 icon" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-bind='click: $parent.removeLine' data-cy="item-remove-btn"><i class="ti ti-trash text-danger" ></i></a>
                    </td>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
              <div class="row">
                <div class="col-12">
                  <button type="button" class="btn btn-primary me-1" data-bind='click: addLine' data-cy="add-item-btn">Add Item</button>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
                  <a href="<?php echo e(route('portal.master-lists.product-items')); ?>" target="_blank">
                    <i class="ti ti-external-link"></i> Manage Product Items
                  </a>
                  <?php endif; ?>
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
                      <input type="hidden" name="invStatus" data-bind='value: invStatus'>
                      <input type="hidden" name="invLines" data-bind='value: invItems' required>
                      <input type="hidden" name="subtotal" id="subtotal" data-bind='value: grandSubtotal()' required>
                      <span class="w-px-100">Subtotal Amount</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandSubtotal())'></span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                      <input type="hidden" name="invDiscount" data-bind='value: invDiscount'>
                      <span class="me-2">Discount</span>
                      <div class="input-group w-50">
                        <input type="text" id="discount-amt" name="discountAmt" class="form-control" aria-label="Discount input" data-bind='textInput: discountAmt, event: { input: updateDiscountAmt }'>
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
                    </div>
                    <hr class="mb-3 mt-3" />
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
                      <input type="hidden" name="subtotalSales" id="subtotalSales" data-bind='value: subtotalSales()' data-cy="subtotal">
                      <span class="w-px-100">Subtotal Sales</span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(subtotalSales())' ></span>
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
                      <select name="tax_code_id" class="atcselect form-select form-control"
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
                    <hr class="mb-3 mt-3" />
                    <div class="d-flex justify-content-between">
                      <input type="hidden" name="totalDue" data-bind='value: grandTotal()' required>
                      <input type="hidden" name="total_lewt" data-bind='value: amtDueTotal()' required>
                      <span class="w-px-100"><strong>Total Amount Due For Withholding Tax Agent</strong></span>
                      <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(amtDueTotal())'></span>
                    </div>
                  </div>
                </div>
              </div>
              <?php echo $__env->make('_partials.signatories.create-page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
          </form>
        </div>
        <?php echo $__env->make('_partials.forms.fields.private-notes', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
    <div class="col-3">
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
  <?php echo $__env->make('_partials.modals.repeater-delete', [
    'msg' => 'This could be undone. But adding atleast 1 breakdown entry is required.'
  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>

<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
  <?php echo $__env->make('_partials.product-items', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>
  <?php echo $__env->make('_partials.modals.customer-project-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.create-page-js', [
  'module' => 'sales-invoices'
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
<?php echo $__env->make('_partials.jshelpers.currency-format-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  $(".atcselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select ATC"
  });
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
  $(document).ready(function () {
    $('.productselect').select2({
      dropdownAutoWidth: true,
      width: '100%',
    });
  });
  <?php endif; ?>
</script>
<script type="text/javascript">
  $(document).ready(function() {
    $('#invoice-form').submit(function(e) {
      var isValid = true;

      // Loop through each required input field
      $(this).find('input[required]').each(function() {
        if ($(this).val() === '') {
          isValid = false;
          return false; // Exit the loop early if a required field is empty
        }
      });

      if (!isValid) {
        e.preventDefault(); // Prevent form submission if any required field is empty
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

var ItemBreakdown = function(brk){
  var self = this;
  self.brk_desc = ko.observable(brk ? brk.brk_desc : undefined).extend({ required: {message: 'Description Breakdown is required '} });
  self.brk_qty = ko.observable(brk ? brk.brk_qty : undefined).extend({
    required: {message:'Quantity Breakdown is required '},
  });

  self.errors = ko.validation.group(self);
}

var DownLine = function(){
  var self = this;
  self.dwn_desc = ko.observable();
  self.dwn_percent = ko.observable(parseFloat(0));
  self.dwn_amt = ko.observable(parseFloat(0));
}

var ItemLine = function(rootViewModel, line) {
  var self = this;
  self.formatNumber = function (value) {
      var parts = value.toString().split('.');
      parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      return parts.join('.');
  };
  var nLine = {
    item : line ? line.item : '',
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
    itemId : line ? line.itemId : '',
    <?php endif; ?>
    description: line ? line.description : '',
    quantity: line ? line.quantity : 1,
    unit_cost: line ? line.unit_cost : 1.0,
    displayCost: line ? self.formatNumber(line.unit_cost) : 1.0,
  };

  if(line) {
    if(line.breakdowns instanceof Array && line.breakdowns.length > 0) {
      var lineBrk = line.breakdowns.map((brk) => {return new ItemBreakdown(brk)})
    }
  } else {
    var lineBrk = undefined;
  }

  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
  self.item = ko.observable(nLine.itemId).extend({
    required: { message:' Item Name is required '} ,
  });
  <?php endif; ?>
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('list product-items')): ?>
  self.item = ko.observable(nLine.item).extend({
    required: {message:'Item Name is required '} ,
  });
  <?php endif; ?>
  self.item.triggerSub = true;

  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
  self.itemText = ko.observable(nLine.item);
  self.itemId = ko.observable(nLine.itemId);

  self.item.subscribe(function (productItemId) {
    if (productItemId && self.item.triggerSub == true) {
      $.ajax({
        url: route('product.fetch', productItemId),
        method: 'GET',
        dataType: 'json',
        success: function (data) {
          self.itemId(data.itemId);
          self.itemText(data.itemText);
          self.description(data.description);
          self.vat_type(data.vat_type);
          self.quantity(data.quantity);
          self.displayCost(data.amount);
          $('.display_cost').trigger('input');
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
  <?php endif; ?>

  self.description = ko.observable(nLine.description).extend({
    required: {message:'Item Description is required '} ,
  });
  self.quantity = ko.observable(nLine.quantity);
  self.unit_cost = ko.observable(nLine.unit_cost);
  self.displayCost = ko.observable(nLine.displayCost);
  self.updateMaskedNumber = function (data, event) {
      var inputElement = event.target; // Get the current input element
      var inputValue = inputElement.value.replace(/[^\d.]/g, '');
      var formattedValue = self.formatNumber(inputValue);

      self.displayCost(formattedValue);
      self.unit_cost(inputValue);
  };

  self.subtotal = ko.pureComputed(function() {
    val = self.quantity() * self.unit_cost();
    if(isNaN(val)){
      val = 0;
    }
    return val;
  });
  self.breakdowns = ko.observableArray(lineBrk);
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
  function discountedValue(rtn){
    const dscntType = rootViewModel.discountType();
    let vamt = parseFloat(rootViewModel.discountAmt()) || 0;
    let discountedValue = 0;

    if (dscntType === 'percent') {
      vamt = Math.min(100, Math.max(0, vamt));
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

  self.vat_type = ko.observable(line ? line.vat_type : undefined);
  self.vatableTotal = ko.computed(function(){
      var rtn = 0;
      if(self.vat_type() == 'VATable'){
        rtn = self.unit_cost() * self.quantity();
        rtn = discountedValue(rtn);
        rtn = rtn * (100/112);
      }
      return rtn;
  });
  //No VAT Breakdown & Discount
  self.vatableTotalNot = ko.computed(function(){
      var rtn = 0;
      if(self.vat_type() == 'VATable'){
        rtn = self.unit_cost() * self.quantity();
      }
      return rtn;
  });
  self.vatExempt = ko.computed(function() {
    var rtn = 0;
    if(self.vat_type() == 'VAT Exempt'){
      rtn = self.unit_cost() * self.quantity();
    }
    rtn = discountedValue(rtn);
    return rtn;
  });

  self.zeroRated = ko.computed(function() {
    var rtn = 0;
    if(self.vat_type() == 'VAT Zero_Rated'){
      rtn = self.unit_cost() * self.quantity();
    }
    rtn = discountedValue(rtn);
    return rtn;
  });

  //No Discount
  self.zeroRatedNot = ko.computed(function() {
    var rtn = 0;
    if(self.vat_type() == 'VAT Zero_Rated'){
      rtn = self.unit_cost() * self.quantity();
    }
    return rtn;
  });

  self.vatTotal = ko.computed(function() {
      var rtn = 0;
      if(self.vat_type() == 'VATable'){
        rtn = self.unit_cost() * self.quantity();
      }
      rtn = discountedValue(rtn);
      if(self.vat_type() == 'VATable'){
        rtn = rtn * (12/112);
      }
      return rtn;
    });
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
  if(nLine.itemId) {
    getProductItems(1, 1, () => {
      self.item.triggerSub = false;
      self.item(nLine.itemId);
      self.breakdowns(lineBrk);
      self.item.triggerSub = true;
    })
  }
  <?php endif; ?>
};
var taxcodes = <?php echo json_encode($taxcodes, 15, 512) ?>;

var ItemTotal = function(items) {
  var self = this;

  self.flashAlert = function (msg, type = 'error') { flashAlert(msg, type) };
  self.flashAlertZero = function () { flashAlert('Invalid, amount should be greater than zero.') };
  self.invItems = ko.observable();
  self.invStatus = ko.observable();
  self.atcPercent = ko.observable(<?php echo e(old('tax_code_id')); ?>);
  self.downlines = ko.observableArray([new DownLine()]);
  self.grandSubtotal = ko.pureComputed(function() {
        var total = 0;
        $.each(self.lines(), function() { total += this.subtotal() });
        var dataToSave = $.map(self.lines(), function(line) {
          var brkdowns = $.map(line.breakdowns(), function(brkline) {
            return { brk_desc: brkline.brk_desc(), brk_qty: brkline.brk_qty() }
          });
          return {
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
            itemId: line.itemId(),
            item: line.itemText(),
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('list product-items')): ?>
            item: line.item(),
            <?php endif; ?>
            description: line.description(),
            quantity: line.quantity(),
            unit_cost: line.unit_cost(),
            subtotal: line.subtotal(),
            vat_type: line.vat_type(),
            breakdowns: brkdowns,
            item_id: line.item(),
          }
        });
        self.invItems(JSON.stringify(dataToSave));
        if(isNaN(total)){
          total = 0;
        }
        return total;
    });
  var discountAmount = parseFloat('<?php echo e(old("discountAmt", 0)); ?>');
  self.discountAmt = ko.observable(discountAmount);
  self.discountType = ko.observable('<?php echo e(old("discountType") ?? "percent"); ?>');

  if(items instanceof Array) {
    var itemLine = items.map((item) => {return new ItemLine(self, item) })
  } else {
    var itemLine = [new ItemLine(self)];
  }
  self.lines = ko.observableArray(itemLine);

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
        const discountedValue = (vamt > 0 && vamt <= 100) ? (vamt / 100) * grandSubtotal.toFixed(2) : 0;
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
    if(atc){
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
    if(isNaN(rtn)){
      rtn = 0;
    }
    return rtn.toFixed(2);
  });

  self.amtDueTotal = ko.pureComputed(function() {
    var total = 0;
    $.each(self.downlines(), function() {
      total += parseFloat(this.dwn_amt());
    });
    if(total > 0){
      var rtn = parseFloat(self.grandTotal()) - parseFloat(total);
      return rtn.toFixed(2);
    } else {
      return self.grandTotal() - parseFloat(self.lessEwt());
    }
  });

  self.percentTotal = ko.pureComputed(function() {
    var total = 0;
    $.each(self.downlines(), function() {
      total += parseFloat(this.dwn_percent());
    });
    return total;
  });

  self.addDownline = function() {
    if(self.percentTotal() >= 100){
      self.flashAlert('Total percent should not be greater than 100%', 'warning');
    } else {
      self.downlines.push(new DownLine())
    }
  };

  self.removeDownline = function(downline) {
    $.each(self.downlines(), function() { self.downlines.remove(downline) })
  };

  self.addBreakline = function(line) {
    line.breakdowns.push(new ItemBreakdown())
  };

  self.removeBreakline = function(breakline) {
    $.each(self.lines(), function() { this.breakdowns.remove(breakline) })
  };

  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
  getProductItems();
  self.addLine = function() {
    self.lines.push(new ItemLine(self));
    setTimeout(function () {
      $('.productselect').select2({
        dropdownAutoWidth: true,
        width: '100%',
      });
    }, 100);
    getProductItems();
  };
  <?php endif; ?>
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('list product-items')): ?>
  self.addLine = function() {
    self.lines.push(new ItemLine(self))
  };
  <?php endif; ?>

  self.removeLine = function(line) {
    document.getElementById('repeater-delete').addEventListener('click', function(){
      self.lines.remove(line)
    })
  };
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
            var downs = $.map(self.downlines(), function(down) {
              return {
                dwn_desc: down.dwn_desc(),
                dwn_percent: down.dwn_percent(),
                dwn_amt: down.dwn_amt(),
              }
            });
            self.invStatus('draft');
            document.getElementById('invoice-form').dispatchEvent(new Event('submit'));
        } else {
          self.flashAlert(`${uniqueMessages}, Please check your submission.`, 'warning');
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
          var downs = $.map(self.downlines(), function(down) {
            return {
              dwn_desc: down.dwn_desc(),
              dwn_percent: down.dwn_percent(),
              dwn_amt: down.dwn_amt(),
            }
          });
          self.invStatus('sent');
          document.getElementById('invoice-form').dispatchEvent(new Event('submit'));
        } else {
          self.flashAlert(`${uniqueMessages}, Please check your submission.`);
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
      document.getElementById('invoice-form').reset();
    }

    self.clearSelection = function() {
      // Check if the selected option is the default caption
      if (self.atcPercent() === 0) {
        // Clear the selection
        self.atcPercent(null);
      }
    };


};


<?php if(old('invLines')): ?>
var items = <?php echo json_encode(old('invLines'), 15, 512) ?>

ko.applyBindings(new ItemTotal(JSON.parse(items)))
<?php else: ?>
ko.applyBindings(new ItemTotal());
<?php endif; ?>
</script>
<script>
  function changeDiscountType(type) {
      document.querySelector('#btn-discount').innerText = type;
      dsctype = type == '%'? 'percent':'amount';
      $('#discount-type').val(dsctype).trigger('change');
  }
  changeDiscountType('<?php echo e(old("discountType") == 'amount' ? 'Amount' : '%'); ?>');
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/sales-invoices/create.blade.php ENDPATH**/ ?>