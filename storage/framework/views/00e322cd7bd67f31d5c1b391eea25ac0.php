<?php if(auser()->type == 'deepend'): ?>
  <?php switch($pr->type):
    case ('ca'): ?>
      <?php echo $__env->make('deep.outflows.payment-requests.reviews.ca-details', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php break; ?>
    <?php case ('pca'): ?>
      <?php echo $__env->make('deep.outflows.payment-requests.reviews.pca-details', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php break; ?>
    <?php default: ?>
      <?php echo $__env->make('deep.outflows.payment-requests.reviews.default-details', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php break; ?>
  <?php endswitch; ?>
<?php endif; ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/payment-requests/review-details.blade.php ENDPATH**/ ?>