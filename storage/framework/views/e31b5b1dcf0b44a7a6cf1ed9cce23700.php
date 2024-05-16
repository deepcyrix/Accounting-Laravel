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
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all records"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code', 'PCAID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('status'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('requestor', 'Requested By'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('purpose', 'Purpose'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('budget_amt', 'Budget Amount'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('actual_amt', 'Actual Amount'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('variance_value', '(over)/under budget'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('payment_request_id', 'PRFID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('request_date', 'Request Date'));?></th>
          <th class="dtheader">Project</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('creator_id', 'Created By'));?></th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $advances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="text-primary">
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
            <?php if($item->deleted_at): ?>
            <?php echo e($item->code); ?>

            <?php else: ?>
            <a href="<?php echo e(route('portal.project-cash-advances.show', encrypt($item->code))); ?>"><?php echo e($item->code); ?></a>
            <?php endif; ?>
          </td>
          <td>
            <?php switch($item->status):
              case ('draft'): ?>
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                <?php break; ?>
              <?php case ('submitted'): ?>
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                <?php break; ?>
              <?php case ('uploaded'): ?>
                <span class="badge badge-outline text-orange text-capitalize fw-normal fs-6">Pending Liquidations</span>
                <?php break; ?>
              <?php case ('liquidated'): ?>
                <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">With Liquidations</span>
                <?php break; ?>
              <?php case ('approved'): ?>
                <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Closed</span>
                <?php break; ?>
              <?php default: ?>
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(ucwords($item->requestor)); ?>

          </td>
          <td style="max-width: 300px;">
            <?php echo e(substr($item->purpose, 0, 20).'...'); ?>

          </td>
          <td style="max-width: 50px;" class="text-end">
            <?php echo e($item->moneyable?->iso_code ?? 'PHP'); ?>

          </td>
          <td class="text-end">
            <?php echo e(accting_format($item->budget_amt)); ?>

          </td>
          <td class="text-end">
            <?php echo e(accting_format($item->actual_amt)); ?>

          </td>
          <td class="text-end">
            <?php if($item->variance_value < 0): ?>
              <span class="text-danger"><i class="ti ti-arrow-narrow-down me-1"></i><?php echo e(accting_format($item->variance_value)); ?></span>
            <?php elseif($item->variance_value > 0): ?>
              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i><?php echo e(accting_format($item->variance_value)); ?></span>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td>
            <?php if($item->payment_request_id): ?>
            <strong>
              <a href="<?php echo e(route('portal.payment-requests.show', encrypt($item->paymentRequest->code))); ?>"><?php echo e($item->paymentRequest->code); ?></a>
            </strong>
            <?php else: ?>
            -
            <?php endif; ?>
          </td>
          <td>
            <?php echo e(date('M d, Y', strtotime($item->request_date))); ?>

          </td>
          <td>
            <?php echo e($item->project?->name ?? '-'); ?>

          </td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td><?php echo e($item->creator->full_name); ?></td>
          <td class="text-end">
            <?php if(!$item->deleted_at): ?>
              <span class="text-nowrap">
                <?php if($item->status == 'draft'): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update project-cash-advances')): ?>
                  <a href="<?php echo e(route('portal.project-cash-advances.edit', encrypt($item->code))); ?>" class="me-1 text-decoration-none cursor-pointer">
                    <i class="ti ti-edit"></i>
                  </a>
                  <?php endif; ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update project-cash-advances')): ?>
                  <a class="me-1 disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-edit"></i>
                  </a>
                  <?php endif; ?>
                <?php else: ?>
                  <a class="me-1 disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-edit"></i>
                  </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete project-cash-advances')): ?>
                <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.project-cash-advances.destroy', $item->id)); ?>"><i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete project-cash-advances')): ?>
                <a class="disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
              </span>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view project-cash-advances')): ?>
              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item text-decoration-none" href="<?php echo e(route('portal.project-cash-advances.show', encrypt($item->code))); ?>">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
                <li>
                  <?php echo $__env->make('_partials.copy-row', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </li>
              </ul>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('view project-cash-advances')): ?>
              <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <?php endif; ?>
            <?php else: ?>
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore project-cash-advances')): ?>
                <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                  data-url="<?php echo e(route('portal.project-cash-advances.restore', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('restore project-cash-advances')): ?>
                <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete project-cash-advances')): ?>
                <a class="me-1 text-hover delete-record text-decoration-none cursor-pointer"
                  data-url="<?php echo e(route('portal.project-cash-advances.forceDelete', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('permanent-delete project-cash-advances')): ?>
                <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
              </span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="15" class="text-center">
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
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/project-cash-advances/table.blade.php ENDPATH**/ ?>