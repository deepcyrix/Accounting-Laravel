<style>
.table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
th:nth-child(1),
td:nth-child(1) {
  position: -webkit-sticky;
  position: sticky;
  left: 0;
  z-index: 10;
  border-right: 0px solid #ccd6e6;
  color: #2487c8;
  font-weight: normal;
  background-color: white;
  box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
  padding-right: 2em;
}

</style>
<div class="card">
  <div class="table-scroll">
    <table class="table card-table table-vcenter table-responsive text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px;" type="checkbox" aria-label="Select all records"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','ARID'));?></th>
          <th class="dtheader">Status</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('received_from','Received From'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('bank_id','Bank'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('receiver'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('amount'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('reference'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('purpose'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('received_date','Received Date'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $receipts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="text-primary">
            <input class="form-check-input m-0 align-middle my-0" style="margin-right: 12px !important;" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
            <?php if($item->deleted_at): ?>
            <?php echo e($item->code); ?>

            <?php else: ?>
            <a class="show-record" href="<?php echo e(route('portal.acknowledgement-receipts.show', encrypt($item->code))); ?>"><?php echo e($item->code); ?></a>
            <?php endif; ?>
          </td>
          <td>
            <?php switch($item->currentStatus()->name):
            case ('Draft'): ?>
              <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
              <?php break; ?>
            <?php case ('Pending'): ?>
              <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Pending</span>
              <?php break; ?>
            <?php case ('Received'): ?>
              <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Received</span>
              <?php break; ?>
            <?php default: ?>
              <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
          <?php endswitch; ?>
          </td>
          <td style="max-width: 300px;">
            <?php echo e(substr($item->received_from, 0, 20).'...'); ?>

          </td>
          <td>
            <?php echo e(isset($item->bank) ? $item->bank->name : ''); ?>

          </td>
          <td style="max-width: 300px;">
            <?php echo e(substr($item->receiver, 0, 20).'...'); ?>

          </td>
          <td style="max-width: 50px;" class="text-end">
            <?php echo e($item->moneyable?->iso_code ?? 'PHP'); ?>

          </td>
          <td class="text-end">
            <?php echo e(accting_format($item->amount)); ?>

          </td>
          <td>
            <?php echo e($item->reference); ?>

          </td>
          <td style="max-width: 300px;">
            <?php echo e(substr($item->purpose, 0, 20).'...'); ?>

          </td>
          <td>
            <?php echo e(date('M d, Y', strtotime($item->received_date))); ?>

          </td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td><?php echo e($item->creator?->full_name); ?></td>
          <td class="text-end">
            <?php if(!$item->deleted_at): ?>
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              <?php if($item->currentStatus()->name == 'Draft'): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update acknowledgment-receipts')): ?>
                <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="<?php echo e($item->id); ?>" href="<?php echo e(route('portal.acknowledgement-receipts.edit',encrypt($item->code))); ?>" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update acknowledgment-receipts')): ?>
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
              <?php else: ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update acknowledgment-receipts')): ?>
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update acknowledgment-receipts')): ?>
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                <?php endif; ?>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete acknowledgment-receipts')): ?>
              <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.acknowledgement-receipts.destroy', $item->id)); ?>"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete acknowledgment-receipts')): ?>
              <a class="me-1 delete-recordn disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
            </span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view acknowledgment-receipts')): ?>
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-decoration-none" href=" <?php echo e(route('portal.acknowledgement-receipts.show', encrypt($item->code))); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li>
                <?php echo $__env->make('_partials.copy-row', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </li>
            </ul>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('view acknowledgment-receipts')): ?>
            <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <?php endif; ?>
            <!-- End of Index Actions -->
            <?php else: ?>
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete acknowledgment-receipts')): ?>
                <a class="me-1 delete-record text-decoration-none cursor-pointer" 
                  data-url="<?php echo e(route('portal.acknowledgement-receipts.forceDelete', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('permanent-delete acknowledgment-receipts')): ?>
                <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed" >
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore acknowledgment-receipts')): ?>
                <a class="me-1 restore-record text-decoration-none cursor-pointer"
                  data-url="<?php echo e(route('portal.acknowledgement-receipts.restore', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('restore acknowledgment-receipts')): ?>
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
          <td colspan="14" class="text-center">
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
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/acknowledgement-receipts/table.blade.php ENDPATH**/ ?>