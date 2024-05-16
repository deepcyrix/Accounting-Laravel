<?php $__env->startSection('title', 'New Payment Request From Cash Advance'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<?php echo $__env->make('_partials.solarform-style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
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
            <form id="prf-form" class="needs-validation" novalidate action="<?php echo e(route('portal.payment-requests.store')); ?>" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <div class="card-body p-3">
                <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <section id="doc-title">
                  <h1 class="text-center">PAYMENT REQUEST FORM</h1>
                  <div id="doc-id" class="text-center mb-3">
                    <strong>PRF No.
                      <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                    </strong>
                </div>
                </section>
                <div class="row mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <table class="table table-bordered table-vcenter" style="border-color:black;">
                        <tbody>
                          <tr>
                            <td class="col-4 trlabel ps-2">Related CALF Entry:</td>
                            <td class="col-8 p-1">
                              <input type="hidden" name="cash_advance_id" value="<?php echo e($model->id); ?>">
                              <a href="<?php echo e(route('portal.cash-advances.show', encrypt($model->code))); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($model->code); ?></a>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Requested By:</td>
                            <td class="col-8 ps-2">
                              <input type="hidden" name="requestor" value="<?php echo e($model->requestor); ?>">
                              <?php echo e($model->requestor); ?>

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
unset($__errorArgs, $__bag); ?>" name="request_date" required value="<?php echo e(old('request_date', date('Y-m-d'))); ?>">
                              <?php $__errorArgs = ['request_date'];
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
                              <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'enter request date'
                              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Type of Request:<br><i>(Select One)</i></td>
                            <td class="col-8 trstrong p-1" id="rtype_conf">
                              <table>
                                <tbody>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="caid" name="request_type" value="ca" checked readonly required>
                                      <label for="caid">Cash Advance (For Liquidation)</label>
                                    </td>
                                    <td class="ps-1">
                                      <input class="cb-custom me-1" type="radio" id="invp" name="request_type" value="ip" disabled>
                                      <label for="invp">Invoice Payment</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="brid" name="request_type" value="pca" disabled>
                                      <label for="brid">Project Cash Advance (For Liquidation)</label>
                                    </td>
                                    <td class="ps-1">
                                      <input class="cb-custom me-1" type="radio" id="reid" name="request_type" value="re" disabled>
                                      <label for="reid">Reimbursement</label>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Mode of Payment:<br><i>(Select One)</i></td>
                            <td class="col-8 trstrong p-1">
                              <table>
                                <tbody>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="cpid" <?php if(old('mop') == 'chv'): echo 'checked'; endif; ?> name="mop" value="chv" required>
                                      <label for="cpid">Check Payment</label>
                                    </td>
                                    <td class="ps-3">
                                      <input class="cb-custom me-1" type="radio" id="cvid" <?php if(old('mop') == 'cav'): echo 'checked'; endif; ?> name="mop" value="cav" required>
                                      <label for="cvid">Cash Payment</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="pcvid" <?php if(old('mop') == 'pcv'): echo 'checked'; endif; ?> name="mop" value="pcv" required>
                                      <label for="pcvid">Petty Cash Voucher</label>
                                    </td>
                                    <td class="ps-3">
                                      <input class="cb-custom me-1" type="radio" id="wtid" <?php if(old('mop') == 'wt'): echo 'checked'; endif; ?> name="mop" value="wt" required>
                                      <label for="wtid">Bank/Wire Transfer</label>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="ps-0">
                                      <input class="cb-custom me-1" type="radio" id="txvid" <?php if(old('mop') == 'txv'): echo 'checked'; endif; ?> name="mop" value="txv" required>
                                      <label for="txvid">Telex Voucher</label>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                            <td class="col-8 ps-2">
                              <input type="hidden" name="purpose" value="<?php echo e($model->purpose); ?>">
                              <?php echo e($model->purpose); ?>

                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Payment Required Date:</td>
                            <td class="col-8 p-1">
                              <input type="date" class="form-control <?php $__errorArgs = ['req_payment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="req_payment_date" size="40" required value="<?php echo e(old('req_payment_date', date('Y-m-d'))); ?>">
                              <?php $__errorArgs = ['req_payment_date'];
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
                              <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'enter required date'
                              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                            <td class="col-8 p-1">
                              <?php echo $__env->make('_partials.forms.fields.vendors-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <tr style="display: none;" id="budget-portion">
                            <td class="col-4 trlabel ps-2">Budget Description and Breakdown:</td>
                            <td class="col-8 m-0 pb-1 pt-1">
                              <div class="row">
                                <div class="col-5 fw-bold">Budget Item</div>
                                <div class="col-5 fw-bold">Purpose</div>
                                <div class="col-2 fw-bold text-end">Amount</div>
                              </div>
                              <hr class="m-0 mt-0">
                              <?php $__currentLoopData = $model->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <div class="row">
                                <div class="col-5"><?php echo e($lq->budget_item); ?></div>
                                <div class="col-5">SD<?php echo e($lq->purpose); ?></div>
                                <div class="col-2 text-end"><?php echo e(monefy($lq->budget_amt, getDocSymbol($lq))); ?></div>
                              </div>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              <hr class="m-0 mt-0">
                              <div class="row">
                                <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                                <div class="col-3 text-end" style="border-bottom-style: double;">
                                  <?php echo e(monefy($model->budget_amt, getDocSymbol($model))); ?>

                                </div>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Special Instructions:<br><i class="trnorm">(add bank details, etc.)</i></td>
                            <td class="col-8 p-1">
                              <textarea class="form-control" data-bs-toggle="autosize" id="spec_ins" name="instructions" placeholder="Write special instructions here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;"><?php echo e(old('instructions')); ?></textarea>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                            <td class="col-8 p-1">
                              <?php echo $__env->make('_partials.forms.fields.projects-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <input type="hidden" name="status" value="draft" id="prf_status">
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
<?php echo $__env->make('_partials.modals.vendor-create-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.project-create-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.create-page-js', [
  'module' => 'payment-requests'
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.jshelpers.currency-format-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script type="text/javascript">
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  <?php if($model->liquidations->count() > 0): ?>
    $('#budget-portion').show();
  <?php endif; ?>
</script>
  <script type="text/javascript" defer>
    $('#reset-btn').click(function(event) {
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = response.message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
      document.getElementById('prf-form').reset();
    });
    $('#draft-btn').click(function() {
      $('#prf_status').val('draft');
      document.getElementById('prf-form').dispatchEvent(new Event('submit'));
    });
    $('#submit-btn').click(function() {
      $('#prf_status').val('submitted');
      document.getElementById('prf-form').dispatchEvent(new Event('submit'));
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/payment-requests/with-cash-advance.blade.php ENDPATH**/ ?>