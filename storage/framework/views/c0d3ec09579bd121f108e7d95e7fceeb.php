<table>
  <thead>
    <tr>
        <th>PRID</th>
        <th>Organization ID</th>
        <th>Organization</th>
        <th>Requestor</th>
        <th>Status</th>
        <th>Type</th>
        <th>Mode of Payment</th>
        <th>Purpose</th>
        <th>Request Date</th>
        <th>Required Payment Date</th>
        <th>Payee</th>
        <th>Total Amount Requested</th>
        <th>Special Instructions</th>
        <th>SD ID</th>
        <th>Expense Name</th>
        <th>Amount</th>
        <th>Tax Purpose</th>
        <th>Input Tax Type</th>
        <th>Input Tax</th>
        <th>Budget Item</th>
        <th>Budget Purpose</th>
        <th>Breakdown Amount</th>
        <th>Breakdown File</th>
        <th>Form File</th>
        <th>Creator</th>
        <th>Date Drafted</th>
        <th>Date Submitted</th>
        <th>Created At</th>
        <th>Last Update</th>
    </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php switch($row->type):
      case ('ca'): ?>
      <?php case ('pca'): ?>
        <?php if($row->cashAdvance?->liquidations): ?>
          <?php $__currentLoopData = $row->cashAdvance->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><?php echo e(obfuscate($row->code)); ?></td>
              <td><?php echo e(obfuscate($row->organization->code)); ?></td>
              <td><?php echo e($row->organization->name); ?></td>
              <td><?php echo e($row->requestor); ?></td>
              <td><?php echo e($row->status); ?></td>
              <td><?php echo e($prTypes[$row->type]); ?></td>
              <td><?php echo e($mops[$row->mop]); ?></td>
              <td><?php echo e($row->purpose); ?></td>
              <td><?php echo e($row->request_date ? date('m/d/Y', strtotime($row->request_date)) : null); ?></td>
              <td><?php echo e($row->req_payment_date ? date('m/d/Y', strtotime($row->req_payment_date)) : null); ?></td>
              <td><?php echo e($row->payee->entry); ?></td>
              <td><?php echo e($row->total_amt); ?></td>
              <td><?php echo e($row->instructions); ?></td>
              <td><?php echo e(obfuscate($pri->code)); ?></td>
              <td><?php echo e($pri->budget_item); ?></td>
              <td><?php echo e($pri->budget_amt); ?></td>
              <td><?php echo e($pri->purpose); ?></td>
              <td><?php echo e($pri->input_tax_type ? inputTaxType($pri->input_tax_type) : '-'); ?></td>
              <td><?php echo e($pri->input_tax ?? '-'); ?></td>
              <td><?php echo e($pri->budget_item); ?></td>
              <td><?php echo e('SD' . $pri->purpose); ?></td>
              <td><?php echo e($pri->budget_amt); ?></td>
              <td><?php echo e($pri->attachments()?->first()?->uuid ? route('portal.media-files.retrieve', $pri->attachments()->first()->uuid) : '-'); ?></td>
              <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
              <td><?php echo e($row->creator->full_name); ?></td>
              <td><?php echo e($row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null); ?></td>
              <td><?php echo e($row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null); ?></td>
              <td><?php echo e(date('m/d/Y H:i A', strtotime($row->created_at))); ?></td>
              <td><?php echo e(date('m/d/Y H:i A', strtotime($row->updated_at))); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
          <tr>
            <td><?php echo e(obfuscate($row->code)); ?></td>
            <td><?php echo e(obfuscate($row->organization->code)); ?></td>
            <td><?php echo e($row->organization->name); ?></td>
            <td><?php echo e($row->requestor); ?></td>
            <td><?php echo e($row->status); ?></td>
            <td><?php echo e($prTypes[$row->type]); ?></td>
            <td><?php echo e($mops[$row->mop]); ?></td>
            <td><?php echo e($row->purpose); ?></td>
            <td><?php echo e($row->request_date ? date('m/d/Y', strtotime($row->request_date)) : null); ?></td>
            <td><?php echo e($row->req_payment_date ? date('m/d/Y', strtotime($row->req_payment_date)) : null); ?></td>
            <td><?php echo e($row->payee->entry); ?></td>
            <td><?php echo e($row->total_amt); ?></td>
            <td><?php echo e($row->instructions); ?></td>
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
            <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
            <td><?php echo e($row->creator->full_name); ?></td>
            <td><?php echo e($row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null); ?></td>
            <td><?php echo e($row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null); ?></td>
            <td><?php echo e(date('m/d/Y H:i A', strtotime($row->created_at))); ?></td>
            <td><?php echo e(date('m/d/Y H:i A', strtotime($row->updated_at))); ?></td>
          </tr>
        <?php endif; ?>
        <?php break; ?>
      <?php default: ?>
        <?php $__currentLoopData = $row->paymentRequestItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td><?php echo e(obfuscate($row->code)); ?></td>
          <td><?php echo e(obfuscate($row->organization->code)); ?></td>
          <td><?php echo e($row->organization->name); ?></td>
          <td><?php echo e($row->requestor); ?></td>
          <td><?php echo e($row->status); ?></td>
          <td><?php echo e($prTypes[$row->type]); ?></td>
          <td><?php echo e($mops[$row->mop]); ?></td>
          <td><?php echo e($row->purpose); ?></td>
          <td><?php echo e($row->request_date ? date('m/d/Y', strtotime($row->request_date)) : null); ?></td>
          <td><?php echo e($row->req_payment_date ? date('m/d/Y', strtotime($row->req_payment_date)) : null); ?></td>
          <td><?php echo e($row->payee->entry); ?></td>
          <td><?php echo e($row->total_amt); ?></td>
          <td><?php echo e($row->instructions); ?></td>
          <td><?php echo e(obfuscate($pri->code)); ?></td>
          <td><?php echo e($pri->budget_item); ?></td>
          <td><?php echo e($pri->budget_amt); ?></td>
          <td><?php echo e($pri->purpose); ?></td>
          <td><?php echo e($pri->input_tax_type ? inputTaxType($pri->input_tax_type) : '-'); ?></td>
          <td><?php echo e($pri->input_tax ?? '-'); ?></td>
          <td></td> 
          <td></td> 
          <td></td> 
          <td><?php echo e($pri->attachments()->first()->uuid ? route('portal.media-files.retrieve', $pri->attachments()->first()->uuid) : '-'); ?></td>
          <td><?php echo e($row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : ''); ?></td>
          <td><?php echo e($row->creator->full_name); ?></td>
          <td><?php echo e($row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null); ?></td>
          <td><?php echo e($row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null); ?></td>
          <td><?php echo e(date('m/d/Y H:i A', strtotime($row->created_at))); ?></td>
          <td><?php echo e(date('m/d/Y H:i A', strtotime($row->updated_at))); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endswitch; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </tbody>
</table><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/exports/outflows/payment-request.blade.php ENDPATH**/ ?>