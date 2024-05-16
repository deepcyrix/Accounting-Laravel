<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','ARID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('received_from','Received From'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('bank_id','Bank'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('receiver'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('amount'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('reference'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('purpose'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('received_date','Received Date'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $receipts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
          </td>
          <td class="text-primary">
            <a class="show-record" href="<?php echo e(route('deep.acknowledgement-receipts.show', encrypt($item->code))); ?>"><?php echo e($item->code); ?></a>
          </td>
          <td style="max-width: 300px;">
            <?php echo e(substr($item->received_from, 0, 20).'...'); ?>

          </td>
          <td>
            <!--Bank Column here -->
            <?php echo e(isset($item->bank) ? $item->bank->name : ''); ?>

          </td>
          <td style="max-width: 300px;">
            <?php echo e(substr($item->receiver, 0, 20).'...'); ?>

          </td>
          <td class="text-end">
            <?php echo e(monefy($item->amount)); ?>

          </td>
          <td class="text-end">
            <?php echo e($item->reference); ?>

          </td>
          <td style="max-width: 300px;">
            <?php echo e(substr($item->purpose, 0, 20).'...'); ?>

          </td>
          <td>
            <?php echo e(date('M d, Y', strtotime($item->received_date))); ?>

          </td>
          <td class="text-center"><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td class="text-center">
            <?php if(!$item->deleted_at): ?>
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update acknowledgment-receipts')): ?>
              <a class="me-1 update-record" data-id="<?php echo e($item->id); ?>" href="<?php echo e(route('deep.acknowledgement-receipts.edit',encrypt($item->code))); ?>" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete acknowledgment-receipts')): ?>
              <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.acknowledgement-receipts.destroy', $item->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
              </a>
              <?php endif; ?>
            </span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view acknowledgment-receipts')): ?>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" <?php echo e(route('deep.acknowledgement-receipts.show', encrypt($item->code))); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
            <?php endif; ?>
            <!-- End of Index Actions -->
            <?php else: ?>
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete acknowledgment-receipts')): ?>
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.acknowledgement-receipts.forceDelete', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash text-decoration-none icon"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore acknowledgment-receipts')): ?>
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.acknowledgement-receipts.restore', $item->id)); ?>"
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
      <?php echo $receipts->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/inflows/acknowledgement-receipts/table.blade.php ENDPATH**/ ?>