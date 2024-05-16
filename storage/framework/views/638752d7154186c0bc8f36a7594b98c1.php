<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code', 'PCVID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('status'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('total_amt', 'Total Amt (PHP)'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('payor', 'Payor'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('payee', 'Payee'));?></th>
          <th class="dtheader">PRID</th>
          <th class="dtheader text-center"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $vouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pcv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($pcv->id); ?>">
          </td>
          <td class="text-primary">
            <a href="<?php echo e(route('deep.petty-cash-vouchers.show', encrypt($pcv->code))); ?>"><?php echo e($pcv->code); ?></a>
          </td>
          <td>
            <?php switch($pcv->status):
              case ('draft'): ?>
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                <?php break; ?>
              <?php case ('submitted'): ?>
                <span class="mt-2 badge badge-outline text-yellow text-capitalize fw-normal fs-6 mb-2">Ready For Printing</span>
                <?php break; ?>
              <?php case ('uploaded'): ?>
                <span class="mt-2 badge badge-outline text-lime text-capitalize fw-normal fs-6 mb-2">With Uploaded PDF</span>
                <?php break; ?>
              <?php case ('approved'): ?>
                <span class="mt-2 badge badge-outline text-teal text-capitalize fw-normal fs-6 mb-2">Approved/Closed</span>
                <?php break; ?>
              <?php default: ?>
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(accting_format($pcv->total_amt)); ?>

          </td>
          <td>
            <?php echo e($pcv->payor); ?>

          </td>
          <td>
            <?php echo e(ucwords($pcv->payee?->entry)); ?>

          </td>
          <td>
            <?php if($pcv->paymentRequest): ?>
            <strong>
              <a href="<?php echo e(route('deep.payment-requests.show', encrypt($pcv->paymentRequest->code))); ?>"><?php echo e($pcv->paymentRequest->code); ?></a>
            </strong>
            <?php else: ?>
            -
            <?php endif; ?>
          </td>
          <td class="text-center"><?php echo e($pcv->created_at?->diffForHumans()); ?></td>
          <td class="text-center"><?php echo e($pcv->creator?->full_name); ?></td>
          <td class="text-end">
            <?php if(!$pcv->deleted_at): ?>
              <span class="text-nowrap">
                <?php if($pcv->status == 'draft'): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update petty-cash-vouchers')): ?>
                  <a href="<?php echo e(route('deep.petty-cash-vouchers.edit', ['petty_cash_voucher'=>encrypt($pcv->code), 'prid'=>$pcv->paymentRequest ? encrypt($pcv->paymentRequest->code) : null])); ?>" class="me-1">
                    <i class="ti ti-edit text-decoration-none"></i>
                  </a>
                  <?php endif; ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete petty-cash-vouchers')): ?>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.petty-cash-vouchers.destroy', $pcv->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
                </a>
                <?php endif; ?>
              </span>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view petty-cash-vouchers')): ?>
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical text-decoration-none"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" <?php echo e(route('deep.petty-cash-vouchers.show', encrypt($pcv->code))); ?>">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
              <?php endif; ?>
            <?php else: ?>
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore petty-cash-vouchers')): ?>
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.petty-cash-vouchers.restore', $pcv->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete petty-cash-vouchers')): ?>
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.petty-cash-vouchers.forceDelete', $pcv->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash text-decoration-none"></i>
                </a>
                <?php endif; ?>
              </span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="10" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $vouchers->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/petty-cash-vouchers/table.blade.php ENDPATH**/ ?>