<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related Order:</div>
      <div class="fs-3"><a id="related-prf-link" href="<?php echo e($url); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($order->code); ?></a><br>
        < <?php echo e($order->customer?->entry); ?> >: <?php echo e($order->currentStatus()->name); ?>

      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/related-order.blade.php ENDPATH**/ ?>