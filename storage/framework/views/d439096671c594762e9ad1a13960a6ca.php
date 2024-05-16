<?php $__env->startSection('title', 'Acknowledgement Receipt Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<style type="text/css">
#ack-report-preview h1.doc-title {
  font-weight: 800;
}
#ack-code {
  font-size: 1.2em;
  font-weight: 500;
}
#ack-rep-body {
  padding: 0 4em;
}
#ack-footer {
  border-top: 2px dotted grey;
  color: grey;
}
.alert-container .alert{
      width: 100%;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9">
      <div id="ack-report-preview" class="card border-0 mb-3" >
        <div class="card-body" id="form-printable">
          <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <section id="doc-header" class="text-center pb-3">
            <h1 class="doc-title">ACKNOWLEDGEMENT RECEIPT</h1>
            <div id="ack-code"><strong>AR No. <u><?php echo e($receipt->code); ?></u></strong></div>
          </section>
          <div id="ack-rep-body">
            <section id="ar-content" class="mt-3">
              <p>Received from <strong><?php echo e($receipt->received_from); ?></strong> the total amount of <strong><?php echo e(wordify($receipt->amount)); ?> (<?php echo e(monefy($receipt->amount, getDocSymbol($receipt))); ?>)</strong> Philippine Currency (<?php echo e($receipt->bank->alias ?? ''); ?> <?php echo e($receipt->branch ?? ''); ?> #<?php echo e($receipt->reference); ?>) received on <?php echo e(date('M d, Y', strtotime($receipt->received_date))); ?> <strong><u><?php echo e($receipt->terms ? 'representing the payment of '. $receipt->terms : ''); ?></u></strong> <u><?php echo e($receipt->purpose ? ' for '.$receipt->purpose . '.': ''); ?></u></p>
            </section>

            <section id="ar-receiver" class="pt-3">
              <p>Received by:</p>
              <div class="d-flex">
                <div class="me-auto text-center">
                  <div class="name mt-4 px-4 border-top border-secondary fw-bold"><?php echo e($receipt->receiver); ?></div>
                  <div class="position"><?php echo e($receipt->receiver_position ?? ''); ?></div>
                </div>
              </div>
            </section>

            <section id="ack-date-received" class="mt-4 mb-5">
              Date Received: <span id="ack-date-received" class="fw-bold"><?php echo e(date('M d, Y', strtotime($receipt->received_date))); ?></span>
            </section>
          </div>
          <section id="ack-footer">
            <p class="pt-2"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.</p>
          </section>
          <div class="row d-flex justify-content-center text-center px-1">
            <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $receipt], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>

      </div>
    </div>
    <div class="col-md-12 col-lg-3">
    <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
        <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <?php if($receipt->currentStatus()->name == 'Draft'): ?>
      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <a href="<?php echo e(route('portal.acknowledgement-receipts.edit', encrypt($receipt->code))); ?>" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Receipt</span></a>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>
      <?php if(!$receipt->hasFormFile() && $receipt->currentStatus()->name == 'Pending'): ?>
        <?php echo $__env->make('_partials.forms.file-upload', [
          'url' => route('portal.acknowledgement-receipts.upload', encrypt($receipt->code)),
          'entity' => 'Acknowledgement Receipt'
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>


      <?php echo $__env->make('_partials.multiple-uploads', [
        'folder' => 'Inflows',
        'model' => $receipt
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print acknowledgment-receipts')): ?>
        <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
      <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Acknowledgement Receipt'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-loadprint.js')); ?>"></script>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-dynamic-text.js')); ?>"></script>
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/acknowledgement-receipts/show.blade.php ENDPATH**/ ?>