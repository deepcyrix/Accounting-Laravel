<div class="text-center loader-per none" id="loader-per" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr class="thead">
      <th data-column="bank-account">*Amounts in <?php echo e(getCurrencyCode()); ?></th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <th class="latest" data-column="week-header"><?php echo e($week->copy()->endOfWeek()->format("M d")); ?></th>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th data-column="bank-account">Beginning Balance</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $formattedWeek = $week->copy()->format('Y-m-d');
          $status = $beginBalances[$formattedWeek]['status'];
        ?>
        <td data-column="bank-date">
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($beginBalances[$formattedWeek]['balance'])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $formattedWeek = $week->copy()->format('Y-m-d');
          $status = $depositBalances[$formattedWeek]['status'];
        ?>
        <td data-column="bank-date">
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($depositBalances[$formattedWeek]['balance'])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $formattedWeek = $week->copy()->format('Y-m-d');
          $status = $withdrawalBalances[$formattedWeek]['status'];
        ?>
        <td data-column="bank-date">
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($withdrawalBalances[$formattedWeek]['balance'])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <tr class="tfooter">
      <th data-column="bank-account" class="vertical-header-column text-muted fw-bold">Ending Balance</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $formattedWeek = $week->copy()->format('Y-m-d');
          $status = $weekBalances[$formattedWeek]['status'];
        ?>
        <td class="total" data-column="bank-date">
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($weekBalances[$formattedWeek]['balance'])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
  </tbody>
</table>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/consolidated/all-bank-weekly.blade.php ENDPATH**/ ?>