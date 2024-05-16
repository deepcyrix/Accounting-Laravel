<div class="table-responsive">
  <table id="tbl-billing-payment" class="table card-table text-nowrap table-bordered">
    <thead>
      <tr class="sub-tblheader">
        <th>INVID</th>
        <th>Category</th>
        <th>Invoice Date</th>
        <th>Invoice Due Date</th>
        <th>Invoice Status</th>
        <th class="text-end">Paid to Date</th>
        <th class="text-end">Outstanding Balance</th>
        <th class="text-center">Aging Days</th>
      </tr>
    </thead>
    <tbody id="entitybody">
      <?php $__empty_1 = true; $__currentLoopData = $allInvoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $route = 'sales-invoices';
          if($inv['invoice']?->category == 'service'){
            $route = 'service-invoices';
          }
        ?>
        <tr>
          <td><a href="<?php echo e(route(userside().".$route.show",encrypt($inv->code))); ?>"><?php echo e($inv->code); ?></a></td>
          <td class="text-center"><?php echo e(ucfirst($inv->category)); ?></td>
          <td class="text-center"><?php echo e(date('M d, Y', strtotime($inv->inv_date))); ?></td>
          <td class="text-center"><?php echo e(date('M d, Y', strtotime($inv->due_date))); ?></td>
          <td>
            <?php switch($inv->currentStatus()?->name):
              case ('Sent to client'): ?>
                <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Sent to client</span>
                <?php break; ?>
              <?php case ('Partially collected'): ?>
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Partially collected</span>
                <?php break; ?>
              <?php case ('Fully collected'): ?>
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6"><?php echo e($inv->tax_code_id? 'Tax Certificate Receivable': 'Fully collected'); ?></span>
                <?php break; ?>
              <?php case ('Tax certificate on-hand'): ?>
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate on-hand</span>
                <?php break; ?>
              <?php default: ?>
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">Draft</span>
            <?php endswitch; ?>
          </td>
          <td class="text-end">
            <?php if($inv->currentStatus()?->name == 'Draft'): ?>
              <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
            <?php else: ?>
              <?php echo e($inv->ptd); ?>

            <?php endif; ?>
          </td>
          <td class="text-end">
            <?php if($inv->currentStatus()?->name == 'Draft'): ?>
              <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
            <?php else: ?>
              <?php echo e($inv->balance); ?>

            <?php endif; ?>
          </td>
          <td class="text-center">
            <?php if($inv->currentStatus()?->name == 'Fully collected' || $inv->currentStatus()?->name == 'Tax certificate on-hand'): ?>
              <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6">Fully Paid</span>
            <?php elseif($inv->currentStatus()?->name == 'Draft'): ?>
              <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
            <?php else: ?>
              <?php echo e(daysPastDue($inv->due_date, date('Y-m-d')) ?? 0); ?>

            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="10">
            <?php echo $__env->make('portal.organization.master-lists.projects.empty-table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div class="pt-2 m-1">
    <?php echo $allInvoices->render(); ?>

  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/projects/table-invoice-show.blade.php ENDPATH**/ ?>