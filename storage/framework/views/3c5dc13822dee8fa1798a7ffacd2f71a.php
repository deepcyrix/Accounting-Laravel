<?php $__env->startSection('title', 'Cash Voucher Details'); ?>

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

</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center m-0 p-0">
            <?php echo $__env->make('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $voucher], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body scroll  p-3" id="form-printable">
            <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="row d-flex justify-content-end">
              <div class="col-lg-4 col-md-4 col-sm-12 col-4">
                <h1>CASH VOUCHER</h1>
              </div>
            </div>
            <div class="row d-flex justify-content-between mb-3">
              <div class="col-lg-4 col-md-4 col-sm-12 col-4 d-flex flex-row">
                <div class="d-flex">
                  <div class="d-flex flex-column">
                    <label class="form-label">Paid to:</label>
                    <label class="form-label">Address:</label>
                  </div>
                  <div class="d-flex flex-column ms-2">
                    <label class="form-label"><strong><?php echo e(strtoupper($voucher->payee?->entry)); ?></strong></label>
                    <label for="" class="form-label"><strong><?php echo e($voucher->address); ?></strong></label>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-12 col-4">
                <div class="d-flex">
                  <div class="d-flex flex-column">
                    <label class="form-label">No.</label>
                    <label class="form-label">Date: </label>
                  </div>
                  <div class="d-flex flex-column ms-2">
                    <label class="form-label"><strong><?php echo e($voucher->code); ?></strong></label>
                    <label class="form-label"><strong><?php echo e(date('M d, Y', strtotime($voucher->date))); ?></strong></label>
                  </div>
                </div>
              </div>
            </div>
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-8" >Particulars:</th>
                  <th class="col-md-4 text-end" >Amount:</th>
                </tr>
              </thead>
              <tbody>
                <?php $__currentLoopData = $voucher->cashItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cashItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="p-2"><?php echo e($cashItem->name); ?></td>
                  <td class="p-2"><span style="float:right;"><?php echo e(monefy($cashItem->amt, getDocSymbol($cashItem))); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
              <tfoot>
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong><?php echo e(monefy($voucher->total_amt, getDocSymbol($voucher))); ?></strong></span></td>
                </tr>
              </tfoot>
            </table>

            <div class="row">
              <div class="col-5">
                
              </div>
              <div class="col-7">
                <p>
                    RECEIVED from
                    <strong><?php echo e(strtoupper($organization->name)); ?></strong>
                    the amount of
                    <strong><?php echo e(strtoupper(wordify($voucher->total_amt))); ?> ONLY</strong>
                    (<strong><?php echo e(monefy($voucher->total_amt, getDocSymbol($voucher))); ?></strong>)
                    in full payment of amount describe above.
                    <br>
                    By: <strong><?php echo e($voucher->receiver); ?></strong>
                </p>
              </div>
            </div>
            <div class="row d-flex justify-content-center text-center">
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
            'edit_url' => route('portal.cash-vouchers.edit',$cipher),
            'submit_url'=> route('portal.cash-vouchers.submit',$cipher)
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($voucher->status == 'submitted'): ?>
          <?php echo $__env->make('_partials.forms.file-upload', [
            'entity' => 'Cash Voucher',
            'url' => route('portal.cash-vouchers.upload', $cipher)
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
              'pca' => $voucher->paymentRequest?->projectCashAdvance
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
              'model_type' => encrypt("CashVoucher")
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php endif; ?>
        <?php endif; ?>

        <?php if($voucher->status == 'uploaded' && $voucher->paymentRequest): ?>
            <?php echo $__env->make('_partials.forms.approve-entry', [
              'url' => route('portal.cash-vouchers.approve', $cipher)
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $voucher
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print cash-vouchers')): ?>
          <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php echo $__env->make('_partials.displays.activity-log', [
          'activities' => $activities, 'entity' => 'Cash Voucher'
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/cash-vouchers/show.blade.php ENDPATH**/ ?>