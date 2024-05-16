<div class="dropdown">
  <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
    <i class="ti ti-command me-1 icon"></i> Bulk Actions
  </button>
  <div class="dropdown-menu dropdown-menu-end">
    <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
      <i class="ti ti-trash me-2"></i> Delete Selected
    </a>
    
    <?php if(isset($xlxs)): ?>
      <a data-bs-toggle="modal" data-bs-target="<?php echo e($xlxs?? '#'); ?>" class="dropdown-item">
        <i class="ti ti-file-export me-2"></i> Export as xlxs
      </a>
    <?php endif; ?>
    
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/drop-actions.blade.php ENDPATH**/ ?>