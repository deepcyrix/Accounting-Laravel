<table>
  <thead>
  <tr>
      <th>Bank Account</th>
      <th>Code</th>
      <th>Transaction Date</th>
      <th>Description</th>
      <th>Withdrawal</th>
      <th>Deposit</th>
      <th>VAT Input</th>
      <th>VAT Output</th>
      <th>Reference</th>
      <th>Remarks</th>
      <th>Balance</th>
      <th>Bank Statement File</th>
  </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
          <td><?php echo e($row->bankAccount->bank_filter); ?></td>
          <td><?php echo e($row->code); ?></td>
          <td><?php echo e(date('m/d/Y', strtotime($row->date))); ?></td>
          <td><?php echo e($row->desc ?? null); ?></td>
          <td><?php echo e($row->withdrawal ?? null); ?></td>
          <td><?php echo e($row->deposit ?? null); ?></td>
          <td><?php echo e($row->vat_input ?? null); ?></td>
          <td><?php echo e($row->vat_output ?? null); ?></td>
          <td><?php echo e($row->reference ?? null); ?></td>
          <td><?php echo e($row->remarks ?? null); ?></td>
          <td bgcolor="#00FFFF">
            <?php echo e($row->balance ?? null); ?>

          </td>
          <?php if($row->hasBankStatementFile()): ?>
            <td>
              <a href="<?php echo e(route('portal.media-files.retrieve', $row->hasBankStatementFile()->uuid)); ?>">
                <?php echo e(route('portal.media-files.retrieve', $row->hasBankStatementFile()->uuid)); ?>

              </a>
            </td>
          <?php else: ?>
            <td></td>
          <?php endif; ?>
      </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/banking/transactions.blade.php ENDPATH**/ ?>