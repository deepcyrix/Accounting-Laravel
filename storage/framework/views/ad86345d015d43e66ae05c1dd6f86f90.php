<div class="text-center loader-per none" id="loader-per" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th data-column="bank-account text-center">*Amounts in <?php echo e(getCurrencyCode()); ?></th>
      <?php $__empty_1 = true; $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <th class="latest" data-column="month-header"><?php echo e($month->copy()->format("M")); ?></th>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <th rowspan="5" colspan="5"style="text-align: center;">
          <?php echo $__env->make('_partials.empty-state', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </th>
      <?php endif; ?>
    </tr>
  </thead>
  <tbody>
      <tr>
        <th data-column="bank-account">Beginning Balance</th>
        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedMonth = $month->copy()->format('Y-m-d');
            $status = $beginBalances[$formattedMonth]['status'];
          ?>
          <td data-column="bank-date">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
              <?php echo e(numReport($beginBalances[$formattedMonth]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedMonth = $month->copy()->format('Y-m-d');
            $status = $depositBalances[$formattedMonth]['status'];
          ?>
          <td data-column="bank-date">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
              <?php echo e(numReport($depositBalances[$formattedMonth]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedMonth = $month->copy()->format('Y-m-d');
            $status = $withdrawalBalances[$formattedMonth]['status'];
          ?>
          <td data-column="bank-date">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($withdrawalBalances[$formattedMonth]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
      <tr class="tfooter">
        <th data-column="bank-account" class="vertical-header-column text-muted fw-bold">Ending Balance</th>
        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedMonth = $month->copy()->format('Y-m-d');
            $status = $monthBalances[$formattedMonth]['status'];
          ?>
          <td class="total" data-column="bank-date">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
              <?php echo e(numReport($monthBalances[$formattedMonth]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
  </tbody>
</table>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/consolidated/all-bank-monthly.blade.php ENDPATH**/ ?>