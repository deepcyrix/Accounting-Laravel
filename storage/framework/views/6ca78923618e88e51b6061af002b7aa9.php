<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <label class="form-label">Create <?php echo e($entity); ?></label>
    <form id="create-voucher-form" action="<?php echo e($url); ?>" method="GET">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="prid" value="<?php echo e($cipher); ?>" readonly>
      <div class="d-grid gap-2">
        <button type="submit" id="voucher-create-btn" class="btn btn-primary mb-1"><i class="ti ti-file-plus icon"></i> <span>New <?php echo e($entity); ?></span></button>
      </div>
    </form>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/voucher-create.blade.php ENDPATH**/ ?>