<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="<?php echo e($edit_url); ?>" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i>
          <span>Edit <?php echo e(snakeToWords(singularize(method_exists($entry, 'getTableName') ? $entry->getTableName() : $entry->getTable() ))); ?></span>
        </a>
      </div>
    </div>
    <hr class="mt-0 mb-1">
    <?php if(isset($submit_url)): ?>
    <form action="<?php echo e($submit_url); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> <span>Save For Printing</span></button>
      </div>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/outflows-cta/pr-draft.blade.php ENDPATH**/ ?>