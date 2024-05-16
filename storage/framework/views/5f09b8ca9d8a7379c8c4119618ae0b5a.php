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
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all records"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('label'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','FUID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('custodian_id','Custodian'));?> </th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('category'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('purpose','Purpose'));?></th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency_id', 'Currency'));?></th>
          <th class="dtheader text-end">Balance</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $fundAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td>
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="<?php echo e($record->id); ?>">
            <a href="<?php echo e(route(userside(). '.fund-transactions.index', encrypt($record->id))); ?>"><?php echo e($record->label); ?></a></td>
          <td class="text-primary">
            <a href="javascript:void(0);"><?php echo e($record->code); ?></a>
          </td>
          <td><?php echo e($record->custodian->name ?? ''); ?></td>
          <td>
            <?php switch($record->category):
              case ('revolving'): ?>
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Revolving</span>
                <?php break; ?>
              <?php case ('petty-cash'): ?>
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">Petty Cash</span>
                <?php break; ?>
              <?php default: ?>
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            <?php endswitch; ?>
          </td>
          <td><?php echo e($record->purpose); ?></td>
          <td style="max-width: 300px;" class="text-center"><?php echo e($record->currency->name); ?></td>
          <td class="text-end"><a href="<?php echo e(route(userside(). '.fund-transactions.index', encrypt($record->id))); ?>"><?php echo e(decimy($record->latest_entry?->balance)); ?></a></td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($record->created_at))); ?></td>
          <td><?php echo e($record->creator?->full_name); ?></td>
          <td class="text-end">
            <?php if(!$record->deleted_at): ?>
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update fund-accounts')): ?>
              <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="<?php echo e($record->id); ?>" data-code="<?php echo e(encrypt($record->code)); ?>" data-bs-toggle="modal" data-bs-target="#entity-add"><i class="ti ti-edit"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update fund-accounts')): ?>
              <a style="cursor:not-allowed;" class="me-1 update-record disabled-tbl-action"><i class="ti ti-edit"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete fund-accounts')): ?>
              <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route(userside().'.fund-accounts.destroy', $record->id)); ?>"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete fund-accounts')): ?>
              <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
            </span>
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view fund-transactions')): ?>
              <li><a class="dropdown-item text-decoration-none" href="<?php echo e(route(userside(). '.fund-transactions.index', encrypt($record->id))); ?>"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('view fund-transactions')): ?>
              <li><a class="dropdown-item disabled-tbl-action cursor-not-allowed"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              <?php endif; ?>
            </ul>
            <!-- End of Index Actions -->
            <?php else: ?>
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete fund-accounts')): ?>
                <a class="me-1 text-hover delete-record" href="javascript:void(0);"
                  data-url="<?php echo e(route(userside().'.other-inflows.forceDelete', $record->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash icon"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore fund-accounts')): ?>
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="<?php echo e(route(userside().'.other-inflows.restore', $record->id)); ?>"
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
          <td colspan="11" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $fundAccounts->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/funding/fund-accounts/table.blade.php ENDPATH**/ ?>