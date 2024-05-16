<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="<?php echo e($url); ?>" 
          class="btn btn-outline-primary mb-1">
          <i class="ti ti-edit icon"></i> 
          <span>
            <?php if(isset($edit)): ?>
              <?php echo e($edit); ?>

            <?php else: ?>
              Edit Entry
            <?php endif; ?>
          </span>
        </a>
      </div>
    </div>
  </div>
</div>
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="<?php echo e($submit); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> 
          <span>Save For Printing</span>
        </button>
      </div>
    </form>
  </div>
</div><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/components/cardBorder/draft.blade.php ENDPATH**/ ?>