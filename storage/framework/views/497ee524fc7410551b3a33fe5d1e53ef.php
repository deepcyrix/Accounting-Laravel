<div class="card mb-3">
  <div class="table-responsive">
    <table class="table  table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader ps-3"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','Invoice ID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('customer_id','Customer'));?></th>
          <th class="dtheader">Date Collected</th>
          <th class="dtheader text-end">Amount</th>
          <th class="dtheader text-center">Status</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader w-1 pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($invoice->code); ?></td>
          <td><?php echo e($invoice->customer?->entry); ?></td>
          <td><?php echo e(date('M j, Y', strtotime($invoice->histories()->first()?->created_at))); ?></td>
          <td class="text-end"><?php echo e(numReport($invoice->histories->sum('credit'))); ?></td>
          <td class="text-center">
            <?php if($invoice->overpayment): ?>
              <?php switch($invoice->overpayment->status):
                case ('unapplied'): ?>
                  <a class="badge badge-outline text-muted text-capitalize fw-normal fs-6 mb-2">
                    Unapplied
                  </a>
                  <?php break; ?>
                <?php case ('refund'): ?>
                  <a class="badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">
                    Refund
                  </a>
                  <?php break; ?>
                <?php case ('unclaimed'): ?>
                  <a class="badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">
                    Unclaimed
                  </a>
                  <?php break; ?>
                <?php default: ?>
                  <?php break; ?>
              <?php endswitch; ?>
            <?php endif; ?>
          </td>
          <td><?php echo e($invoice->overpayment?->remarks); ?></td>
          <td class="text-center pe-3">
            <span class="text-nowrap">
              <a class="me-1 update-co text-decoration-none cursor-pointer" data-bs-toggle="modal"  data-bs-target="#modal-edit-overpayments" role="button" data-url="<?php echo e(route('portal.overpayments.store', $invoice->id)); ?>" data-credit="<?php echo e($invoice->histories->sum('credit')); ?>" data-status="<?php echo e($invoice->overpayment?->status); ?>" data-remarks="<?php echo e($invoice->overpayment?->remarks); ?>"><i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="7" class="text-center">
            <?php echo $__env->make('_partials.empty-state', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>

      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="3" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total">
            <div class="ar-total-amt">
              <?php echo e(monefy($invoices->flatMap(function ($invoice) { return $invoice->histories->pluck('credit'); })->sum(), getCurrencySymbol())); ?>

            </div>
          </td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/overpayments/table.blade.php ENDPATH**/ ?>