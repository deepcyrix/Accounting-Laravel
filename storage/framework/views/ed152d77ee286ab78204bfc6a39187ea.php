<table>
  <thead>
    <tr>
        <th>CAID</th>
        <th>Organization ID</th>
        <th>Organization</th>
        <th>Status</th>
        <th>CA Budget Amount</th>
        <th>CA Actual Amount</th>
        <th>Requestor</th>
        <?php if($project): ?>
        <th>Project</th>
        <?php endif; ?>
        <th>Purpose</th>
        <th>Request Date</th>
        <th>Variance</th>
        <th>Variance Value</th>
        <th>Payment Request</th>
        <th>Form File</th>
        <th>Creator</th>
        <th>Created At</th>
        <th>SD ID</th>
        <th>Date</th>
        <th>Liquidation Item</th>
        <th>Budget Amount</th>
        <th>Actual Amount</th>
        <th>Input Tax Type</th>
        <th>Input Tax</th>
        <th>Supplier</th>
        <th>Reference No.</th>
        <th>Item Purpose</th>
        <th>Attachment</th>
    </tr>
  </thead>
  <tbody>
    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        switch($row->status) {
            case 'submitted':
                $status = 'For Approval';
                break;
            case 'uploaded':
                $status = 'Pending Liquidation';
                break;
            case 'liquidated':
                $status = 'Liquidated';
                break;
            case 'approved':
                $status = 'Closed';
                break;
            default:
                $status = 'Draft';
        }
      ?>
      <?php $__empty_1 = true; $__currentLoopData = $row->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($row->code); ?></td>
          <td><?php echo e($row->organization->code); ?></td>
          <td><?php echo e($row->organization->name); ?></td>
          <td><?php echo e($status); ?></td>
          <td><?php echo e($row->budget_amt); ?></td>
          <td><?php echo e($row->actual_amt ? $row->actual_amt : '-'); ?></td>
          <td><?php echo e($row->requestor); ?></td>
          <?php if($project): ?>
            <td><?php echo e($row->project->name ?? '-'); ?></td>
          <?php endif; ?>
          <td><?php echo e($row->purpose ?? '-'); ?></td>
          <td><?php echo e($row->request_date ? date('m/d/Y', strtotime($row->request_date)) : '-'); ?></td>
          <td><?php echo e($row->variance ?? '-'); ?></td>
          <td><?php echo e($row->variance_value ?? '-'); ?></td>
          <td><?php echo e($row->paymentRequest ? $row->paymentRequest->code : '-'); ?></td>
          <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
          <td><?php echo e($row->creator->full_name); ?></td>
          <td><?php echo e($row->created_at ? date('m/d/Y H:i A', strtotime($lq->created_at)) : '-'); ?></td>
          <td><?php echo e($lq->code ?? '-'); ?></td>
          <td><?php echo e($lq->date ? date('m/d/Y', strtotime($lq->date)) : '-'); ?></td>
          <td><?php echo e($lq->budget_item ?? '-'); ?></td>
          <td><?php echo e($lq->budget_amt ?? '-'); ?></td>
          <td><?php echo e($lq->actual_amt ? $lq->actual_amt : '-'); ?></td>
          <td><?php echo e($lq->input_tax_type ? inputTaxType($lq->input_tax_type) : '-'); ?></td>
          <td><?php echo e($lq->input_tax ?? '-'); ?></td>
          <td><?php echo e($lq->supplier ?? '-'); ?></td>
          <td><?php echo e($lq->ref_no ?? '-'); ?></td>
          <td><?php echo e($lq->purpose ?? '-'); ?></td>
          <td><?php echo e($lq->attachments->first()?->uuid ? route('portal.media-files.retrieve', $lq->attachments->first()->uuid) : '-'); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td><?php echo e($row->code); ?></td>
          <td><?php echo e($row->organization->code); ?></td>
          <td><?php echo e($row->organization->name); ?></td>
          <td><?php echo e($status); ?></td>
          <td><?php echo e($row->budget_amt); ?></td>
          <td><?php echo e($row->actual_amt ? $row->actual_amt : '-'); ?></td>
          <td><?php echo e($row->requestor); ?></td>
          <?php if($project): ?>
            <td><?php echo e($row->project->name ?? '-'); ?></td>
          <?php endif; ?>
          <td><?php echo e($row->purpose ?? '-'); ?></td>
          <td><?php echo e($row->request_date ? date('m/d/Y', strtotime($row->request_date)) : '-'); ?></td>
          <td><?php echo e($row->variance ?? '-'); ?></td>
          <td><?php echo e($row->variance_value ?? '-'); ?></td>
          <td><?php echo e($row->paymentRequest ? $row->paymentRequest->code : '-'); ?></td>
          <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
          <td><?php echo e($row->creator->full_name); ?></td>
          <td><?php echo e($row->created_at ? date('m/d/Y H:i A', strtotime($lq->created_at)) : '-'); ?></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      <?php endif; ?>
      
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/outflows/advances.blade.php ENDPATH**/ ?>