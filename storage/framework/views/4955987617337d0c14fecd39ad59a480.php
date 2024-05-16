<div class="modal modal-blur fade" id="<?php echo e($id); ?>" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered modal-dialog-scrollable" role="document">
    <?php echo e($slot); ?>

      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-<?php echo e($color); ?>"></div>
        <div class="modal-body text-center py-4">
            <!-- Download SVG icon from http://tabler-icons.io/i/circle-check -->
            <i class="<?php echo e($icon); ?> icon text-<?php echo e($color); ?> icon-lg" style="font-size: 50px"></i>
            <h3 class="mt-3">Are you sure?</h3>
            
            <input type="hidden" name="bulkids" id="<?php echo e($bulkids); ?>">
            <div class="text-muted">
              
              <?php echo e($message); ?>

            </div>
        </div>
        <div class="modal-footer">
            <div class="w-100">
            <div class="row">
                <div class="col">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">
                    Cancel
                </a></div>
                <div class="col">
                <button type="submit" class="btn btn-<?php echo e($color); ?> w-100">
                    <span><?php echo e($button); ?></span><span class="idLength mx-1"></span> items
                </button>
                </div>
            </div>
            </div>
        </div>
      </div>
    </form>
  </div>
</div>

<?php $__env->startSection('page-scripts'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('page-scripts'); ?>
<script>
  $('#<?php echo e($id); ?>').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
            modal = $(this);
        var searchIDs = $("#entitybody input:checkbox:checked").map(function(){
          return $(this).val();
        }).get();
        modal.find('.idLength').html(searchIDs.length);
        modal.find('#<?php echo e($bulkids); ?>').val(searchIDs);
    });
</script>
<?php $__env->stopSection(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/components/modal/bulk-action.blade.php ENDPATH**/ ?>