
<?php $__currentLoopData = $bankAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="card pb-0 mb-3 bank-card" data-bank-account-id="<?php echo e($ba->id); ?>">
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold"><?php echo e($ba->bank_filter); ?></div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="main-table table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $formattedQuarter = $quarter->copy()->format('Y-m-d');
                $status = $beginBalances[$formattedQuarter][$ba->id]['status'];
              ?>
              <td data-column="bank-ending">
                <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                  <?php echo e(numReport($beginBalances[$formattedQuarter][$ba->id]['balance'])); ?>

                </span>
              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $formattedQuarter = $quarter->copy()->format('Y-m-d');
                $status = $depositBalances[$formattedQuarter][$ba->id]['status'];
              ?>
              <td data-column="bank-ending">
                <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                  <?php echo e(numReport($depositBalances[$formattedQuarter][$ba->id]['balance'])); ?>

                </span>
              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $formattedQuarter = $quarter->copy()->format('Y-m-d');
                $status = $withdrawalBalances[$formattedQuarter][$ba->id]['status'];
              ?>
              <td data-column="bank-ending">
                <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                  <?php echo e(numReport($withdrawalBalances[$formattedQuarter][$ba->id]['balance'])); ?>

                </span>
              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr class="tfooter">
            <th data-column="bank-account" class="vertical-header-column text-muted fw-bold">Ending Balance</th>
            <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quarter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $formattedQuarter = $quarter->copy()->format('Y-m-d');
                $status = $quarterBalances[$formattedQuarter][$ba->id]['status'];
              ?>
              <td class="total" data-column="bank-ending">
                <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                  <?php echo e(numReport($quarterBalances[$formattedQuarter][$ba->id]['balance'])); ?>

                </span>
              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
        </tbody>
      </table>
      <div class="d-flex justify-content-center">
        <div class="text-center none loader-per" data-bank-account-id="<?php echo e($ba->id); ?>" style="display:none;">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
    </div>
    <div class="cash-pos-legend text-end my-2">
      <span class="text-yellow">*Pending Bank Update</span>
    </div>
  </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/perbank/quarterly.blade.php ENDPATH**/ ?>