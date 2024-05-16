<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','INVID'));?></th>
          <th class="dtheader text-start">Status</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('project_id','Project'));?></th>
          <th class="dtheader text-center">Percentage</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('customer_id','Customer'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('total','Amount'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('due_date','Invoice Date'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('due_date','Due Date'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
          </td>
          <td class="text-primary">
            <?php if($item->deleted_at): ?>
            <?php echo e($item->code); ?>

            <?php else: ?>
            <a class="show-record" href="<?php echo e(route('portal.progress-billing-invoices.show',encrypt($item->code))); ?>"><?php echo e($item->code); ?></a>
            <?php endif; ?>
          </td>
          <td class="text-start">
            <?php switch($item->currentStatus()->name):
              case ('Draft'): ?>
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                <?php break; ?>
              <?php case ('Sent to client'): ?>
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to client</span>
                <?php break; ?>
              <?php case ('Partially collected'): ?>
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Partially collected</span>
                <?php break; ?>
              <?php case ('Fully collected'): ?>
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Fully collected</span>
                <?php break; ?>
              <?php case ('Tax certificate on-hand'): ?>
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">Tax cert on-hand</span>
                <?php break; ?>
              <?php default: ?>
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(ucwords($item?->project->name) ?? '-'); ?>

          </td>
          <td class="text-center">
            <?php echo e($item->invoiceItems()->sum('qty')); ?>%
          </td>
          <td>
            <?php echo e(ucwords($item?->customer?->entry) ?? '-'); ?>

          </td>
          <td style="max-width: 50px;" class="text-end">
            <?php echo e($item->moneyable?->iso_code ?? 'PHP'); ?>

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
          <td><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td><?php echo e($item->creator?->full_name); ?></td>
          <td class="text-end">
            <?php if(!$item->deleted_at): ?>
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              <?php if($item->currentStatus()->name == 'Draft'): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update progress-billing-invoices')): ?>
                <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="<?php echo e($item->id); ?>"
                  href="
                  <?php echo e(route('portal.progress-billing-invoices.edit',encrypt($item->code))); ?>

                  "
                  role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update progress-billing-invoices')): ?>
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
              <?php else: ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update progress-billing-invoices')): ?>
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update progress-billing-invoices')): ?>
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                <?php endif; ?>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete progress-billing-invoices')): ?>
              <a class="me-1 text-hover delete-record text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.progress-billing-invoices.destroy', $item->id)); ?>"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete progress-billing-invoices')): ?>
              <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
            </span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view progress-billing-invoices')): ?>
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-decoration-none" href="<?php echo e(route('portal.progress-billing-invoices.show',encrypt($item->code))); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li>
                <?php echo $__env->make('_partials.copy-row', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </li>
            </ul>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('view progress-billing-invoices')): ?>
            <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <?php endif; ?>
            <!-- End of Index Actions -->
            <?php else: ?>
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete progress-billing-invoices')): ?>
                <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer"
                  data-url="<?php echo e(route('portal.progress-billing-invoices.forceDelete', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('permanent-delete progress-billing-invoices')): ?>
                <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore progress-billing-invoices')): ?>
                <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                  data-url="<?php echo e(route('portal.progress-billing-invoices.restore', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('restore progress-billing-invoices')): ?>
                <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-repeat"></i>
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
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/progress-billing-invoices/table.blade.php ENDPATH**/ ?>