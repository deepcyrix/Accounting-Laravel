<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="fs-3">Related <?php echo e($entity); ?> No.:</div>
      <div class="fs-3"><a href="<?php echo e($url); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($voucher->code); ?></a><br>
        < <?php echo e($voucher->creator->full_name); ?> >: <?php echo e($voucher->voucher_detail); ?>

      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/related-voucher.blade.php ENDPATH**/ ?>