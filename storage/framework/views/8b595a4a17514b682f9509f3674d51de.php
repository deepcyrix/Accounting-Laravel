<?php switch($advanceEntry->paymentRequest->mop):
  case ('cav'): ?>
    <?php if($advanceEntry->paymentRequest->cashVoucher): ?>
      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Cash Voucher exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php if($advanceEntry->paymentRequest->cashVoucher->status == 'approved'): ?>
        <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Cash Voucher is closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php else: ?>
        <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Cash Voucher is not closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
    <?php else: ?>
      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Cash Voucher does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php break; ?>
  <?php case ('chv'): ?>
    <?php if($advanceEntry->paymentRequest->checkVoucher): ?>
      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Check Voucher exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php if($advanceEntry->paymentRequest->checkVoucher->status == 'approved'): ?>
        <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Check Voucher is closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php else: ?>
        <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Check Voucher is not closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
    <?php else: ?>
      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Check Voucher does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php break; ?>
  <?php case ('pcv'): ?>
    <?php if($advanceEntry->paymentRequest->pettyCashVoucher): ?>
      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php if($advanceEntry->paymentRequest->pettyCashVoucher->status == 'approved'): ?>
        <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher is closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php else: ?>
        <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher is not closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
    <?php else: ?>
      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php break; ?>
  <?php case ('wt'): ?>
    <?php if($advanceEntry->paymentRequest->hasWtFile()): ?>
      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Bank/Wire Transfer file exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php else: ?>
      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Bank/Wire Transfer file not found'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php break; ?>
<?php endswitch; ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/outflows-cta/ca-switcher.blade.php ENDPATH**/ ?>