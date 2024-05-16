<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('name'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('amount', 'Contract Price'));?></th>
          <th class="dtheader">Customer</th>
          <th class="dtheader">Vendor</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('status'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('remarks'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($record->id); ?>">
          </td>
          <td>
            <a href="<?php echo e(route('portal.projects.show', encrypt($record->code))); ?>">
              <?php echo e($record->code); ?>

            </a>
          </td>
          <td><?php echo e($record->name); ?></td>
          <td style="max-width: 50px;" class="text-end">
            <?php echo e($item->moneyable?->iso_code ?? 'PHP'); ?>

          </td>
          <td class="text-end"><?php echo e(decimy($record->amount)); ?></td>
          <td><?php echo e($record->customer?->entry); ?></td>
          <td><?php echo e($record->vendor?->entry); ?></td>
          <td><?php echo e(kebabToWords($record->status)); ?></td>
          <td><?php echo e($record->remarks); ?></td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($record->created_at))); ?></td>
          <td class="text-end">
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update projects')): ?>
                <a class="me-1 project-edit text-decoration-none cursor-pointer" id="project-edit" data-id="<?php echo e($record->id); ?>" data-cipher="<?php echo e(encrypt($record->code)); ?>" data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-edit"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update projects')): ?>
                <a class="me-1 project-edit disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete projects')): ?>
                <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.projects.destroy', $record->id)); ?>"><i class="ti ti-trash"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete projects')): ?>
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              <?php endif; ?>
            </span>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="11" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $projects->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/projects/table.blade.php ENDPATH**/ ?>