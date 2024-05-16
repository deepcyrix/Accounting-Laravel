<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all approvers"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('name'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('position'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $approvers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($approver->id); ?>">
          </td>
          <td>
            <a href="#">
              <?php echo e($approver->code); ?>

            </a>
          </td>
          <td><?php echo e($approver->name); ?></td>
          <td><?php echo e($approver->position); ?></td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($approver->created_at))); ?></td>
          <td class="text-end">
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update approvers')): ?>
                <a class="me-1 update-approver text-decoration-none cursor-pointer" id="approver-edit" data-id="<?php echo e(encrypt($approver->id)); ?>" data-bs-toggle="modal" data-bs-target="#modal-edit-approver"><i class="ti ti-edit"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update approvers')): ?>
                <a class="me-1 update-approver disabled-tbl-action cursor-not-allowed" id="approver-edit"><i class="ti ti-edit"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete approvers')): ?>
                <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.approvers.destroy', $approver->id)); ?>"><i class="ti ti-trash"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete approvers')): ?>
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              <?php endif; ?>
            </span>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="6" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $approvers->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/approvers/table.blade.php ENDPATH**/ ?>