<div class="modal modal-blur fade" id="<?php echo e($id); ?>" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><?php echo e($title); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php echo e($slot); ?>

      </div>
      <div class="modal-footer">
        <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
          Cancel
        </a>
        <button type="submit" class="btn btn-primary ms-auto">
          <?php echo e($button); ?>

        </button>
      </form>
      </div>
    </div>
  </div>
</div><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/components/modal/form.blade.php ENDPATH**/ ?>