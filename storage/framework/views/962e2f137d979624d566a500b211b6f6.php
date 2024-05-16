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
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
</style>
<div class="card">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all records"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','BAID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('project_id','Project'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('status','Status'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('requestor','Requested By'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('purpose','Purpose'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('frequency'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('approx_date','Approximate Date'));?></th>
          <th class="dtheader text-center">Applicable Period</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('request_date','Request Date'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('total_amt','Total Breakdown'));?></th>
          <th class="dtheader">Created At</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $allocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="text-primary">
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
            <?php if($item->deleted_at): ?>
            <?php echo e($item->code); ?>

            <?php else: ?>
            <a class="show-record" href="<?php echo e(route('portal.budget-allocations.show', encrypt($item->code))); ?>"><?php echo e($item->code); ?></a>
            <?php endif; ?>
          </td>
          <td>
            <?php echo e($item->project?->name); ?>

          </td>
          <td>
            <?php switch($item->status):
              case ('draft'): ?>
                <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                <?php break; ?>
              <?php case ('processed'): ?>
                <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Completed</span>
                <?php break; ?>
              <?php case ('active'): ?>
                <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Ongoing</span>
                <?php break; ?>
              <?php default: ?>
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(ucwords($item->requestor)); ?>

          </td>
          <td>
            <?php echo e(substr($item->purpose, 0, 20).'...'); ?>

          </td>
          <td>
            <?php echo e(ucfirst($item->frequency)); ?>

          </td>
          <td class="text-center">
            <?php echo e(date('M d, Y', strtotime($item->approx_date))); ?>

          </td>
          <td class="text-center">
            <?php if($item->start_date): ?>
            <?php echo e(date('M d, Y', strtotime($item->start_date))); ?> -
            <?php echo e(date('M d, Y', strtotime($item->end_date))); ?>

            <?php else: ?>
            -
            <?php endif; ?>
          </td>
          <td>
            <?php echo e(date('M d, Y', strtotime($item->request_date))); ?>

          </td>
          <td style="max-width: 50px;" class="text-end">
            <?php echo e($item->moneyable?->iso_code ?? 'PHP'); ?>

          </td>
          <td class="text-end">
            <?php echo e(accting_format($item->total_amt)); ?>

          </td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td>
            <?php echo e($item->creator?->full_name); ?>

          </td>
          <td class="text-end">
            <?php if(!$item->deleted_at): ?>
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              <?php if($item->status == 'draft'): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update budget-allocations')): ?>
                <a class="me-1 update-record text-decoration-none cursor-pointer" href="<?php echo e(route('portal.budget-allocations.edit', ['id' => encrypt($item->code), 'type' => $item->frequency])); ?>"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update budget-allocations')): ?>
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
              <?php else: ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update budget-allocations')): ?>
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update budget-allocations')): ?>
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                <?php endif; ?>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete budget-allocations')): ?>
              <a class="delete-record text-hover text-decoration-none cursor-pointer"data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.budget-allocations.destroy', $item->id)); ?>"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete budget-allocations')): ?>
              <a class="delete-record disabled-tbl-action cursor-not-allowed" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.budget-allocations.destroy', $item->id)); ?>"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
            </span>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view budget-allocations')): ?>
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-decoration-none" href=" <?php echo e(route('portal.budget-allocations.show', encrypt($item->code))); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li>
                <?php echo $__env->make('_partials.copy-row', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </li>
            </ul>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('view budget-allocations')): ?>
            <a style="cursor:not-allowed;" class="px-0 py-2 disabled-tbl-action">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <?php endif; ?>
            <!-- End of Index Actions -->
            <?php else: ?>
            <!--Start of Archive Actions -->
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore budget-allocations')): ?>
              <a class="me-1 text-hover delete-record text-decoration-none" href="javascript:void(0);"
                data-url="<?php echo e(route('portal.budget-allocations.forceDelete', $item->id)); ?>"
                data-bs-toggle="modal" data-bs-target="#entity-delete"
                data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                <i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('restore budget-allocations')): ?>
              <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed">
                <i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete budget-allocations')): ?>
              <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                data-url="<?php echo e(route('portal.budget-allocations.restore', $item->id)); ?>"
                data-bs-toggle="modal" data-bs-target="#entity-restore"
                data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                <i class="ti ti-repeat"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('permanent-delete budget-allocations')): ?>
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
      <?php echo $allocations->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/budget-allocations/table.blade.php ENDPATH**/ ?>