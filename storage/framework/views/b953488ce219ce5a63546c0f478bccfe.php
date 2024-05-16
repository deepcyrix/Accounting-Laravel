<?php $__env->startSection('title', 'Edit Telex Voucher'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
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
            <form class="project-repeater needs-validation" novalidation id="cv-form" action="<?php echo e(route('deep.telex-vouchers.update', encrypt($voucher->code))); ?>" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>
              <div class="card-body">
                <div class="row d-flex justify-content-between">
                  <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    <div class="form-group row">
                      <label class="form-label col-3">R.C No.</label>
                      <div class="col">
                        
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Date: </label>
                      <div class="col">
                        
                      </div>
                    </div>
                    <div class="form-group  row">
                      <label class="form-label col-3">Place</label>
                      <div class="col">
                        
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col-3">Paid to</label>
                      <div class="col">
                        <?php echo $__env->make('_partials.forms.fields.vendors-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => "enter vendor's name"
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col-3">Address</label>
                      <div class="col">
                        <input type="text" name="address" class="form-control form-control-sm"
                        value="<?php echo e($voucher->address); ?>" required>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => "enter address"
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-12 order-last">
                    <h1 class="text-center">TELEX VOUCHER</h1>
                    <div class="form-group row">
                      <label class="form-label col-3">TXV No.</label>
                      <div class="col">
                        <strong><u><?php echo e($voucher->code); ?></u></strong>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="form-label col col-3">Date: </label>
                      <div class="col">
                        <input type="date" name="request_date" class="form-control form-control-sm"
                        id="datepicker-2" value="<?php echo e($voucher->request_date ?? date('Y-m-d')); ?>" required/>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => "enter request date"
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
                        <th class="col-md-9">Particulars(Describe nature of transaction):</th>
                        <th class="col-md-3 text-end">Amount:</th>
                        <th class="col"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $__currentLoopData = $voucher->telexItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr data-repeater-item>
                        <input type="hidden" aria-label="Particular Item" name="particular_id" value="<?php echo e($item->id); ?>">
                        <td class="p-2">
                          <input type="text" aria-label="Particular Item" name="particular_item"
                          class="form-control <?php $__errorArgs = ['particular_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                          placeholder="Particular Item" value="<?php echo e($item->name); ?>" required>
                          <?php echo $__env->make('_partials.validation', [
                            'invalid' => "enter item"
                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                        <td class="py-2 ps-2">
                          <div class="input-group">
                            <span class="input-group-text" style="height: 36px; background-color: transparent;">
                              &#x20B1;
                            </span>
                            <input type="number" name="particular_amt" class="form-control particular_amt
                            <?php $__errorArgs = ['particular_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> text-end input-right-radius" placeholder="Amount"
                            value="<?php echo e($item->amt); ?>" step="0.01" style="padding-right:1.5em;" required>
                            <?php echo $__env->make('_partials.validation', [
                              'invalid' => "enter amount"
                            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          </div>
                        </td>
                        <td class="py-2">
                          <button class="btn btn-icon btn-ghost-danger cv-item-delete" type="button" data-repeater-delete>
                            <i class="ti ti-trash text-decoration-none icon"></i>
                          </button>
                        </td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <td class="text-end fw-bold">
                          <span class="me-2">TOTAL:</span>
                        </td>
                        <td class="text-end" style="font-size:15px;">
                          <?php if($pr): ?>
                            <input type="hidden" name="prid" value="<?php echo e($prid); ?>">
                          <?php endif; ?>
                          <input type="hidden" name="total_amt" id="total_amt" value="<?php echo e($voucher->total_amt); ?>">
                          <span id="total_amt_breakdown" class="me-2">&#x20B1;<?php echo e($voucher->total_amt); ?> </span>
                          <input type="hidden" name="status" value="draft" id="cv_status">
                          
                        </td>
                        <th class="col"></th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
                <div class="row">
                  <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                    
                  </div>
                  <div class="col-lg-6 col-sm-12 order-1 order-md-2">
                    <p>
                        RECEIVED from
                        <input type="text" name="receiver" class="form-control form-control-sm d-inline"
                        style="width: 75%" value="<?php echo e($voucher->receiver); ?>" required>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => "enter received from"
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        in full payment of amount describe above.
                    </p>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
  <?php echo $__env->make('_partials.modals.vendor-create-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.edit-page-js', [
  'module' => 'telex-vouchers',
  'entry' => $voucher->id,
  'modelClass' => get_class($voucher)
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/telex-vouchers/edit.blade.php ENDPATH**/ ?>