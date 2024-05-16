
<div class="text-center none" id="loader" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label text-center">*Amounts in <?php echo e(getCurrencyCode()); ?></th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <th class="latest" data-column="bank-date"><?php echo e(date("M d", strtotime($day))); ?></th>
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

          <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $formattedDay = $day->format('Y-m-d');
              $status = $dayBalances[$formattedDay][$ba->id]['status'];
            ?>
            <td data-column="bank-ending">
              <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                <?php echo e(numReport($dayBalances[$formattedDay][$ba->id]['balance'])); ?>

              </span>
            </td>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
  <tfoot>
    <tr class="">
      <th class="vheader-label text-muted me-3">Total</th>
      <?php $__currentLoopData = $dateRange; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $formattedDay = $day->format('Y-m-d');
            $status = $dayBalances[$formattedDay][$ba->id]['status'];
          ?>
          <td class="total fw-normal" data-column="bank-ending">
              <span class="<?php echo e(($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'); ?>">
                <?php echo e(numReport($totalBalances[$formattedDay])); ?>

              </span>
          </td>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
  </tfoot>
</table>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/summary/daily.blade.php ENDPATH**/ ?>