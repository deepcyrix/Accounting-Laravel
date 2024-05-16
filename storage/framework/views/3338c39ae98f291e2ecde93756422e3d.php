<div class="card" id="form-printable">
  <div class="table-responsive">
    <table id="ar-per-cust" class="table card-table table-vcenter text-nowrap datatable">
    <thead>
        <tr>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('customer_id','Customer'));?></th>
          <th class="dtheader text-end">Current</th>
          <th class="dtheader text-end">1-30 Days</th>
          <th class="dtheader text-end">31-60 Days</th>
          <th class="dtheader text-end">61-90 Days</th>
          <th class="dtheader text-end">Over 90 Days</th>
          <th id="grand-total" class="dtheader text-end">Total</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php
            $reportDate = dateParse(request()->reportDate);
            $currentx = $item->invoices->where('due_date', '>=', $reportDate->copy()->toDateString())
              ->map(function ($item) {
                  return $item->total - $item->ptd;
              })
              ->sum();
            $days30 = $item->invoices->where('due_date', '<=', $reportDate->copy()->subDays(1)->toDateString())
                      ->where('due_date', '>=', $reportDate->copy()->subDays(30)->toDateString())
                      ->map(function ($item) {
                        return $item->total - $item->ptd;
                      })
                      ->sum();
            $days60 = $item->invoices->where('due_date', '<', $reportDate->copy()->subDays(30)->toDateString())
                      ->where('due_date', '>=', $reportDate->copy()->subDays(60)->toDateString())
                      ->map(function ($item) {
                        return $item->total - $item->ptd;
                      })
                      ->sum();
            $days90 = $item->invoices->where('due_date', '<', $reportDate->copy()->subDays(60)->toDateString())
                      ->where('due_date', '>=', $reportDate->copy()->subDays(90)->toDateString())
                      ->map(function ($item) {
                        return $item->total - $item->ptd;
                      })
                      ->sum();
            $over90 = $item->invoices->where('due_date', '<', $reportDate->copy()->subDays(90)->toDateString())
                      ->map(function ($item) {
                        return $item->total - $item->ptd;
                      })
                      ->sum();
            $grandTotal = $item->invoices
              ->map(function ($item) {
                  return $item->total - $item->ptd;
              })->sum();
          ?>

          <tr>
            <td><?php echo e($item->entry); ?></td>
            <td class="text-end"><div class="mb-3"><?php echo e($currentx > 0 ?  numReport($currentx) : ''); ?></div></td>
            <td class="text-end"><div class="mb-3"><?php echo e($days30 > 0 ? numReport($days30) : ''); ?></div></td>
            <td class="text-end"><div class="mb-3"><?php echo e($days60 > 0 ? numReport($days60) : ''); ?></div></td>
            <td class="text-end"><div class="mb-3"><?php echo e($days90 > 0 ? numReport($days90) : ''); ?></div></td>
            <td class="text-end"><div class="mb-3"><?php echo e($over90 > 0 ? numReport($over90) : ''); ?></div></td>
            <td id="grand-total" class="text-end">
              <div class="ar-total-amt"><?php echo e(monefy($grandTotal, getCurrencySymbol())); ?></div>
              <div class="text-primary fs-6"><?php echo e($grandTotal > 0 ? numReport(($grandTotal / $grand_total) * 100, 2) : 0); ?>%</div>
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

      <tfoot class="ar-totals-footer text-end">
        <tr>
          <td class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <?php $__currentLoopData = [$current, $less_thirty, $thirty_sixty, $sixty_ninety, $more_ninety]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td class="ar-total">
              <div class="ar-total-amt"><?php echo e(monefy($amount, getCurrencySymbol())); ?></div>
              <div class="text-primary fs-6">
                <?php echo e($unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0); ?>%
              </div>
            </td>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <td id="grand-total" class="ar-total">

            <div id="php-amount" class="ar-total-amt"><?php echo e(monefy($grand_total, getCurrencySymbol())); ?></div>
            <div class="text-primary fs-6">
              <?php echo e($grand_total > 0 ? numReport(($grand_total / $grand_total) * 100,2) : 0); ?>%
            </div>
          </td>
        </tr>
      </tfoot>

    </table>
  </div>
  <div class="px-3">
    <?php echo $customers->render(); ?>

  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/aging-report/per-customer/table.blade.php ENDPATH**/ ?>