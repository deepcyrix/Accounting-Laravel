<div class="text-center loader-per none" id="loader-per" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th data-column="bank-account">*Amounts in <?php echo e(getCurrencyCode()); ?></th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <th class="latest" data-column="bank-date"><?php echo e(date("M d", strtotime($day))); ?></th>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th data-column="bank-account">Beginning Balance</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $formattedDay = $day->format('Y-m-d');
          $status = $beginBalances[$formattedDay]['status'];
        ?>
        <td data-column="bank-ending">
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($beginBalances[$formattedDay]['balance'])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <tr>
      <th data-column="bank-account">Withdrawals</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $formattedDay = $day->format('Y-m-d');
          $status = $withdrawalBalances[$formattedDay]['status'];
        ?>
        <td data-column="bank-ending">
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($withdrawalBalances[$formattedDay]['balance'])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <tr>
      <th data-column="bank-account">Deposits</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $formattedDay = $day->format('Y-m-d');
          $status = $depositBalances[$formattedDay]['status'];
        ?>
        <td data-column="bank-ending">
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($depositBalances[$formattedDay]['balance'])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <tr class="tfooter">
      <th data-column="bank-account" class="text-muted fw-bold">Ending Balance</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $formattedDay = $day->format('Y-m-d');
          $status = $dayBalances[$formattedDay]['status'];
        ?>
        <td class="total" data-column="bank-ending">
          <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($dayBalances[$formattedDay]['balance'])); ?>

          </span>
        </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
  </tbody>
</table>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/consolidated/all-bank-daily.blade.php ENDPATH**/ ?>