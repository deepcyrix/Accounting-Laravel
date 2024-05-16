<?php $__env->startSection('title', 'New Check Voucher'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<?php echo $__env->make('_partials.voucher-style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid px-4">
    <div class="row mb-3">
      <div class="col-9">
        <div class="row">
          <div class="card">
            <form class="project-repeater needs-validation" novalidate id="cv-form" action="<?php echo e(route('deep.check-vouchers.store')); ?>" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <div class="card-body">
                <div class="row d-flex justify-content-between">
                  <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    <div class="form-group my-auto">
                      <div class="row mb-2">
                        <label class="form-label col-2 my-auto text-uppercase">Payee</label>
                        <div class="col">
                          <?php echo $__env->make('_partials.forms.fields.vendors-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'select payee name'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-12 order-1 order-md-2">
                    <h2 class="text-center text-uppercase">Check Voucher</h2>
                    <div class="form-group row">
                      <label class="form-label col-3">CHV No.</label>
                      <div class="col">
                        <small><?php echo e('<<Auto>>'); ?></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Date: </label>
                      <div class="col">
                        <input type="date" name="request_date" class="form-control form-control-sm" id="datepicker-2" value="" required/>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'enter date'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row cvitem-repeater">
                  <table data-repeater-list="cv_item_group" class="table table-hover">
                    <div class="text-end mb-1">
                      <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Item</button>
                    </div>
                    <thead>
                      <tr>
                        <th class="col-md-8">Particulars(Describe nature of transaction):</th>
                        <th class="col-md-4 text-end">Amount:</th>
                        <th class="col"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr data-repeater-item>
                        <td class="p-2">
                          <input type="text" aria-label="Particular Item" name="particular_item" class="form-control <?php $__errorArgs = ['particular_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Particular Item" required>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => 'enter item'
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                        <td class="py-2 ps-2">
                          <div class="input-group">
                            <span class="input-group-text" style="height: 36px; background-color: transparent;">
                              &#x20B1;
                            </span>
                            <input type="number" name="particular_amt" class="form-control particular_amt <?php $__errorArgs = ['particular_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> text-end input-right-radius" placeholder="Amount" value="0.00" step="0.01" style="padding-right:1.5em">
                            <?php echo $__env->make('_partials.validation', [
                              'invalid' => 'enter amount'
                            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          </div>
                        </td>
                        <td class="py-2">
                          <button class="btn btn-icon btn-ghost-danger cv-item-delete" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#cv-item-delete-modal" data-repeater-delete style="text-decoration : none; vertical-align: middle;">
                            <i class="ti ti-trash text-decoration-none icon">k</i>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                    <tfoot>
                      <tr>
                        <td class="text-end fw-bold">
                          <span class="me-2" style="font-size: 12.5px;">TOTAL:</span>
                        </td>
                        <td class="text-end" style="font-size: 15px;">
                          <?php if($pr): ?>
                            <input type="hidden" name="prid" value="<?php echo e($prid); ?>">
                          <?php endif; ?>
                          <input type="hidden" name="total_amt" id="total_amt" value="0.00">
                          <span id="total_amt_breakdown" class="me-2">&#x20B1; 0.00</span>
                          <input type="hidden" name="status" value="draft" id="cv_status">
                        </td>
                        <th class="col"></th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
                
                <div class="row">
                  <div class="col-lg-6 col-sm-12">
                  </div>
                  <div class="col-lg-6 col-sm-12">
                    
                    <div class="form-group row">
                      <label class="form-label col-3">Bank</label>
                      <div class="col-lg-9 col-sm-12 mb-1" >
                        <select id="bank-select" class="bankselect" name="bank_id" required>
                          <option value="" disabled selected>--Select--</option>
                          <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($bank->id); ?>"><?php echo e($bank->name); ?></option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'select bank'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>

                      <label class="form-label col-3">Check No.</label>
                      <div class="col-lg-9 col-sm-12 mb-1">
                        <input type="text" name="check_num" class="form-control" required>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'enter check #'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                      <label class="form-label col-3">Date</label>
                      <div class="col-lg-9 col-sm-12">
                        <input type="date" name="check_date" class="form-control mb-3" required>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'enter date'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Received Payment By:</label>
                      <input type="text" class="form-control" name="receiver" required>
                      <?php echo $__env->make('_partials.validation', [
                          'invalid' => 'enter received by'
                      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                  </div>
                </div>
                <?php echo $__env->make('_partials.signatories.create-page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
            </form>
          </div>
        </div>

      </div>
      <div class="col-lg-3">

        <?php if($pr): ?>
          <?php echo $__env->make('_particles.related-prf', [
            'side' => 'deep',
            'pr' => $pr
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php echo $__env->make('_partials.form-group-buttons', [
          'submitText' => 'Save for Printing',
          'submitIcon' => 'printer'
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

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

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
  <?php echo $__env->make('_partials.modals.vendor-create-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.create-page-js', [
  'module' => 'check-vouchers'
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.jshelpers.currency-format-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <script type="text/javascript">
    if ($(".cvitem-repeater").length) {
      $(".cvitem-repeater").repeater({
        isFirstItemUndeletable: true,
        show: function () {
          $(this).slideDown();
        },
        hide: function(deleteElement) {
        Swal.fire({
            title: "Are you sure to delete this item?",
            text: "You will not able to revert this",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, revert it!",
            reverseButtons: true,
            }).then(function(result) {
            if (result.value) {
              deleteElement();
              $( ".particular_amt" ).trigger( "change" );
            } else if (result.dismiss === "cancel") {
            }
        });
        }
      });
    }
  </script>
  <script type="text/javascript">
    $(".bankselect").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
  </script>
  <script type="text/javascript">
    var totalAmt = $('#total_amt');
    var totalText = $('#total_amt_breakdown');

    var repeater = $(".cvitem-repeater");
    repeater.on("change", ".particular_amt", function () {
      var total = 0;
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PHP',
      });
      repeater.find(".particular_amt").each(function () {
          if (!isNaN(this.value) && this.value.length != 0) {
            total += parseFloat(this.value);
          }
       });
      totalAmt.val(total);
      totalText.html('<strong class="text-success">' + formatter.format(total) + '</strong>');
      // compareMsg();
    });
  </script>
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
      event.preventDefault();
      toastr.success('Form Reset!', 'Success!', { "progressBar": true });
      document.getElementById('cv-form').reset()
    });

    $('#draft-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        $('#cv_status').val('draft');
        document.getElementById('cv-form').dispatchEvent(new Event('submit'));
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
        $('#alert-con').append(errorToast);         }
    });

    $('#submit-btn').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        $('#cv_status').val('submitted');
        document.getElementById('cv-form').dispatchEvent(new Event('submit'));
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
        $('#alert-con').append(errorToast);         }
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/check-vouchers/create.blade.php ENDPATH**/ ?>