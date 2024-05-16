<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related PRF No.:</div>
      <div class="fs-3"><a id="related-prf-link" href="<?php echo e(route($side. '.payment-requests.show', encrypt($pr->code))); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($pr->code); ?></a><br>
        < <?php echo e($pr->requestor); ?> >: <?php echo e($pr->purpose); ?>

      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/related-prf.blade.php ENDPATH**/ ?>