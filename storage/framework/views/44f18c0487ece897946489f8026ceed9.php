<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code', 'PCAID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('status'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('requestor', 'Requested By'));?></th>
          <th class="dtheader">Purpose</th>
          <th class="dtheader">Budget Amount (PHP)</th>
          <th class="dtheader">Actual Amount (PHP)</th>
          <th class="dtheader">(over)/under budget</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('payment_request_id', 'PRFID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('request_date', 'Request Date'));?></th>
          <th class="dtheader">Project</th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('creator_id', 'Created By'));?></th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $advances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $advanceEntry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($advanceEntry->id); ?>">
          </td>
          <td class="text-primary">
            <a href="<?php echo e(route('deep.project-cash-advances.show', encrypt($advanceEntry->code))); ?>"><?php echo e($advanceEntry->code); ?></a>
          </td>
          <td>
            <?php switch($advanceEntry->status):
              case ('draft'): ?>
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                <?php break; ?>
              <?php case ('submitted'): ?>
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Ready For Printing</span>
                <?php break; ?>
              <?php case ('uploaded'): ?>
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">With Uploaded PDF</span>
                <?php break; ?>
              <?php case ('liquidated'): ?>
                <span class="mt-2 badge badge-outline text-cyan text-capitalize fw-normal fs-6 mb-2">With Liquidations</span>
                <?php break; ?>
              <?php case ('approved'): ?>
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Approved/Closed</span>
                <?php break; ?>
              <?php default: ?>
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(ucwords($advanceEntry->requestor)); ?>

          </td>
          <td style="max-width: 300px;">
            <?php echo e(substr($advanceEntry->purpose, 0, 20).'...'); ?>

            
          </td>
          <td class="text-end">
            <?php echo e(accting_format($advanceEntry->budget_amt)); ?>

          </td>
          <td class="text-end">
            <?php echo e(accting_format($advanceEntry->actual_amt)); ?>

          </td>
          <td class="text-end">
            <?php if($advanceEntry->variance_value < 0): ?>
              <span class="text-danger"><i class="ti ti-arrow-narrow-down me-1"></i><?php echo e(accting_format($advanceEntry->variance_value)); ?></span>
            <?php elseif($advanceEntry->variance_value > 0): ?>
              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i><?php echo e(accting_format($advanceEntry->variance_value)); ?></span>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td>
            <?php if($advanceEntry->paymentRequest): ?>
            <strong>
              <a href="<?php echo e(route('deep.payment-requests.show', encrypt($advanceEntry->paymentRequest->code))); ?>"><?php echo e($advanceEntry->paymentRequest->code); ?></a>
            </strong>
            <?php else: ?>
            -
            <?php endif; ?>
          </td>
          <td>
            <?php echo e(date('M d, Y', strtotime($advanceEntry->request_date))); ?>

          </td>
          <td>
            <?php echo e($advanceEntry->project?->name ?? '-'); ?>

          </td>
          <td class="text-center"><?php echo e(date('M j, Y h:i A', strtotime($advanceEntry->created_at))); ?></td>
          <td class="text-center"><?php echo e($advanceEntry->creator?->full_name); ?></td>
          <td class="text-end">
            <?php if(!$advanceEntry->deleted_at): ?>
              <span class="text-nowrap">
                <?php if($advanceEntry->status == 'draft'): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update project-cash-advances')): ?>
                  <a href="<?php echo e(route('deep.project-cash-advances.edit', encrypt($advanceEntry->code))); ?>" class="me-1">
                    <i class="ti ti-edit text-decoration-none"></i>
                  </a>
                  <?php endif; ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete project-cash-advances')): ?>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.project-cash-advances.destroy', $advanceEntry->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
                </a>
                <?php endif; ?>
              </span>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view project-cash-advances')): ?>
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical text-decoration-none"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" <?php echo e(route('deep.project-cash-advances.show', encrypt($advanceEntry->code))); ?>">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
              <?php endif; ?>
            <?php else: ?>
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore project-cash-advances')): ?>
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.project-cash-advances.restore', $advanceEntry->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete project-cash-advances')): ?>
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.project-cash-advances.forceDelete', $advanceEntry->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash text-decoration-none"></i>
                </a>
                <?php endif; ?>
              </span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="14" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $advances->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/project-cash-advances/table.blade.php ENDPATH**/ ?>