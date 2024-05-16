<table>
  <thead>
    <tr>
        <th>BAID</th>
        <th>Organization ID</th>
        <th>Organization</th>
        <th>Status</th>
        <th>Date</th>
        <th>Requestor</th>
        <th>Purpose</th>
        <th>Payee</th>
        <th>Project</th>
        <th>Total Amount</th>
        <th>Notes</th>
        <th>BAID Item Name</th>
        <th>BAID Item Amount</th>
        <th>Form File</th>
        <th>Creator</th>
        <th>Created At</th>
        <th>Last Udpate</th>
    </tr>
  </thead>
  <tbody>
    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php $__currentLoopData = $row->allocationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td><?php echo e($row->code); ?></td>
          <td><?php echo e($row->organization->code); ?></td>
          <td><?php echo e($row->organization->name); ?></td>
          <?php switch($row->status):
            case ('draft'): ?>
              <td>Draft</td>
              <?php break; ?>
            <?php case ('processed'): ?>
              <td>Completed</td>
              <?php break; ?>
            <?php case ('active'): ?>
              <td>Ongoing</td>
              <?php break; ?>
            <?php default: ?>
              <td>None</td>
          <?php endswitch; ?>
          <td><?php echo e($row->request_date ? date('m/d/Y', strtotime($row->request_date)) : null); ?></td>
          <td><?php echo e($row->requestor); ?></td>
          <td><?php echo e($row->purpose); ?></td>
          <td><?php echo e($row->payee->entry); ?></td>
          <td><?php echo e($row->project?->name); ?></td>
          <td><?php echo e($row->total_amt); ?></td>
          <td><?php echo e($row->notes); ?></td>
          <td><?php echo e($item->allocation_item); ?></td>
          <td><?php echo e($item->approx_amt); ?></td>
          <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
          <td><?php echo e($row->creator->full_name); ?></td>
          <td><?php echo e(date('m/d/Y H:i A', strtotime($item->created_at))); ?></td>
          <td><?php echo e(date('m/d/Y H:i A', strtotime($item->updated_at))); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/outflows/budget-allocations.blade.php ENDPATH**/ ?>