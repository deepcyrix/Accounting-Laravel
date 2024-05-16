<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','JOID'));?></th>
          <th class="dtheader">Status</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('customer_id','Customer'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('Currency'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('amount', 'Amount'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('date'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($jo->id); ?>">
          </td>
          <td class="text-primary">
            <a class="show-record" href="<?php echo e(route('deep.job-orders.show', encrypt($jo->code))); ?>"><?php echo e($jo->code); ?></a>
          </td>
          <td>
            <?php switch($jo->currentStatus()->name):
              case ('Draft'): ?>
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                <?php break; ?>
              <?php case ('Sent to client'): ?>
                <span class="mt-2 badge badge-outline text-cyan text-capitalize fw-normal fs-6 mb-2">Sent to client</span>
                <?php break; ?>
              <?php case ('Approved by client'): ?>
                <span class="mt-2 badge badge-outline text-lime text-capitalize fw-normal fs-6 mb-2">Approved by client</span>
                <?php break; ?>
              <?php case ('With service invoice'): ?>
                <span class="mt-2 badge badge-outline text-azure text-capitalize fw-normal fs-6 mb-2">With service invoice</span>
                <?php break; ?>
              <?php case ('Served'): ?>
                <span class="mt-2 badge badge-outline text-teal text-capitalize fw-normal fs-6 mb-2">Job order served</span>
                <?php break; ?>
              <?php default: ?>
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(ucwords($jo->customer?->entry ?? '-')); ?>

          </td>
          <td>
            <?php echo e($jo->moneyable()->currency()->iso_code); ?>

          </td>
          <td style="max-width: 300px;" class="text-end">
            <?php echo e(accting_format($jo->amount)); ?>

          </td>
          <td class="text-center">
            <?php echo e(date('M d, Y', strtotime($jo->date))); ?>

          </td>
          <td class="text-center"><?php echo e(date('M j, Y h:i A', strtotime($jo->created_at))); ?></td>
          <td class="text-center">
            <?php if(!$jo->deleted_at): ?>
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              <?php if($jo->currentStatus()->name == 'Draft'): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update salesorders')): ?>
                <a class="me-1 update-record" data-id="<?php echo e($jo->id); ?>" href="<?php echo e(route('deep.job-orders.edit',encrypt($jo->code))); ?>" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
                </a>
                <?php endif; ?>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete salesorders')): ?>
              <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.job-orders.destroy', $jo->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
              </a>
              <?php endif; ?>
            </span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view salesorders')): ?>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" <?php echo e(route('deep.job-orders.show', encrypt($jo->code))); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
            <?php endif; ?>
            <!-- End of Index Actions -->
            <?php else: ?>
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete salesorders')): ?>
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.job-orders.forceDelete', $jo->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash text-decoration-none icon"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore salesorders')): ?>
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.job-orders.restore', $jo->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat icon"></i>
                </a>
                <?php endif; ?>
              </span>
              <!--End of Archive Actions -->
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="13" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $orders->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/inflows/job-orders/table.blade.php ENDPATH**/ ?>