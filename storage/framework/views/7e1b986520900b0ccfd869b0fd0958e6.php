<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">PRID</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Requested By</th>
          <th class="dtheader">Type</th>
          <th class="dtheader">MOP</th>
          <th class="dtheader">Purpose</th>
          <th class="dtheader">Needed Date</th>
          <th class="dtheader">Total Breakdown</th>
          <th class="dtheader">Project</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $paymentRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($pr->id); ?>">
          </td>
          <td class="text-primary">
            <a href="<?php echo e(route('deep.payment-requests.show', encrypt($pr->code))); ?>"><?php echo e($pr->code); ?></a>
          </td>
          <td>
            <?php switch($pr->currentStatus()->name):
              case ('Draft'): ?>
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                <?php break; ?>
              <?php case ('For Printing'): ?>
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">For Printing</span>
                <?php break; ?>
              <?php case ('Approved/Uploaded PDF'): ?>
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Approved/Uploaded PDF</span>
                <?php break; ?>
              <?php case ('Closed'): ?>
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Approved</span>
                <?php break; ?>
              <?php case ('WT File Uploaded'): ?>
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">WT File Uploaded</span>
                <?php break; ?>
              <?php case ('Document Reviewed'): ?>
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Document Reviewed</span>
                <?php break; ?>
              <?php case ('EWT File Uploaded'): ?>
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">EWT File Uploaded</span>
                <?php break; ?>
              <?php default: ?>
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(ucwords($pr->requestor)); ?>

          </td>
          <td>
            <?php switch($pr->type):
              case ('ca'): ?>
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Cash Advance</span>
                <?php break; ?>
              <?php case ('pca'): ?>
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Project Cash Advance</span>
                <?php break; ?>
              <?php case ('re'): ?>
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Reimbursement</span>
                <?php break; ?>
              <?php case ('ip'): ?>
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Invoice Payment</span>
                <?php break; ?>
              <?php default: ?>
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php switch($pr->mop):
              case ('chv'): ?>
                <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Check Voucher</span>
                <?php break; ?>
              <?php case ('cav'): ?>
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Cash Voucher</span>
                <?php break; ?>
              <?php case ('pcv'): ?>
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Petty Cash Voucher</span>
                <?php break; ?>
              <?php case ('txv'): ?>
                <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Telex Voucher</span>
                <?php break; ?>
              <?php case ('wt'): ?>
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Wire Transfer</span>
                <?php break; ?>
              <?php default: ?>
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            <?php endswitch; ?>
          </td>
          <td>
            <?php echo e(substr($pr->purpose, 0, 20).'...'); ?>

          </td>
          <td>
            <?php echo e(date('M d, Y', strtotime($pr->req_payment_date))); ?>

          </td>
          <td class="text-end">
            <?php echo e(accting_format($pr->total_amt)); ?>

          </td>
          <td>
            <?php echo e($pr->project?->name); ?>

          </td>
          <td class="text-center"><?php echo e($pr->created_at?->diffForHumans()); ?></td>
          <td class="text-center"><?php echo e($pr->creator->full_name); ?></td>
          <td class="text-center">
            <?php if(!$pr->deleted_at): ?>
              <span class="text-nowrap">
                <?php if($pr->status == 'Draft'): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update payment-requests')): ?>
                  <a class="me-1 update-record" href="<?php echo e(route('deep.payment-requests.edit', encrypt($pr->code))); ?>" ><i class="ti ti-edit text-decoration-none"></i>
                  </a>
                  <?php endif; ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete payment-requests')): ?>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.payment-requests.destroy', $pr->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
                </a>
                <?php endif; ?>
              </span>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list payment-requests')): ?>
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical text-decoration-none"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" <?php echo e(route('deep.payment-requests.show', encrypt($pr->code))); ?>">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
              </ul>
              <?php endif; ?>
              <?php else: ?>
              <span class="text-nowrap">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('restore payment-requests')): ?>
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.payment-requests.restore', $pr->id)); ?>"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permanent-delete payment-requests')): ?>
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="<?php echo e(route('deep.payment-requests.forceDelete', $pr->id)); ?>"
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
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/payment-requests/table.blade.php ENDPATH**/ ?>