<?php $__env->startSection('title', 'Petty Cash Voucher Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<style>
  table td {
    padding: 0 !important;
    margin: 0 !important;
  }
  table td textarea {
    height: 100%;
    width: 100%;
    border: none;
  }
  table td input {
    height: 100%;
    width: 100%;
    border: none;
  }
  .table-hover>tbody>tr:hover>*{
    --tblr-table-accent-bg: none;
  }
  @media only screen and (max-device-width: 600px),
	        only screen and (max-width: 600px) {
  .block{
					display: block !important;
					margin-bottom: 20px;
				}
      }

</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
            <?php echo $__env->make('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $voucher], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <div class="row d-flex justify-content-between">
              <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <div class="col-lg-6 col-md-4 col order-2 my-auto">
                <div class="d-flex">
                  <label class="form-label ms-2 me-3">To:</label>
                  <div class="col">
                    <strong><?php echo e(strtoupper($voucher->payee?->entry)); ?></strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col order-last my-auto">
                <h1 class="text-center">PETTY CASH VOUCHER</h1>
                <div class="form-group row">
                  <label class="form-label col-2 ms-2">No.</label>
                  <div class="col">
                    <b>PCV<?php echo e($voucher->code); ?></b>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-2 ms-2">Date: </label>
                  <div class="col">
                    <strong><?php echo e(date('M d, Y', strtotime($voucher->date))); ?></strong>
                  </div>
                </div>
              </div>
            </div>
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-8">Particulars:</th>
                  <th class="col-md-4 text-end">Amount:</th>
                </tr>
              </thead>
                <?php $__currentLoopData = $voucher->pettyCashItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cashItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="p-2"><?php echo e($cashItem->name); ?></td>
                  <td class="p-2"><span style="float:right;"><?php echo e(monefy($cashItem->amt, getDocSymbol($cashItem))); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong><?php echo e(monefy($voucher->total_amt, getDocSymbol($voucher))); ?></strong></span></td>
                </tr>
            </table>

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                  <label class="form-label">Approved For Payment:</label>
                  <?php if($voucher->approved_date): ?>
                    <strong><?php echo e($voucher->approved_by); ?></strong>
                  <?php endif; ?>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Paid By: </label>
                        <strong><?php echo e($voucher->payor); ?></strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td class="text-end">
                        <label class="form-label">Received Payment: </label>
                        <strong ><?php echo e(monefy($voucher->total_amt, getDocSymbol($voucher))); ?></strong>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
            <div class="row d-flex justify-content-center">
              <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $voucher], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
          <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <?php if($voucher->status == 'draft'): ?>
          <?php echo $__env->make('_particles.outflows-cta.pr-draft',[
            'entry' => $voucher,
            'edit_url' => route('portal.petty-cash-vouchers.edit',$cipher),
            'submit_url'=> route('portal.petty-cash-vouchers.submit',$cipher)
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($voucher->status == 'submitted'): ?>
          <?php echo $__env->make('_partials.forms.file-upload', [
            'entity' => 'Petty Cash Voucher',
            'url' => route('portal.petty-cash-vouchers.upload', $cipher)
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($voucher->payment_request_id): ?>
          <?php if($voucher->paymentRequest?->type == 'ca'): ?>
            <?php echo $__env->make('_particles.related-ca', [
              'side' => 'portal',
              'ca' => $voucher->paymentRequest?->cashAdvance
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php endif; ?>

          <?php if($voucher->paymentRequest?->type == 'pca'): ?>
            <?php echo $__env->make('_particles.related-pca', [
              'side' => 'portal',
              'ca' => $voucher->paymentRequest?->projectCashAdvance
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php endif; ?>
          <?php echo $__env->make('_particles.related-prf', [
            'side' => 'portal',
            'pr' => $voucher->paymentRequest
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
          <?php if($voucher->status == 'uploaded' || $voucher->status == 'approved'): ?>
            <?php echo $__env->make('_partials.forms.prf-create', [
              'side' => 'portal',
              'entry' => $voucher,
              'model_type' => encrypt("PettyCashVoucher")
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php endif; ?>
        <?php endif; ?>

        <?php if($voucher->status == 'uploaded' && $voucher->paymentRequest): ?>
            <?php echo $__env->make('_partials.forms.approve-entry', ['url' => route('portal.petty-cash-vouchers.approve', $cipher)], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $voucher
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print petty-cash-vouchers')): ?>
          <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Petty Cash Voucher'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-loadprint.js')); ?>"></script>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-dynamic-text.js')); ?>"></script>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/petty-cash-vouchers/show.blade.php ENDPATH**/ ?>