<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related PCA No.:</div>
      <div class="fs-3"><a id="related-prf-link" href="<?php echo e(route($side. '.project-cash-advances.show', encrypt($pca->code))); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($pca->code); ?></a><br>
        < <?php echo e($pca->requestor); ?> >: <?php echo e($pca->purpose); ?>

      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/related-pca.blade.php ENDPATH**/ ?>