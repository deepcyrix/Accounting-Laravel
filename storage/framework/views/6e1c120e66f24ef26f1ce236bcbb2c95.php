<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related CA No.:</div>
      <div class="fs-3"><a id="related-prf-link" href="<?php echo e(route($side. '.cash-advances.show', encrypt($ca->code))); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($ca->code); ?></a><br>
        < <?php echo e($ca->requestor); ?> >: <?php echo e($ca->purpose); ?>

      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/related-ca.blade.php ENDPATH**/ ?>