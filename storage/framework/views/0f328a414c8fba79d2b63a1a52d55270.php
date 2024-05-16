<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="<?php echo e(route($side .'.project-cash-advances.edit', $cipher)); ?>" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Project Cash Advance</span></a>
      </div>
    </div>
    <hr class="mt-0 mb-1">
    <form action="<?php echo e(route($side .'.project-cash-advances.submit', $cipher)); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> <span>Save For Printing</span></button>
      </div>
    </form>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/outflows-cta/pca-draft.blade.php ENDPATH**/ ?>