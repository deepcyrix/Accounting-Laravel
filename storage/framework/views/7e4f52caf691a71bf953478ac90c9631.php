
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="<?php echo e($url); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-outline-primary mb-1">
          <i class="ti ti-layout-grid-add icon"></i> 
          <span><?php echo e(isset($message) ? $message : 'Attach File'); ?></span>
        </button>
      </div>
    </form>
  </div>
</div><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/components/cardBorder/done.blade.php ENDPATH**/ ?>