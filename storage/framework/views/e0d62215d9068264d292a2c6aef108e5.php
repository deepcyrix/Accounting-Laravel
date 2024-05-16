<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="<?php echo e($url); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="d-grid gap-2">
        <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"><i class="ti ti-lock-access icon"></i> <span>Close Status</span></button>
      </div>
    </form>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/approve-entry.blade.php ENDPATH**/ ?>