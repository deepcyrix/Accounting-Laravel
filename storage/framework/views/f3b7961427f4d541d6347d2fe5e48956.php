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
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all records"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code', 'PRID'));?></th>
          <th class="dtheader">Status</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('requestor', 'Requested By'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('type', 'Type'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('mop', 'MOP'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('purpose', 'Purpose'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('req_payment_date', 'Needed Date'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('total_amt', 'Total Amount'));?></th>
          <th class="dtheader">Project</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('creator_id', 'Created By'));?></th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $paymentRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="text-primary">
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
            <?php if($item->deleted_at): ?>
            <?php echo e($item->code); ?>

            <?php else: ?>
            <a href="<?php echo e(route('portal.payment-requests.show', encrypt($item->code))); ?>"><?php echo e($item->code); ?></a>
            <?php endif; ?>
          </td>
          <td>
            <?php switch($item->currentStatus()->name):
              case ('Draft'): ?>
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                <?php break; ?>
              <?php case ('For Printing'): ?>
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                <?php break; ?>
              <?php case ('Uploaded PDF'): ?>
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Uploaded PDF</span>
                <?php break; ?>
              <?php case ('Approved'): ?>
                <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Approved</span>
                <?php break; ?>
              <?php case ('Closed'): ?>
                <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Closed</span>
                <?php break; ?>
              <?php case ('WT File Uploaded'): ?>
                <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">WT File Uploaded</span>
                <?php break; ?>
              <?php case ('Document Reviewed'): ?>
                <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Doc Reviewed</span>
                <?php break; ?>
              <?php case ('EWT File Uploaded'): ?>
                <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">With EWT File</span>
                <?php break; ?>
              <?php default: ?>
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(ucwords($item->requestor)); ?>

          </td>
          <td>
            <?php switch($item->type):
              case ('ca'): ?>
                <span class="text-capitalize">Cash Advance</span>
                <?php break; ?>
              <?php case ('pca'): ?>
                <span class="text-capitalize">Project Cash Advance</span>
                <?php break; ?>
              <?php case ('re'): ?>
                <span class="text-capitalize">Reimbursement</span>
                <?php break; ?>
              <?php case ('ip'): ?>
                <span class="text-capitalize">Invoice Payment</span>
                <?php break; ?>
              <?php default: ?>
                <span class="text-capitalize">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php switch($item->mop):
              case ('chv'): ?>
                <span class="text text-capitalize">Check Voucher</span>
                <?php break; ?>
              <?php case ('cav'): ?>
                <span class="text-capitalize">Cash Voucher</span>
                <?php break; ?>
              <?php case ('pcv'): ?>
                <span class="text-capitalize">Petty Cash Voucher</span>
                <?php break; ?>
              <?php case ('txv'): ?>
                <span class="text-capitalize">Telex Voucher</span>
                <?php break; ?>
              <?php case ('wt'): ?>
                <span class="text-capitalize">Wire Transfer</span>
                <?php break; ?>
              <?php default: ?>
                <span class="text-capitalize">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(substr($item->purpose, 0, 30).'...'); ?>

          </td>
          <td>
            <?php echo e(date('M d, Y', strtotime($item->req_payment_date))); ?>

          </td>
          <td style="max-width: 50px;" class="text-end">
            <?php echo e($item->moneyable?->iso_code ?? 'PHP'); ?>

          </td>
          <td class="text-end">
            <?php echo e(accting_format($item->total_amt)); ?>

          </td>
          <td>
            <?php echo e($item->project?->name); ?>

          </td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td>
            <?php echo e($item->creator?->full_name); ?>

          </td>
          <td class="text-end">
            <?php if(!$item->deleted_at): ?>
              <span class="text-nowrap">
                <?php if($item->status == 'Draft'): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update payment-requests')): ?>
                  <a class="me-1 update-record text-decoration-none cursor-pointer" href="<?php echo e(route('portal.payment-requests.edit', encrypt($item->code))); ?>" ><i class="ti ti-edit"></i>
                  </a>
                  <?php endif; ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update payment-requests')): ?>
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                  <?php endif; ?>
                <?php else: ?>
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete payment-requests')): ?>
                <a href="javascript:void(0);" class="text-hover text-decoration-none" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.payment-requests.destroy', $item->id)); ?>"><i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete payment-requests')): ?>
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
              </span>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list payment-requests')): ?>
              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item text-decoration-none" href=" <?php echo e(route('portal.payment-requests.show', encrypt($item->code))); ?>">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
                <li>
                  <?php echo $__env->make('_partials.copy-row', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </li>
              </ul>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('list payment-requests')): ?>
              <a class="px-0 py-2 disabled-tbl-action  cursor-not-allowed">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <?php endif; ?>
              <?php else: ?>
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore payment-requests')): ?>
                <a class="me-1 restore-record text-decoration-none cursor-pointer"
                  data-url="<?php echo e(route('portal.payment-requests.restore', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('restore payment-requests')): ?>
                <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete payment-requests')): ?>
                <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer"
                  data-url="<?php echo e(route('portal.payment-requests.forceDelete', $item->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('permanent-delete payment-requests')): ?>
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
          <td colspan="13" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $paymentRequests->render(); ?>

    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/payment-requests/table.blade.php ENDPATH**/ ?>