<table>
  <thead>
  <tr>
      <th>Bank</th>
      <th>Account Number</th>
      <th>Routing Number</th>
      <th>Account Type</th>
      <th>Label</th>
      <th>Currency</th>
      <th>Balance</th>
  </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><?php echo e($row->bank->name); ?></td>
        <td><?php echo e($row->bank_filter); ?></td>
        <td><?php echo e($row->routing_number); ?></td>
        <td><?php echo e($row->accountType->name); ?></td>
        <td><?php echo e($row->label); ?></td>
        <td><?php echo e($row->currency->country_symbol); ?></td>
        <td><?php echo e($row->current_balance); ?></td>
      </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/banking/bank-accounts.blade.php ENDPATH**/ ?>