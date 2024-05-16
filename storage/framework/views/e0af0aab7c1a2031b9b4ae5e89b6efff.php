<table>
  <thead>
    <tr>
        <th>CAVID</th>
        <th>Organization ID</th>
        <th>Organization</th>
        <th>Status</th>
        <th>Date</th>
        <th>Address</th>
        <th>PRID</th>
        <th>Payee</th>
        <th>Total Amount Requested</th>
        <th>Receiver</th>
        <th>CAV Item Name</th>
        <th>CAV Item Amount</th>
        <th>Creator</th>
        <th>Date Drafted</th>
        <th>Date Submitted</th>
        <th>Form File</th>
        <th>Created At</th>
        <th>Last Update</th>
    </tr>
  </thead>
  <tbody>
    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php $__currentLoopData = $row->cashItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cvi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td><?php echo e($row->code); ?></td>
          <td><?php echo e($row->organization->code); ?></td>
          <td><?php echo e($row->organization->name); ?></td>
          <td><?php echo e($row->status); ?></td>
          <td><?php echo e($row->date ? date('m/d/Y', strtotime($row->date)) : null); ?></td>
          <td><?php echo e($row->address); ?></td>
          <td><?php echo e($row->paymentRequest ? $row->paymentRequest->code : null); ?></td>
          <td><?php echo e($row->payee->entry); ?></td>
          <td><?php echo e($row->total_amt); ?></td>
          <td><?php echo e($row->receiver ?? null); ?></td>
          <td><?php echo e($cvi->name); ?></td>
          <td><?php echo e($cvi->amt); ?></td>
          <td><?php echo e($row->creator->full_name); ?></td>
          <td><?php echo e($row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null); ?></td>
          <td><?php echo e($row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null); ?></td>
          <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
          <td><?php echo e(date('m/d/Y H:i A', strtotime($cvi->created_at))); ?></td>
          <td><?php echo e(date('m/d/Y H:i A', strtotime($cvi->updated_at))); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/outflows/cash-vouchers.blade.php ENDPATH**/ ?>