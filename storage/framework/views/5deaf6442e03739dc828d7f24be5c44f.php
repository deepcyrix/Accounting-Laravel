<?php $__env->startSection('title', 'Telex Voucher Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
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
          <div class="col-12 text-center">
            <?php echo $__env->make('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $voucher], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body scroll  p-3" id="form-printable">
            <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="row d-flex justify-content-between">
              <div class="col-lg-4 col-md-4 col-sm-12 col-4 d-flex flex-row">
                  <div class="d-flex flex-column">
                    <label class="form-label">R.C No.:</label>
                    <label class="form-label">Date: </label>
                    <label class="form-label">Place:</label>
                    <label class="form-label">Paid to:</label>
                    <label class="form-label">Address:</label>
                  </div>
                  <div class="d-flex flex-column ms-3">
                    <div class="col">
                      
                    </div>
                    <div class="col">
                      
                    </div>
                    <div class="col">
                      
                    </div>
                    <div class="col">
                      <strong><?php echo e(strtoupper($voucher->payee?->entry)); ?></strong>
                    </div>
                    <div class="col">
                      <strong><?php echo e($voucher->address); ?></strong>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-4">
                  <h1 class="text-center">TELEX VOUCHER</h1>
                  <div class="form-group row">
                    <label class="form-label col-2 ms-2">No.</label>
                    <div class="col">
                      <b>CAV<?php echo e($voucher->code); ?></b>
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
              <tbody>
                <?php $__currentLoopData = $voucher->telexItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $telexItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="p-2"><?php echo e($telexItem->name); ?></td>
                  <td class="p-2"><span style="float:right;"><?php echo e(monefy($telexItem->amt)); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
              <tfoot>
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong><?php echo e(monefy($voucher->total_amt)); ?></strong></span></td>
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
                    (<strong><?php echo e(monefy($voucher->total_amt)); ?></strong>)
                    in full payment of amount describe above.
                    <br>
                    By: <strong><?php echo e($voucher->receiver); ?></strong>
                </p>
              </div>
            </div>
            <div class="row d-flex justify-content-center">
              <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $voucher], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <?php if($voucher->status == 'draft'): ?>
          <?php echo $__env->make('_particles.outflows-cta.pr-draft',[
            'entry' => $voucher,
            'edit_url' => route('deep.telex-vouchers.edit',$cipher),
            'submit_url'=> route('deep.telex-vouchers.submit',$cipher)
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($voucher->status == 'submitted'): ?>
          <?php echo $__env->make('_partials.forms.file-upload', [
            'entity' => 'Telex Voucher',
            'url' => route('deep.telex-vouchers.upload', $cipher)
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($voucher->payment_request_id): ?>
          <?php echo $__env->make('_particles.related-prf', [
            'side' => 'deep',
            'pr' => $voucher->paymentRequest
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
          <?php if($voucher->status == 'uploaded' || $voucher->status == 'approved'): ?>
            <?php echo $__env->make('_partials.forms.prf-create', [
              'side' => 'deep',
              'entry' => $voucher,
              'model_type' => encrypt("TelexVoucher")
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php endif; ?>
        <?php endif; ?>

        <?php if($voucher->status == 'uploaded' && $voucher->paymentRequest): ?>
            <?php echo $__env->make('_partials.forms.approve-entry', [
              'url' => route('deep.telex-vouchers.approve', $cipher)
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $voucher
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('_partials.displays.activity-log', [
          'activities' => $activities, 'entity' => 'Telex Voucher'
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

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/telex-vouchers/show.blade.php ENDPATH**/ ?>