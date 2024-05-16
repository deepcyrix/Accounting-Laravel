<div class="card mb-3" id="form-printable">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','INVID'));?></th>
          <th class="dtheader text-start"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('inv_date', 'Invoice Date'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('customer_id','Customer'));?></th>
          <th class="dtheader text-end">Gross Amount</th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('due_date', 'Due Date'));?></th>
          <th class="dtheader text-end">Outstanding Amount</th>
          <th class="dtheader text-center">Days Outstanding</th>
          <th class="dtheader ar-item text-end">Current</th>
          <th class="dtheader text-end">1-30 Days</th>
          <th class="dtheader text-end">31-60 Days</th>
          <th class="dtheader text-end">61-90 Days</th>
          <th class="dtheader text-end">Over 90 Days</th>
          <th id="grand-total" class="dtheader text-end">Total</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $currentDate = dateParse(request()->reportDate);
          $dueDate = Carbon\Carbon::parse($item->due_date);
          $amount = $item->total - $item->ptd;
          // $daysDifference = $dueDate->diffInDays($currentDate);
          $daysDifference = isPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) ? daysPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) : 0;
          $before30 = $daysDifference >= 1 && $daysDifference <= 30;
          $overdue30 = $daysDifference > 30 && $daysDifference <= 60;
          $overdue60 = $daysDifference > 60 && $daysDifference <= 90;
            $overdue90 = $daysDifference > 90;
        ?>
        <tr>
          <td class="text-primary">
            <a class="show-record" href="<?php echo e(route(userside().".{$item->category}-invoices.show", encrypt($item->code))); ?>"><?php echo e($item->code); ?></a>
          </td>
          <td class="text-start"><?php echo e(date('M d, Y', strtotime($item->inv_date))); ?></td>
          <td><?php echo e($item->customer ? ucwords($item->customer?->entry) : '-'); ?></td>
          <td style="max-width: 300px;" class="text-end"><?php echo e(numReport($item->total)); ?></td>
          <td><?php echo e(date('M d, Y', strtotime($item->due_date))); ?></td>
          <td class="text-end"><?php echo e(numReport($amount)); ?></td>
          <td class="text-center"><?php echo e(isPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) ? daysPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) : 0); ?></td>
          <td class="ar-item text-end"><?php echo e($currentDate->lessThanOrEqualTo($dueDate) ? numReport($amount) : ''); ?></td>
          <td class="text-end"><?php echo e($before30 ? numReport($amount) : ''); ?></td>
          <td class="text-end"><?php echo e($overdue30 ? numReport($amount) : ''); ?></td>
          <td class="text-end"><?php echo e($overdue60 ? numReport($amount) : ''); ?></td>
          <td class="text-end"><?php echo e($overdue90 ? numReport($amount) : ''); ?></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt"><?php echo e(monefy($amount, getCurrencySymbol())); ?></div>
            <div class="text-primary fs-6"><?php echo e($amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0); ?>%</div>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="13" class="text-center">
            <?php echo $__env->make('_partials.empty-state', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="3" class="subheader fs-5 text-end">
              <span class="pe-4">Total</span>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt mb-3"><?php echo e(monefy($gross_amount, getCurrencySymbol())); ?></div>
          </td>
          <td></td>
          <?php
            $percentage = $unpaid_amount > 0 ? number_format(($unpaid_amount / $unpaid_amount) * 100, 2) : 0;
          ?>
          <td class="ar-total">
            <div class="ar-total-amt"><?php echo e(monefy($unpaid_amount, getCurrencySymbol())); ?></div>
            <div class="text-primary fs-6">
              <?php echo e($percentage); ?>%
            </div>
          </td>
          <td></td>
          <?php $__currentLoopData = [$current, $less_thirty, $thirty_sixty, $sixty_ninety, $more_ninety]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td class="ar-total">
              <div class="ar-total-amt"><?php echo e(monefy($amount, getCurrencySymbol())); ?></div>
              <div class="text-primary fs-6">
                <?php echo e($unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0); ?>%
              </div>
            </td>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <td id="grand-total" class="ar-total">
            <div class="ar-total-amt last">
              <?php echo e(monefy($unpaid_amount, getCurrencySymbol())); ?>

            </div>
            <div class="text-primary last fs-6">
              <?php echo e($percentage); ?>%
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
  <div class="px-3"><?php echo $invoices->render(); ?></div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/aging-report/detailed/table.blade.php ENDPATH**/ ?>