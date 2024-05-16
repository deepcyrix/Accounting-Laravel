<?php $__env->startSection('title', 'New Budget Allocation'); ?>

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
<?php echo $__env->make('_partials.solarform-style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="prf-form" class="needs-validation" novalidate action="<?php echo e(route('deep.budget-allocations.store')); ?>" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
        <div class="card card-lg">
          <div class="card-body p-3">
            <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <section id="doc-title">
              <h1 class="text-center">BUDGET ALLOCATION FORM</h1>
              <div id="doc-id" class="text-center mb-3">
                <strong>BAF No.
                  <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                </strong>
              </div>
            </section>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color: black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                        <td class="col-8 ps-2" id="ca_project_readonly" style="display:none;">
                          <span id="project_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_project_required">
                          <?php echo $__env->make('_partials.forms.fields.projects-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'select projects'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                        <td class="col-8 p-1">
                          <div class="position-relative">
                            <?php echo $__env->make('_partials.forms.fields.vendors-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <?php echo $__env->make('_partials.validation', [
                              'invalid' => 'select vendor'
                            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
                              <div class="spinner-border" role="status"></div>
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 ps-2" id="ca_requestor_readonly" style="display:none;">
                          <span id="requestor_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_requestor_required">
                          <input type="text" class="form-control <?php $__errorArgs = ['requestor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="requestor" value="<?php echo e(old('requestor')); ?>" id="requestor-input" placeholder="Enter requestor name.." required>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => "enter requestor's name"
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control <?php $__errorArgs = ['request_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="request_date" required value="<?php echo e(date('Y-m-d')); ?>">
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'enter request date'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Frequency:</td>
                        <td class="col-8 p-1">
                          <select class="basic tblr-input-round" name="frequency" id="freq-type" required>
                            <option></option>
                            <option value="onetime" selected>Onetime</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="yearly">Yearly</option>
                          </select>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'select frequency'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                      </tr>
                      <tr id="approx-date-tr">
                        <td class="col-4 trlabel ps-2">Approximate Date:</td>
                        <td class="col-8 p-1">
                          <input id="approx-date-input" type="date" class="form-control <?php $__errorArgs = ['approx_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="approx_date" required value="<?php echo e(date('Y-m-d')); ?>">
                          <i><small id="date-small" class="text-muted"></small></i>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'enter approximate date'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                      </tr>
                      <tr id="approx-date-weekly-tr">
                        <td class="col-4 trlabel ps-2">Weekday:</td>
                        <td class="col-8 p-1">
                          <select id="weekday-select" name="weekday" class="form-control <?php $__errorArgs = ['weekday'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" role="select" required>
                            <option selected disabled>Select Weekday</option>
                            <option value="1">Monday</option>
                            <option value="2">Tuesday</option>
                            <option value="3">Wednesday</option>
                            <option value="4">Thursday</option>
                            <option value="5">Friday</option>
                          </select>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'select frequency'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          <i><small id="weekday-small" class="text-muted"></small></i>
                        </td>
                      </tr>
                      <tr id="rangedate-tr" style="display: none;">
                        <td class="col-4 trlabel ps-2">Applicable Period:</td>
                        <td class="col-8 p-1">
                          <input type="text" id="reportrange" class="form-control <?php $__errorArgs = ['range_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="range_date" required value="<?php echo e(date('Y-m-d')); ?>">
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'enter applicable date'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose:</td>
                        <td class="col-8 ps-2" id="ca_purpose_readonly" style="display:none;">
                          <span id="purpose_readonly_span"></span>
                        </td>
                        <td class="col-8 p-1" id="ca_purpose_required">
                          <input type="text" class="form-control <?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="purpose" value="<?php echo e(old('purpose')); ?>" placeholder="Enter purpose.." required>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'enter purpose'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Expense Description and Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                        <td class="col-8 pritem-repeater m-0 pb-0 pt-1">
                        <div>
                          <div class="row">
                            <div class="col-12 mb-1">
                              <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-bind='click: addLine'></i>Add Expense Item</button>
                            </div>
                          </div>
                          <div class="row mb-1" data-bind='foreach: lines'>
                            <div class="col-md-11 col-11">
                              <div class="d-flex flex-row">
                                <div class="d-flex flex-column me-1">
                                  <input type="text" data-bind='value: budget_item' aria-label="Expense Item" class="form-control <?php $__errorArgs = ['budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Expense Item" required>
                                  <?php echo $__env->make('_partials.validation', [
                                    'invalid' => 'enter item'
                                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="input-group">
                                  <span class="input-group-text" style="height: 36px; background-color: transparent;">
                                    <?php echo e(getCurrencySymbol()); ?>

                                  </span>
                                  <input type="number" data-bind='value: budget_amt, valueUpdate: "afterkeydown"' class="form-control budget_amt <?php $__errorArgs = ['budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> input-right-radius" placeholder="Amount" value="0.00" step="0.01" required>
                                  <?php echo $__env->make('_partials.validation', [
                                    'invalid' => 'enter amount'
                                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-1 col-1">
                              <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#pr-item-delete-modal" data-bind='click: $parent.removeLine'>
                                <i class="ti ti-trash text-decoration-none icon"></i>
                              </button>
                            </div>
                          </div>
                        </div>
                        <div class="mb-2">
                          <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" data-bind='value: grandTotal()' >
                          <input type="hidden" name="so_lines" data-bind='value: soItems'>
                          <div class="d-flex">
                            <strong class="me-1">Total:</strong>
                            <strong id="total_amt_breakdown" style="border-bottom-style: double;"><h4 data-bind='text: formatCurrency(grandTotal())'></h4></strong>
                          </div>
                          <strong id="breakdown_cta"></strong>
                        </div>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-1">
                          <textarea class="form-control" data-bs-toggle="autosize" name="notes" placeholder="Write notes here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;"></textarea>
                          <?php echo $__env->make('_partials.validation', [
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
        </div>
        </form>
      </div>

      <div class="col-lg-3">
        <?php echo $__env->make('_partials.form-group-buttons', [
          'hasKnockout' => true,
          'submitText' => 'Save for Printing',
          'submitIcon' => 'printer'
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
  <?php echo $__env->make('_partials.modals.vendor-create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.project-create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script type="text/javascript" src="<?php echo e(asset('doi/js/scripts/forms/date-range-picker.js')); ?>"></script>
  <?php echo $__env->make('_partials.modals.project-create-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.vendor-create-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.create-page-js', [
  'module' => 'budget-allocations'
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

<script>
  var weekdayRow = document.getElementById('approx-date-weekly-tr');
  var weekdaySelect = document.getElementById('weekday-select');
  var approxDateRow = document.getElementById('approx-date-tr');
  var approxDateInput = document.getElementById('approx-date-input');
  var applicablePeriodRow = document.getElementById('rangedate-tr');
  var reportRangeInput = document.getElementById('reportrange');
  var dateSmall = document.getElementById('date-small');
  var now = new Date();
  var todayDate = now.toISOString().slice(0, 10);

  weekdayRow.style.display = 'none';
  weekdaySelect.removeAttribute('required');
  approxDateRow.style.display = 'table-row';
  approxDateInput.setAttribute('required', 'required');

  $(document).on('change', '#freq-type', function(){
    var frequency = this.value;
    approxDateInput.value = todayDate;
    var modifiedFrequency = frequency.replace(/ly$/, '');
    var smallText = 'Set date of the ' + modifiedFrequency.toLowerCase();

    switch(frequency) {
      case 'onetime':
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'table-row';
        approxDateInput.setAttribute('required', 'required');
        applicablePeriodRow.style.display = 'none';
        reportRangeInput.removeAttribute('required');
        break;
      case 'daily':
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'none';
        approxDateInput.removeAttribute('required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      case 'weekly':
        dateSmall.textContent = smallText;
        weekdayRow.style.display = 'table-row';
        weekdaySelect.setAttribute('required', 'required');
        approxDateRow.style.display = 'none';
        approxDateInput.removeAttribute('required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      case 'monthly':
        dateSmall.textContent = smallText;
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'table-row';
        approxDateInput.setAttribute('required', 'required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      case 'quarterly':
        dateSmall.textContent = smallText;
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'table-row';
        approxDateInput.setAttribute('required', 'required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      case 'yearly':
        dateSmall.textContent = smallText;
        weekdayRow.style.display = 'none';
        weekdaySelect.removeAttribute('required');
        approxDateRow.style.display = 'table-row';
        approxDateInput.setAttribute('required', 'required');
        applicablePeriodRow.style.display = 'table-row';
        reportRangeInput.setAttribute('required', 'required');
        break;
      default:
        break;
    }
  });
</script>

<script>
  var approxDateRow = document.getElementById('approx-date-tr');
  var approxDateInput = document.getElementById('approx-date-input');

  if (approxDateRow.style.display !== 'none') {
    approxDateInput.addEventListener('change', function() {
      var selectedDate = this.value;
    });
  }
</script>

<script type="text/javascript">
  var ItemLine = function() {
    var self = this;
    self.budget_item = ko.observable();
    self.budget_amt = ko.observable(1);
  };

  var ItemTotal = function() {
    var self = this;
    self.soItems = ko.observable();
    self.lines = ko.observableArray([new ItemLine()]);
    self.grandTotal = ko.pureComputed(function() {
        let total = 0;
        $.each(self.lines(), function() { total += parseInt(this.budget_amt()) });
        var dataToSave = $.map(self.lines(), function(line) {
          return {
            budget_item: line.budget_item(),
            budget_amt: line.budget_amt(),
          }
        });
        self.soItems(JSON.stringify(dataToSave));
        return total;
    });

    self.addLine = function() { self.lines.push(new ItemLine()) };
    self.removeLine = function(line) { self.lines.remove(line) };

    self.submitForm = function() {
      if(self.grandTotal() > 0){
        $('#prf_status').val('submitted');
        document.getElementById('prf-form').dispatchEvent(new Event('submit'));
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

    self.draftForm = function() {
      if(self.grandTotal() > 0){
        $('#prf_status').val('draft');
        document.getElementById('prf-form').dispatchEvent(new Event('submit'));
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
      toastr.success('Form Reset!', 'Success!', { "progressBar": true });
      document.getElementById('prf-form').reset()
    }
  };

  ko.applyBindings(new ItemTotal());
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/budget-allocations/create.blade.php ENDPATH**/ ?>