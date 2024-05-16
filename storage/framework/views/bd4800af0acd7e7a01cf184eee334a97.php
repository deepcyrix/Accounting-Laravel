<div class="text-center none" id="loader" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label text-center pb-sm-3" rowspan="2">*Amounts in <?php echo e(getCurrencyCode()); ?></th>
      <?php $__currentLoopData = $uniqueYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <th colspan="<?php echo e($yearCounts[$year]); ?>" class="text-center"><?php echo e($year); ?></th>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <tr>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $q = $quarter->copy()->endOfQuarter()->quarter;
        ?>
        <th class="latest" data-column="bank-date"><?php echo e('Q'.$q); ?></th>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
  </thead>
  <tbody>
    <?php $__currentLoopData = $bankAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <th data-column="bank-account">
          <a href="<?php echo e(route(userside().'.bank-transactions.index', encrypt($ba->id))); ?>"><?php echo e($ba->bank_filter); ?></a>
          <?php if($ba->latestEntry?->status != 'confirmed'): ?>
            <span class="text-yellow">*</span>
          <?php endif; ?>
        </th>

        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d');
            $status = $quarterBalances[$formattedQuarterEnd][$ba->id]['status'];
          ?>
          <td data-column="bank-ending">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
              <?php echo e(numReport($quarterBalances[$formattedQuarterEnd][$ba->id]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
  <tfoot>
    <tr class="">
      <th class="vheader-label text-muted">Total</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <td class="total" data-column="bank-ending">
          <?php
            $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d');
            $status = $quarterBalances[$formattedQuarterEnd][$ba->id]['status'];
          ?>
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($totalBalances[$formattedQuarterEnd])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
  </tfoot>
</table>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/summary/quarterly.blade.php ENDPATH**/ ?>