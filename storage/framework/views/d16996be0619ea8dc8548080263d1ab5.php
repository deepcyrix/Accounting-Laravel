<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','BAID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('project_id','Project'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('status','Status'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('requestor','Requested By'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('purpose','Purpose'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('frequency'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('approx_date','Approximate Date'));?></th>
          <th class="dtheader text-center">Applicable Period</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('request_date','Request Date'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('total_amt','Total Breakdown (PHP)'));?></th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $allocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($record->id); ?>">
          </td>
          <td class="text-primary">
            <a class="show-record" href="<?php echo e(route('deep.budget-allocations.show', encrypt($record->code))); ?>"><?php echo e($record->code); ?></a>
          </td>
          <td>
            <?php echo e($record->project?->name); ?>

          </td>
          <td>
            <?php switch($record->status):
              case ('processed'): ?>
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Processed</span>
                <?php break; ?>
              <?php case ('active'): ?>
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Active</span>
                <?php break; ?>
              <?php default: ?>
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(ucwords($record->requestor)); ?>

          </td>
          <td>
            <?php echo e(substr($record->purpose, 0, 20).'...'); ?>

          </td>
          <td>
            <?php echo e(ucfirst($record->frequency)); ?>

          </td>
          <td class="text-center">
            <?php echo e(date('M d, Y', strtotime($record->approx_date))); ?>

          </td>
          <td class="text-center">
            <?php if($record->start_date): ?>
            <?php echo e(date('M d, Y', strtotime($record->start_date))); ?> -
            <?php echo e(date('M d, Y', strtotime($record->end_date))); ?>

            <?php else: ?>
            -
            <?php endif; ?>
          </td>
          <td>
            <?php echo e(date('M d, Y', strtotime($record->request_date))); ?>

          </td>
          <td class="text-end">
            <?php echo e(accting_format($record->total_amt)); ?>

          </td>
          <td class="text-center"><?php echo e(date('M j, Y h:i A', strtotime($record->created_at))); ?></td>
          <td class="text-center"><?php echo e($record->creator->full_name); ?></td>
          <td class="text-center">
            <?php if(!$record->deleted_at): ?>
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              <?php if($record->status == 'active'): ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update budget-allocations')): ?>
              <a class="me-1 update-record" href="<?php echo e(route('deep.budget-allocations.edit', encrypt($record->code))); ?>"><i class="ti ti-edit text-decoration-none"></i>
              </a>
              <?php endif; ?>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete budget-allocations')): ?>
              <a class="delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.budget-allocations.destroy', $record->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
              </a>
              <?php endif; ?>
            </span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view budget-allocations')): ?>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" <?php echo e(route('deep.budget-allocations.show', encrypt($record->code))); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
            <?php endif; ?>
            <!-- End of Index Actions -->
            <?php else: ?>
            <!--Start of Archive Actions -->
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore budget-allocations')): ?>
              <a class="me-1 delete-record" href="javascript:void(0);"
                data-url="<?php echo e(route('deep.budget-allocations.forceDelete', $record->id)); ?>"
                data-bs-toggle="modal" data-bs-target="#entity-delete"
                data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                <i class="ti ti-trash text-decoration-none icon"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete budget-allocations')): ?>
              <a class="me-1 restore-record" href="javascript:void(0);"
                data-url="<?php echo e(route('deep.budget-allocations.restore', $record->id)); ?>"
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
          <td colspan="14" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $allocations->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/budget-allocations/table.blade.php ENDPATH**/ ?>