<table>
  <thead>
  <tr>
      <th>SOID</th>
      <th>Organization</th>
      <th>Status</th>
      <th>Customer</th>
      <th>Amount</th>
      <th>Date</th>
      <th>Project</th>
      <th>Item ID</th>
      <th>Item</th>
      <th>Description</th>
      <th>Quantity</th>
      <th>Unit Cost</th>
      <th>Subtotal</th>
      <th>Breakdown</th>
      <th>Breakdown Quantity</th>
      <th>Form File</th>
      <th>Creator</th>
  </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $__currentLoopData = $row->salesOrderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php $__empty_1 = true; $__currentLoopData = $item->itemBreakdowns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e(obfuscate($row->code)); ?></td>
          <td><?php echo e($row->organization->name); ?></td>
          <td><?php echo e($row->currentStatus()->name ?? '-'); ?></td>
          <td><?php echo e(ucwords($row->customer->entry)); ?></td>
          <td><?php echo e($row->amount); ?></td>
          <td><?php echo e(date('m/d/Y', strtotime($row->date))); ?></td>
          <td><?php echo e($row->project->name); ?></td>
          <td><?php echo e(obfuscate($item->id) ?? ''); ?></td>
          <td><?php echo e($item->item ?? ''); ?></td>
          <td><?php echo e($item->description ?? ''); ?></td>
          <td><?php echo e($item->qty ?? ''); ?></td>
          <td><?php echo e($item->unit_cost ?? ''); ?></td>
          <td><?php echo e($item->amount); ?></td>
          <td><?php echo e($ib->description); ?></td> 
          <td><?php echo e($ib->qty); ?></td> 
          <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve',$row->ff_uuid) : ''); ?></td>
          <td><?php echo e($row->creator->full_name); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td><?php echo e(obfuscate($row->code)); ?></td>
          <td><?php echo e($row->organization->name); ?></td>
          <td><?php echo e($row->currentStatus()->name ?? '-'); ?></td>
          <td><?php echo e(ucwords($row->customer->entry)); ?></td>
          <td><?php echo e($row->amount); ?></td>
          <td><?php echo e(date('m/d/Y', strtotime($row->date))); ?></td>
          <td><?php echo e($row->project->name); ?></td>
          <td><?php echo e(obfuscate($item->id) ?? ''); ?></td>
          <td><?php echo e($item->item ?? ''); ?></td>
          <td><?php echo e($item->description ?? ''); ?></td>
          <td><?php echo e($item->qty ?? ''); ?></td>
          <td><?php echo e($item->unit_cost ?? ''); ?></td>
          <td><?php echo e($item->amount); ?></td>
          <td></td> 
          <td></td> 
          <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve',$row->ff_uuid) : ''); ?></td>
          <td><?php echo e($row->creator->full_name); ?></td>
        </tr>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/inflows/orders.blade.php ENDPATH**/ ?>