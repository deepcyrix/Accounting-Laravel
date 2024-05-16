
<?php $__currentLoopData = $bankAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="card pb-0 mb-3 bank-card" id="bank-acc" data-bank-account-id="<?php echo e($ba->id); ?>">
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold"><a href="<?php echo e(route(userside().'.bank-transactions.index', encrypt($ba->id))); ?>"><?php echo e($ba->bank_filter); ?></a></div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="main-table table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
                $status = $beginBalances[$formattedDay][$ba->id]['status'];
              ?>
              <td data-column="bank-ending">
                <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                  <?php echo e(numReport($beginBalances[$formattedDay][$ba->id]['balance'])); ?>

                </span>
              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $formattedDay = $day->format('Y-m-d');
                $status = $depositBalances[$formattedDay][$ba->id]['status'];
              ?>
              <td data-column="bank-ending">
                <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                  <?php echo e(numReport($depositBalances[$formattedDay][$ba->id]['balance'])); ?>

                </span>
              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $formattedDay = $day->format('Y-m-d');
                $status = $withdrawalBalances[$formattedDay][$ba->id]['status'];
              ?>
              <td data-column="bank-ending">
                <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                  <?php echo e(numReport($withdrawalBalances[$formattedDay][$ba->id]['balance'])); ?>

                </span>
              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr class="tfooter">
            <th data-column="bank-account" class="vertical-header-column fw-bold text-muted">Ending Balance</th>
            <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $formattedDay = $day->format('Y-m-d');
                $status = $dayBalances[$formattedDay][$ba->id]['status'];
              ?>
              <td class="total" data-column="bank-ending">
                <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                  <?php echo e(numReport($dayBalances[$formattedDay][$ba->id]['balance'])); ?>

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
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/perbank/daily.blade.php ENDPATH**/ ?>