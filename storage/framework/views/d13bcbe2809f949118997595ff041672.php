<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code', 'ID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('name'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('position'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('email'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('contact_num', 'Contact Number'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?> </th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $custodians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $custodian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($custodian->id); ?>">
          </td>
          <td><?php echo e($custodian->code); ?></td>
          <td><?php echo e($custodian->name); ?></td>
          <td><?php echo e($custodian->position); ?></td>
          <td><?php echo e($custodian->email); ?></td>
          <td><?php echo e($custodian->contact_num); ?></td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($custodian->created_at))); ?>

          <td><?php echo e($custodian->creator?->full_name); ?></td>
          <td class="text-end">
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update custodians')): ?>
              <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="<?php echo e($custodian->id); ?>" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update custodians')): ?>
              <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete custodians')): ?>
              <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route(userside().'.custodians.destroy', $custodian->id)); ?>"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete custodians')): ?>
              <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
            </span>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="9" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $custodians->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/funding/custodians/table.blade.php ENDPATH**/ ?>