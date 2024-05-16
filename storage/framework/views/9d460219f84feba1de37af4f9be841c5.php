<?php $__env->startSection('title', $organization->name. ' MasterList Customers'); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        <?php echo $__env->make('portal.organization._partials.masterlist-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <h2 class="mt-1 mb-4"><?php echo e($customer->entry); ?>'s Profile</h2>
          <div class="row mb-3">
            <div class="col-4">
              <div class="mb-2">
                <span class="me-1">TIN:</span>
                <?php if($customer?->tin): ?>
                  <?php echo e($customer?->tin); ?>

                <?php else: ?>
                <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                  No TIN found
                </span>
                <?php endif; ?>
              </div>
              <div class="mb-2">
                <span class="me-1">Address:</span>
                <?php if($customer->activeAddress()): ?>
                  <?php echo $customer->activeAddress()->entry ?? 'No active Address Found'; ?>

                <?php else: ?>
                  <span id="span-address" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                    No active Address Found
                  </span>
                <?php endif; ?>
              </div>
              <div class="mb-1">
                <span class="me-1">Email:</span>
                <?php if($customer->email): ?>
                  <?php echo e($customer->email); ?>

                <?php else: ?>
                  <span id="span-email" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Email Address Found</span>
                <?php endif; ?>
              </div>
              <div class="mb-1">
                <span class="me-1">Contact:</span>
                <?php if($customer->email): ?>
                  <?php echo e($customer->contact_num); ?>

                <?php else: ?>
                  <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">No Contact Number Found</span>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-auto ms-auto">
            </div>
          </div>
          <div id="tag_container">
            <h3>Project's Invoices</h3>
            <div class="card">
              <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                  <thead>
                    <tr>
                      <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
                      <th class="dtheader">ID</th>
                      <th class="dtheader">Status</th>
                      <th class="dtheader">Project</th>
                      <th class="dtheader">Customer</th>
                      <th class="dtheader">Total Paid</th>
                      <th class="dtheader">Total Gross</th>
                      <th class="dtheader text-center">Created At</th>
                    </tr>
                  </thead>
                  <tbody id="entitybody">
                    <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                      $totalx = 0;
                    ?>
                      <tr class="group group-start">
                        <td colspan="14" style="background-color: rgb(217, 231, 243); left: 0px; position: sticky;">
                          <div class="d-flex fw-bolder">
                            <?php
                              $project = $invoice->first()?->project;
                            ?>
                            <div class="text-blue">
                              <?php echo e($project?->name); ?>

                            </div>
                          </div>
                        </td>
                      </tr>
                    <?php $__currentLoopData = $invoice; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($record->id); ?>">
                        </td>
                        <td>
                          <a href="<?php echo e(route('portal.progress-billing-invoices.show',encrypt($record->code))); ?>">
                            <?php echo e($record->code); ?>

                          </a>
                        </td>
                        <td class="text-start">
                          <?php switch($record->currentStatus()->name):
                            case ('Draft'): ?>
                              <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                              <?php break; ?>
                            <?php case ('Sent to client'): ?>
                              <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent to client</span>
                              <?php break; ?>
                            <?php case ('Partially collected'): ?>
                              <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Partially collected</span>
                              <?php break; ?>
                            <?php case ('Fully collected'): ?>
                              <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Fully collected</span>
                              <?php break; ?>
                            <?php case ('Tax certificate on-hand'): ?>
                              <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Tax certificate on-hand</span>
                              <?php break; ?>
                            <?php default: ?>
                              <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">Draft</span>
                          <?php endswitch; ?>
                        </td>
                        <td><?php echo e($record->project?->name); ?></td>
                        <td><?php echo e($record->customer?->entry); ?></td>
                        <td><?php echo e($record->ptd); ?></td>
                        <td><?php echo e($record->total); ?></td>
                        <td class="text-center"><?php echo e($record->created_at?->diffForHumans()); ?></td>
                      </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                      <td colspan="10" class="text-center">
                        <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </td>
                    </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
                </div>
                <div class="px-3">
                  <?php echo $invoices->render(); ?>

                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('modals'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>

<script>

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/customers/show.blade.php ENDPATH**/ ?>