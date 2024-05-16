<div id="fileManager">
  <?php $__currentLoopData = $groupedMediaFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $files): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card mb-3">
      <h3 class="card-header"><?php echo e(pascalToWords(getLastWord($type))); ?></h3>
      <div class="card-body">
        <div class="row">
          <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-auto mb-3">
              <div class="file-entry">
                <div class="file-name text-<?php echo e($file->type == 'ff'? 'green':'primary'); ?>"><?php echo e($file->name); ?></div>
                
                <small>Last Modified: <?php echo e($file->updated_at?->diffForHumans()); ?></small>
                <div class="mt-3">
                  <a href="#" class="btn btn-primary btn-sm">Download</a>
                  <a href="#" class="btn btn-danger btn-sm">Delete</a>
                </div>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="text-center mt-4">
  <?php echo e($mediaFiles->render()); ?>

</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/media-files/table.blade.php ENDPATH**/ ?>