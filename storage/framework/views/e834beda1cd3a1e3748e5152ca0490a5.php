
  <div class="text-center loader-per none" id="loader-per" style="display:none;">
    <div class="spinner-grow text-blue" role="status"></div><br>
    Loading..
  </div>
  <table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
   <thead>
    <tr class="">
      <th class="vheader-label text-center pb-sm-3" rowspan="2">*Amounts in <?php echo e(getCurrencyCode()); ?></th>
      <?php $__currentLoopData = $uniqueYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <th colspan="<?php echo e($yearCounts[$year]); ?>" class="text-center vheader-label"><?php echo e($year); ?></th>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <tr>
        <?php $__empty_1 = true; $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php
            $q = $quarter->copy()->endOfQuarter()->quarter;
          ?>
          <th class="latest" data-column="bank-date"><?php echo e('Q'.$q); ?></th>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <td rowspan="5" colspan="5"style="text-align: center;">
            <?php echo $__env->make('_partials.empty-state', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        <?php endif; ?>
      </tr>
   </thead>
    <tbody>

      <tr>
        <th data-column="bank-account">Beginning Balance</th>
        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $status = $beginBalances[$formattedQuarter]['status'];
          ?>
          <td data-column="bank-date">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
              <?php echo e(numReport($beginBalances[$formattedQuarter]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $status = $depositBalances[$formattedQuarter]['status'];
          ?>
          <td data-column="bank-date">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
              <?php echo e(numReport($depositBalances[$formattedQuarter]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $status = $withdrawalBalances[$formattedQuarter]['status'];
          ?>
          <td data-column="bank-date">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
            <?php echo e(numReport($withdrawalBalances[$formattedQuarter]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
      <tr class="tfooter">
        <th data-column="bank-account" class="vertical-header-column text-muted fw-bold">Ending Balance</th>
        <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $status = $quarterBalances[$formattedQuarter]['status'];
          ?>
          <td class="total" data-column="bank-date">
            <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
              <?php echo e(numReport($quarterBalances[$formattedQuarter]['balance'])); ?>

            </span>
          </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
    </tbody>
  </table>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/consolidated/all-bank-quarterly.blade.php ENDPATH**/ ?>