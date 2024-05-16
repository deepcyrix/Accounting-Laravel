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
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('bank_id','Bank'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code', 'Code'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('account_number','Account Number'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('routing_number','Routing Number'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency_id', 'Currency'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('balance'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $bankAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bankAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td>
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="<?php echo e($bankAccount->id); ?>">
            <a href="<?php echo e(route(userside(). '.bank-transactions.index', encrypt($bankAccount->id))); ?>"><?php echo e($bankAccount->label); ?></a></td>
          <td><?php echo e($bankAccount->bank->name); ?></td>
          <td>
            <?php if($bankAccount->status == 'active'): ?>
            <a href="<?php echo e(route(userside(). '.bank-transactions.index', encrypt($bankAccount->id))); ?>">
              <span class="badge bg-lime-lt"><?php echo e($bankAccount->bank_filter); ?></span></a>
            <?php endif; ?>
            <?php if($bankAccount->status == 'inactive'): ?>
            <a href="<?php echo e(route(userside(). '.bank-transactions.index', encrypt($bankAccount->id))); ?>">
              <span class="badge bg-muted-lt"><?php echo e($bankAccount->bank_filter); ?></span></a>
            <?php endif; ?>
            <?php if($bankAccount->status == 'closed'): ?>
            <a href="<?php echo e(route(userside(). '.bank-transactions.index', encrypt($bankAccount->id))); ?>">
              <span class="badge bg-pink-lt"><?php echo e($bankAccount->bank_filter); ?></span></a>
            <?php endif; ?>
          </td>
          <td><?php echo e('*****' . substr(decrypt($bankAccount->account_number), -4)); ?></td>
          <td><?php echo e($bankAccount->routing_number); ?></td>
          <td><?php echo e($bankAccount->currency?->country_symbol); ?></td>
          <td class="text-end"><a href="<?php echo e(route(userside(). '.bank-transactions.index', encrypt($bankAccount->id))); ?>"><?php echo e(decimy($bankAccount->latest_entry?->balance)); ?></a></td>
          <td>
            <?php echo e(date('M j, Y h:i A', strtotime($bankAccount->created_at))); ?>

          </td>
          <td><?php echo e($bankAccount->creator?->full_name); ?></td>
          <td class="text-end">
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update bank-accounts')): ?>
              <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="<?php echo e($bankAccount->id); ?>" data-bs-toggle="modal" data-bs-target="#entity-add"><i class="ti ti-edit"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update bank-accounts')): ?>
              <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete bank-accounts')): ?>
              <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route(userside().'.bank-accounts.destroy', $bankAccount->id)); ?>"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete bank-accounts')): ?>
              <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              <?php endif; ?>
            </span>
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bank-transactions')): ?>
              <li><a class="dropdown-item" href="<?php echo e(route(userside(). '.bank-transactions.index', encrypt($bankAccount->id))); ?>"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('view bank-transactions')): ?>
              <li><a class="dropdown-item disabled-tbl-action cursor-not-allowed"><i class="ti ti-file-report me-1"></i>View Transactions</a></li>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bank-transactions')): ?>
              <li><a class="dropdown-item" href="<?php echo e(route(userside(). '.bank-balances.index', encrypt($bankAccount->id))); ?>"><i class="ti ti-file-report me-1"></i>Balance History</a></li>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('view bank-transactions')): ?>
              <li><a class="dropdown-item disabled-tbl-action cursor-not-allowed" href="<?php echo e(route(userside(). '.bank-balances.index', encrypt($bankAccount->id))); ?>"><i class="ti ti-file-report me-1"></i>Balance History</a></li>
              <?php endif; ?>
              <li>
                <hr class="dropdown-divider">
              </li>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update bank-accounts')): ?>
              <li>
                <form action="<?php echo e(route(userside() . '.bank-accounts.' . ($bankAccount->status == 'active' ? 'deactivate' : 'activate'), encrypt($bankAccount->id))); ?>" id="toggle-redirect-<?php echo e($bankAccount->id); ?>" method="post">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('PATCH'); ?>
                  <a href="javascript:void(0);" class="dropdown-item" style="color: <?php echo e($bankAccount->status == 'active'? 'red':'green'); ?> !important;" onclick="$('#toggle-redirect-<?php echo e($bankAccount->id); ?>').submit()"><i class="ti ti-file-symlink me-1"></i><?php echo e($bankAccount->status == 'active'? 'Deactivate': 'Reactivate'); ?> Account</a>
                </form>
              </li>
                <?php if($bankAccount->status != 'closed'): ?>
                <li>
                  <form action="<?php echo e(route(userside(). '.bank-accounts.close', encrypt($bankAccount->id))); ?>" id="toggle-redirectx-<?php echo e($bankAccount->id); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <a href="javascript:void(0);" class="dropdown-item" style="color: red !important;" onclick="$('#toggle-redirectx-<?php echo e($bankAccount->id); ?>').submit()"><i class="ti ti-file-symlink me-1"></i>Close Account</a>
                  </form>
                </li>
                <?php endif; ?>
              <?php endif; ?>
            </ul>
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
      <?php echo $bankAccounts->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/banking/accounts/table.blade.php ENDPATH**/ ?>