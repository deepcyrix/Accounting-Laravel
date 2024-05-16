<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','INVID'));?></th>
          <th class="dtheader text-start">Status</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('project_id','Project'));?></th>
          <th class="dtheader">Percentage</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('customer_id','Customer'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('total','Amount(PHP)'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('due_date','Invoice Date'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('due_date','Due Date'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
          </td>
          <td class="text-primary">
            <a class="show-record" href="<?php echo e(route('deep.progress-billing-invoices.show',encrypt($item->code))); ?>"><?php echo e($item->code); ?></a>
          </td>
          <td class="text-start">
            <?php switch($item->currentStatus()->name):
              case ('Draft'): ?>
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                <?php break; ?>
              <?php case ('Sent to client'): ?>
                <span class="mt-2 badge badge-outline text-cyan text-capitalize fw-normal fs-6 mb-2">Sent to client</span>
                <?php break; ?>
              <?php case ('Partially collected'): ?>
                <span class="mt-2 badge badge-outline text-yellow text-capitalize fw-normal fs-6 mb-2">Partially collected</span>
                <?php break; ?>
              <?php case ('Fully collected'): ?>
                <span class="mt-2 badge badge-outline text-green text-capitalize fw-normal fs-6 mb-2"><?php echo e($item->tax_code_id? 'Tax Certificate Receivable': 'Fully collected'); ?></span>
                <?php break; ?>
              <?php case ('Tax certificate on-hand'): ?>
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Tax certificate on-hand</span>
                <?php break; ?>
              <?php default: ?>
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">Draft</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e($item?->project ? ucwords($item?->project->name) : '-'); ?>

          </td>
          <td>
            <?php echo e($item->invoiceItems()->sum('qty')); ?>%
          </td>
          <td>
            <?php echo e($item?->customer ? ucwords($item?->customer?->entry) : '-'); ?>

          </td>
          <td style="max-width: 300px;" class="text-end">
            <?php echo e(accting_format($item->total)); ?>

          </td>
          <td class="text-center">
            <?php echo e(date('M d, Y', strtotime($item->inv_date))); ?>

          </td>
          <td class="text-center">
            <?php echo e(date('M d, Y', strtotime($item->due_date))); ?>

          </td>
          <td class="text-center"><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td class="text-center">
            <?php if(!$item->deleted_at): ?>
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              <?php if($item->currentStatus()->name == 'Draft'): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update invoices')): ?>
                <a class="me-1 update-record" data-id="<?php echo e($item->id); ?>"
                  href="
                  <?php echo e(route('deep.progress-billing-invoices.edit',encrypt($item->code))); ?>

                  "
                  role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
                </a>
                <?php endif; ?>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete invoices')): ?>
              <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.progress-billing-invoices.destroy', $item->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
              </a>
              <?php endif; ?>
            </span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view invoices')): ?>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="<?php echo e(route('deep.progress-billing-invoices.show',encrypt($item->code))); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
            <?php endif; ?>
            <!-- End of Index Actions -->
            <?php else: ?>
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete invoices')): ?>
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.progress-billing-invoices.forceDelete', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash text-decoration-none icon"></i>
                  <?php endif; ?>
                </a>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore invoices')): ?>
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.progress-billing-invoices.restore', $item->id)); ?>"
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
      <?php echo $invoices->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/inflows/progress-billing-invoices/table.blade.php ENDPATH**/ ?>