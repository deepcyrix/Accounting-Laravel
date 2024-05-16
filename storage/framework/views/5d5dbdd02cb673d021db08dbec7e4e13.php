<?php $__env->startSection('title', 'New Other Inflow'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/date-range-picker.css')); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/badge.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<?php echo $__env->make('_partials.solarform-style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
  #doc-title h1 {
    font-weight: 800;
  }
  #doc-id {
    font-size: 1.2em;
 }
.alert-container .alert{
    width: 100%;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="row">
          <div class="card card-lg">
            <form id="oi-form" class="needs-validation" novalidate action="<?php echo e(route('portal.other-inflows.store')); ?>" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
                <div class="card-body p-3">
                  <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <section id="doc-title">
                    <h1 class="text-center">OTHER INFLOW</h1>
                    <div id="doc-id" class="text-center mb-3">
                      <strong>OIFs No.
                        <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                      </strong>
                    </div>
                  </section>
                  <div class="row mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      <div class="card-table">
                        <table class="table table-vcenter">
                          <tbody>
                            <tr>
                              <td class="col-4 trlabel ps-2" style="border: none;">Project/Client Name:</td>
                              <td class="col-8 p-2" id="ca_project_required" style="border: none;">
                                <?php echo $__env->make('_partials.forms.fields.projects-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                            </tr>
                            <tr>
                              <td class="col-4 trlabel ps-2" style="border: none;">Customer Name:</td>
                              <td class="col-8 p-2" style="border: none;">
                                <?php echo $__env->make('_partials.forms.fields.customers-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                            </tr>
                            <tr>
                              <td class="col-4 trlabel ps-2" style="border: none;">Description:</td>
                              <td class="col-8 p-2" style="border: none;">
                                <textarea class="form-control" data-bs-toggle="autosize" name="description" placeholder="Write description here..." style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;" required><?php echo e(old('description')); ?></textarea>
                                <?php echo $__env->make('_partials.validation', [
                                  'invalid' => 'enter description',
                                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                            </tr>
                            <input type="hidden" name="frequency" value="weekly">
                            <tr id="approx-date-weekly-tr">
                              <td class="col-4 trlabel ps-2" style="border: none;">Weekday:</td>
                              <td class="col-8 p-2" style="border: none;">
                                <select id="weekday-select" name="weekday" class="form-control <?php $__errorArgs = ['weekday'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" role="select" required>
                                  <option selected disabled>Select Weekday</option>
                                  <option value="1" <?php if(old('weekday') == "1"): echo 'selected'; endif; ?> >Monday</option>
                                  <option value="2" <?php if(old('weekday') == "2"): echo 'selected'; endif; ?> >Tuesday</option>
                                  <option value="3" <?php if(old('weekday') == "3"): echo 'selected'; endif; ?> >Wednesday</option>
                                  <option value="4" <?php if(old('weekday') == "4"): echo 'selected'; endif; ?> >Thursday</option>
                                  <option value="5" <?php if(old('weekday') == "5"): echo 'selected'; endif; ?> >Friday</option>
                                </select>
                                <i><small id="weekday-small" class="text-muted"></small></i>
                                <?php $__errorArgs = ['weekday'];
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
                              </td>
                            </tr>
                            <tr id="rangedate-tr">
                              <td class="col-4 trlabel ps-2" style="border: none;">Applicable Period:</td>
                              <td class="col-8 p-2" style="border: none;">
                                <input type="text" id="reportrange" class="form-control <?php $__errorArgs = ['range_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="range_date" required value="<?php echo e(old('range_date', date('Y-m-d'))); ?>">
                                <?php $__errorArgs = ['range_date'];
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
                              </td>
                            </tr>
                            <tr>
                              <td class="col-4 trlabel ps-2" style="border: none;">Inflow Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                              <td class="col-8 pritem-repeater m-0 pb-0 pt-1" style="border: none;">
                              <div>
                                <div class="row">
                                  <div class="col-12 mb-1">
                                    <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-bind='click: addLine'></i>Add inflow Item</button>
                                  </div>
                                </div>
                                <div class="row mb-1" data-bind='foreach: lines'>
                                  <div class="col-md-11 col-11">
                                    <div class="input-group row">
                                      <div class="col-8">
                                        <input type="text" data-bind='value: inflow_item' aria-label="Inflow Item" class="form-control <?php $__errorArgs = ['inflow_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Inflow Item" required>
                                        <?php echo $__env->make('_partials.validation', [
                                          'invalid' => 'enter inflow item'
                                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                      </div>
                                      <div class="col">
                                        <div class="input-group">
                                            <span class="input-group-text" style="height: 36px; background-color: transparent;">
                                              <?php echo e(getCurrencySymbol()); ?>

                                            </span>
                                          <input class="maskedInput form-control input-right-radius display_cost" data-bind="value: displayCost, event: { input: updateMaskedNumber }" required/>
                                          <input type="hidden" data-bind='value: expected_amt, valueUpdate: "afterkeydown"' name="expected_amt">
                                            <?php echo $__env->make('_partials.validation', [
                                              'invalid' => 'enter amount'
                                            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-md-1 col-1">
                                    <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-bind='click: $parent.removeLine'>
                                      <i class="ti ti-trash icon"></i>
                                    </button>
                                  </div>
                                </div>
                              </div>
                              <div class="mb-2">
                                <input type="hidden" name="status" data-bind="value: status">
                                <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" data-bind='value: grandTotal()' >
                                <input type="hidden" name="brk_lines" data-bind='value: soItems'>
                                <div class="d-flex">
                                  <strong class="me-2">Total:</strong>
                                  <strong id="total_amt_breakdown" style="border-bottom-style: double;"><h4 data-bind='text: formatCurrency(grandTotal())'></h4></strong>
                                </div>
                                <strong id="breakdown_cta"></strong>
                              </div>
                            </tr>
                            <tr>
                              <td class="col-4 trlabel ps-2">Notes:<br><i class="trnorm">(add bank details, etc.)</i></td>
                              <td class="col-8 p-2">
                                <textarea class="form-control" data-bs-toggle="autosize" name="notes" placeholder="Write notes here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;"><?php echo e(old('notes')); ?></textarea>
                                <?php echo $__env->make('_partials.validation', [ ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-1"></div>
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

      <?php echo $__env->make('_partials.form-group-buttons', [
        'hasKnockout' => true,
        'submitText' => 'Save',
        'submitIcon' => 'send'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script type="text/javascript" src="<?php echo e(asset('doi/js/scripts/forms/date-range-picker.js')); ?>"></script>
  <?php echo $__env->make('_partials.modals.customer-project-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.amount-masking-repeater-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.create-page-js', [
  'module' => 'other-inflows'
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php echo $__env->make('_partials.jshelpers.currency-format-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  $("#freq-type").select2({
    placeholder: "Select Frequency",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script type="text/javascript">
  function compareMsg(){
    var totalBrkdwnAmt = $('#total_amt_breakdown_inp').val();
    var totalAmt = $('#total_amt').val();
    var totalmsg = $('#breakdown_cta');

    if(totalBrkdwnAmt == totalAmt){
      totalmsg.html('Amount requested and breakdown <strong>matched</strong>.');
    } else {
      if(totalBrkdwnAmt > totalAmt){
        var xdiff1 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-danger">Cash to reimburse: ' + formatCurrency(Math.abs(xdiff1)) + '</span>.');
      } else {
        var xdiff2 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-success">Cash to return: ' + formatCurrency(Math.abs(xdiff2)) + '</span>.');
      }
    }
  }
</script>

<script type="text/javascript">
  var ItemLine = function(line) {
    var self = this;
    self.formatNumber = function (value) {
        var parts = value.toString().split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        return parts.join('.');
    };

    self.inflow_item = ko.observable(line ? line.inflow_item : '');
    self.expected_amt = ko.observable(line ? line.expected_amt: 1);

    self.maskedNumber = ko.observable(line ? self.formatNumber(line.expected_amt) : 1);
    self.updateMaskedNumber = function (data, event) {
      var inputElement = event.target; // Get the current input element
      var inputValue = inputElement.value.replace(/[^\d.]/g, '');
      var formattedValue = self.formatNumber(inputValue);

      self.maskedNumber(formattedValue);
      self.expected_amt(inputValue);
    };



    self.displayCost = ko.computed({
        read: function () {
            return self.formatNumber(self.maskedNumber());
        },
        write: function (value) {
            var cleanedValue = value.replace(/[^\d.]/g, '');
            self.maskedNumber(cleanedValue);
            self.expected_amt(cleanedValue);
        }
    });
  };

  var ItemTotal = function(brk_lines) {
    if(brk_lines instanceof Array) {
      var itemLine = brk_lines.map((item) => {return new ItemLine(item) })
    } else {
      var itemLine = [new ItemLine()];
    }
    var self = this;
    self.flashAlert = function (msg, type = 'error') { flashAlert(msg, type) };
    self.flashAlertZero = function () { flashAlert('Invalid, amount should be greater than zero.') };
    self.status = ko.observable();
    self.soItems = ko.observable();
    self.lines = ko.observableArray(itemLine);
    self.grandTotal = ko.pureComputed(function() {
        let total = 0;
        $.each(self.lines(), function() { total += parseFloat(this.expected_amt() != '' ? this.expected_amt() : 0) });
        var dataToSave = $.map(self.lines(), function(line) {
          return {
            inflow_item: line.inflow_item(),
            expected_amt: line.expected_amt(),
          }
        });
        self.soItems(JSON.stringify(dataToSave));
        if(isNaN(total)){
          total = 0;
        }
        return total;
    });

    self.addLine = function() { self.lines.push(new ItemLine()) };
    self.removeLine = function(line) {
      document.getElementById('repeater-delete').addEventListener('click', function(){
        self.lines.remove(line)
      })
    };

    self.submitForm = function() {
      self.status('active');
      if(self.grandTotal() > 0){
        document.getElementById('oi-form').dispatchEvent(new Event('submit'));
      } else {
        self.flashAlertZero();
      }
    }

    self.draftForm = function() {
      self.status('draft');
      if(self.grandTotal() > 0){
        document.getElementById('oi-form').dispatchEvent(new Event('submit'));
      } else {
        self.flashAlertZero();
      }
    }

    self.resetForm = function(event){
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = response.message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
      document.getElementById('oi-form').reset()
    }
  };

  <?php if(old('brk_lines')): ?>
    let lines = <?php echo json_encode(old('brk_lines'), 15, 512) ?>;
    ko.applyBindings(new ItemTotal(JSON.parse(lines)));
  <?php else: ?>
    ko.applyBindings(new ItemTotal());
  <?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/other-inflows/create-weekly.blade.php ENDPATH**/ ?>