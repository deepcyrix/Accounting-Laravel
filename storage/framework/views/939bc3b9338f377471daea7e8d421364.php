<table>
  <thead>
  <tr>
      <th>OTID</th>
      <th>Organization</th>
      <th>Status</th>
      <th>Project</th>
      <th>Description</th>
      <th>Frequency</th>
      <th>Expected Date</th>
      <th>Applicable Period</th>
      <th>Item</th>
      <th>SD ID</th>
      <th>Amount</th>
      <th>Total Expected Amount</th>
      <th>Received Date</th>
      <th>Form File</th>
      <th>Creator</th>
  </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $__currentLoopData = $row->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        switch($row->status) {
          case 'active':
              $status = 'Ongoing';
              break;
          case 'received':
              $status = 'Completed';
              break;
          default:
              $status = 'Draft';
        }
      ?>
      <tr>
        <td><?php echo e(obfuscate($row->code) ?? '-'); ?></td>
        <td><?php echo e($row->organization->name); ?></td>
        <td><?php echo e($status ?? '-'); ?></td>
        <td><?php echo e($row->project->name ?? '-'); ?></td>
        <td><?php echo e($row->description); ?></td>
        <td><?php echo e($row->frequency); ?></td>
        <td><?php echo e(date('m/d/Y', strtotime($row->expected_date)) ?? '-'); ?></td>
        <td><?php echo e($row->frequency != 'onetime' ? date('M d, Y', strtotime($row->start_date)) . '-' . date('M d, Y', strtotime($row->end_date)) : '-'); ?></td>
        <td><?php echo e($item->inflow_item); ?></td>
        <td><?php echo e(obfuscate($item->code)); ?></td>
        <td><?php echo e($item->expected_amt); ?></td>
        <td><?php echo e($row->total_expected_amt ?? '-'); ?></td>
        <td><?php echo e($row->received_date != null ? date('m/d/Y', strtotime($row->received_date)) : '-'); ?></td>
        <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
        <td><?php echo e($row->creator->full_name); ?></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/inflows/other-inflows.blade.php ENDPATH**/ ?>