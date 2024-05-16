<table>
  <thead>
  <tr>
      <th>ARID</th>
      <th>Organization</th>
      <th>Status</th>
      <th>Received From</th>
      <th>Bank</th>
      <th>Receiver</th>
      <th>Amount</th>
      <th>Reference</th>
      <th>Purpose</th>
      <th>Received Date</th>
      <th>Form File</th>
      <th>Creator</th>
  </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
      <td><?php echo e(obfuscate($row->code) ?? '-'); ?></td>
      <td><?php echo e($row->organization->name); ?></td>
      <td><?php echo e($row->currentStatus()->name ?? '-'); ?></td>
      <td><?php echo e($row->received_from ?? '-'); ?></td>
      <td><?php echo e($row->bank->name ?? '-'); ?></td>
      <td><?php echo e($row->receiver ?? '-'); ?></td>
      <td><?php echo e($row->amount ?? '-'); ?></td>
      <td><?php echo e($row->reference ?? '-'); ?></td>
      <td><?php echo e($row->purpose ?? '-'); ?></td>
      <td><?php echo e(date('m/d/Y', strtotime($row->received_date))); ?></td>
      <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
      <td><?php echo e($row->creator->full_name); ?></td>
    </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/inflows/acknowledgement-receipts.blade.php ENDPATH**/ ?>