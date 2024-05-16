<?php $__env->startSection('title', 'Budget Allocation Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
  <div class="row">

    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          
        </div>
      </div>
      <!-- /statuses -->
      <div id="outflows-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

          <section id="doc-title">
            <h1 class="text-center">BUDGET ALLOCATION FORM</h1>
            <div id="doc-id" class="text-center mb-3"><strong>Allocation No. <u><?php echo e($allocation->code); ?></u></strong></div>
          </section>

          <section id="prf-body" class="outflow-body px-5">
            <div class="table-responsive px-2">
              <table id="tbl-info" class="table-vcenter">
                <tbody>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                    <td class="col"><?php echo e($allocation->requestor); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
                    <td class="col"><?php echo e(date('M d, Y', strtotime($allocation->request_date))); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Approximate Date:</label></td>
                    <td class="col"><?php echo e(date('M d, Y', strtotime($allocation->approx_date))); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Frequency:</label></td>
                    <td class="col"><?php echo e(ucfirst($allocation->frequency)); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Applicable Period:</label></td>
                    <td class="col">
                      <?php echo e(date('M d, Y', strtotime($allocation->start_date))); ?> -
                      <?php echo e(date('M d, Y', strtotime($allocation->end_date))); ?>

                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                    <td class="col"><?php echo e($allocation->purpose); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Payee Name:</label></td>
                    <td class="col"><?php echo e($allocation->payee?->entry); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Expense Description and Breakdown:
                      (as applicable)</label>
                    </td>
                    <td class="col">
                      <div class="row px-2">
                        <table id="tbl-exp-breakdown" class="w-100">
                          <thead>
                            <tr>
                              <th>SD ID</th>
                              <th>Expense Item</th>
                              <th>Amount</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $allocation->allocationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                              <td>SD<?php echo e($ai->code); ?></td>
                              <td><?php echo e($ai->allocation_item); ?></td>
                              <td class="text-end"><?php echo e(monefy($ai->approx_amt, getDocSymbol($ai))); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="3" class="text-center">No expense breakdown</td></tr>
                            <?php endif; ?>
                          </tbody>
                        </table>
                        <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                          <span class="pe-4">Total Amount Requested:</span>
                          <span id="prf-total-amt"><?php echo e(monefy($allocation->total_amt, getDocSymbol($allocation))); ?></span>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Status:</label></td>
                    <td class="col"><?php echo e(ucfirst($allocation->status)); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Notes:</label></td>
                    <td class="col"><?php echo e($allocation->notes); ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>
          <div class="row d-flex justify-content-center">
            <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $allocation], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
      <div class="col-md-6 col-lg-12">

        <?php if($allocation->status == 'active'): ?>
          <?php echo $__env->make('_partials.forms.file-upload', [
            'url' => route('portal.budget-allocations.upload', $cipher),
            'entity' => 'Budget Allocation'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php if($allocation->status == 'draft'): ?>
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <a href="<?php echo e(route('portal.budget-allocations.edit', ['id' => $cipher, 'type' => $allocation->frequency])); ?>"
                    class="btn btn-outline-primary mb-1 update-record">
                    <i class="ti ti-edit icon"></i>
                    <span>
                        Edit Entry
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php echo $__env->make('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $allocation
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print budget-allocations')): ?>
          <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Budget Allocation'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/budget-allocations/show.blade.php ENDPATH**/ ?>