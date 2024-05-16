<?php $__env->startSection('title', 'Other Inflow Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/dropdown-tree.css')); ?>">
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
      <div class="col-lg-9 mb-3">
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">OTHER INFLOW</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-4">
              </div>
              <div class="col-4 text-right">
                 <strong class="trlabel">OT No. <?php echo e($ot->code); ?></strong>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project:</td>
                        <td class="col-8 p-1">
                          <?php echo e($ot->project?->name); ?>

                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Customer:</td>
                        <td class="col-8 p-1">
                          <?php echo e($ot->customer?->entry ?? '-'); ?>

                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Description:</td>
                        <td class="col-8 p-1">
                          <?php echo e($ot->description); ?>

                        </td>
                      </tr>
                      <?php if($ot->frequency == 'onetime'): ?>
                      <tr>
                        <td class="col-4 trlabel ps-2">Expected Date:</td>
                        <td class="col-8 p-1">
                          <?php echo e(date('M d, Y', strtotime($ot->expected_date))); ?>

                        </td>
                      </tr>
                      <?php else: ?>
                      <tr>
                        <td class="col-4 trlabel ps-2">Applicable Period:</td>
                        <td class="col-8 p-1">
                          <?php echo e(date('M d, Y', strtotime($ot->start_date))); ?> -
                          <?php echo e(date('M d, Y', strtotime($ot->end_date))); ?>

                        </td>
                      </tr>
                      <?php endif; ?>
                      <tr>
                        <td class="col-4 trlabel ps-2">Inflow Breakdown:</td>
                        <td class="col-8 p-1">
                          <div class="row">
                            <div class="col-6 fw-bold">Item</div>
                            <div class="col-3 fw-bold">SD ID</div>
                            <div class="col-3 fw-bold text-end">Amount</div>
                          </div>
                          <hr class="m-0 mt-0">
                          <?php $__currentLoopData = $ot->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="row">
                              <div class="col-6"><?php echo e($pri->inflow_item); ?></div>
                              <div class="col-3">SD<?php echo e($pri->code); ?></div>
                              <div class="col-3 text-end"><?php echo e(monefy($pri->expected_amt, getDocSymbol($pri))); ?></div>
                            </div>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          <hr class="m-0 mt-0">
                          <div class="row">
                            
                            <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                            <div class="col-3 text-end" style="border-bottom-style: double;">
                              <?php echo e(monefy($ot->total_expected_amt, getDocSymbol($ot))); ?>

                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Frequency:</td>
                        <td class="col-8 p-1">
                          <?php echo e(ucfirst($ot->frequency)); ?>

                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:</td>
                        <td class="col-8 p-1">
                          <?php echo e($ot->notes); ?>

                        </td>
                      </tr>
                      <?php if($ot->actual_amt > 0): ?>
                        <tr>
                          <td class="col-4 trlabel ps-2">Actual Amount:</td>
                          <td class="col-8 p-1">
                            <?php echo e(monefy($ot->actual_amt, getDocSymbol($ot))); ?>

                          </td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>

            <div class="row mb-3 mt-4">
              <div class="col-1"></div>
              <div class="col-10">
                <table class="table table-borderless">
                  <tr>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Prepared By:</label>
                            <strong><?php echo e($ot->creator?->full_name); ?></strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Status: </label>
                            <strong><?php echo e(ucfirst($ot->status)); ?></strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Received date: </label>
                            <strong><?php echo e($ot->formattedReceivedDate); ?></strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </div>
              <div class="col-1"></div>
            </div>

            <div class="row d-flex justify-content-center text-center">
              <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $ot], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
        <?php if($ot->status == 'active'): ?>
          <?php echo $__env->make('_partials.forms.file-upload', [
            'url' => route('portal.other-inflows.upload',encrypt($ot->code)),
            'entity' => 'Other Inflow'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php elseif($ot->status == 'received' && $ot->received_date == null): ?>
          <?php echo $__env->make('_partials.forms.mark-as-received', [
            'url' => route('portal.other-inflows.received',encrypt($ot->code)),
            'entity' => 'Other Inflow'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($ot->status == 'draft'): ?>
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <a href="<?php echo e(route('portal.other-inflows.edit', ['cipher' => encrypt($ot->code), 'type' => $ot->frequency])); ?>"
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
          'folder' => 'Inflows',
          'model' => $ot
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print other-inflows')): ?>
          <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Other Inflow'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('vendor-scripts'); ?>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-loadprint.js')); ?>"></script>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-dynamic-text.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  $("#project_id").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/other-inflows/show.blade.php ENDPATH**/ ?>