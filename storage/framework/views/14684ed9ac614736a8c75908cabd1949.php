<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Media File'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.replace', ['entity' => 'Media File'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.replacewt', ['entity' => 'Bank Transfer File'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2 mb-3">
        <div class="mt-1">
          <div class="form-label">Multiple Upload</div>
        </div>
        <?php if(auser()->type == 'deepend'): ?>
        <a href="<?php echo e(route(userside() .'.media-files.index', [
          'folder'=> $folder, 'model'=> class_basename($model),'id' => encrypt($model->code)
        ])); ?>"
        class="btn btn-outline-primary">Upload</a>
        <?php else: ?>
        <a href="<?php echo e(route(userside() .'.media-files.index', [
          'folder'=> $folder, 'model'=> class_basename($model),'id' => encrypt($model->code)
        ])); ?>"
        class="btn btn-outline-primary">Upload</a>
        <?php endif; ?>
      </div>
      <?php if($model->hasFormFile() || $model->attachments->count() > 0): ?>
      <div class="text-center">
        <span class="text-center">
          <?php if($model->hasFormFile()): ?>
            <form action="<?php echo e(route('portal.media-files.replace', $model->ff_uuid)); ?>" method="POST" enctype="multipart/form-data" id="replacement-form">
              <?php echo csrf_field(); ?>
              <input type="file" name="replacementFile" accept=".pdf" id="file-input" style="display: none;" required>
              <input type="hidden" name="modelFolder" value="<?php echo e($folder); ?>">
              <input type="hidden" name="modelClass" value="<?php echo e(class_basename($model)); ?>">
              <input type="hidden" name="modelCode" value="<?php echo e(encrypt($model->code)); ?>">
            </form>
            <div class="form-label mb-0">Form File</div>
            <a href="<?php echo e(route(userside(). '.media-files.retrieve', $model->ff_uuid)); ?>" target="_blank"><i class="link ti ti-file-symlink me-1"></i>View Uploaded Form File</a>
            <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replace"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
            </a>
          <?php endif; ?>
          <?php if(isset($statuses)): ?>
            <?php if(in_array("Tax certificate on-hand", $statuses)): ?>
              <?php if($model->hasEwtFile()): ?>
              <div class="form-label mt-1 mb-0">EWT File</div>
                <a href="<?php echo e(route(userside(). '.media-files.retrieve', $model->ewt_uuid)); ?>" target="_blank"><i class="ti ti-file-symlink me-1"></i>View uploaded EWT File</a>
              <?php endif; ?>
            <?php endif; ?>
          <?php endif; ?>

          <div class="form-label mt-1 mb-0">Supporting Files</div>
          <?php $__currentLoopData = $model->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(strpos($file->remarks, 'Tax certificate') !== false): ?>
              <?php continue; ?>
            <?php endif; ?>
            <?php if($file->type == 'sf'): ?>
              <a href="<?php echo e(route(userside(). '.media-files.retrieve', $file->uuid)); ?>"
                target="_blank"><i class="ti ti-file-symlink me-1"></i><?php echo e($file->name); ?></a>
              <?php if($file->remarks == 'wt_doc'): ?>
                <form class="d-none" action="<?php echo e(route('portal.media-files.replacewt', $file->uuid)); ?>" method="POST" enctype="multipart/form-data" id="replacementwt-form">
                  <?php echo csrf_field(); ?>
                  <input type="file" name="replacementFile" accept=".pdf,.docx,.png,.jpg" id="filewt-input" style="display: none;" required>
                  <input type="hidden" name="modelFolder" value="<?php echo e($folder); ?>">
                  <input type="hidden" name="modelClass" value="<?php echo e(class_basename($model)); ?>">
                  <input type="hidden" name="modelCode" value="<?php echo e(encrypt($model->code)); ?>">
                </form>
                <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacewt"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i></a>
              <?php else: ?>
                <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.media-files.destroy', encrypt($file->id))); ?>"><i class="ti ti-x text-danger" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="Delete"></i>
                </a>
              <?php endif; ?>
                <br>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </span>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
  <?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <script>
    $(document).ready(function() {
        $('#replace-btn').on('click', function () {
            $('#file-input').click();
        });

        $('#file-input').on('change', function () {
            $('#replacement-form').submit();
        });
    });
  </script>
  <script>
    $(document).ready(function() {
        $('#replacewt-btn').on('click', function () {
            $('#filewt-input').click();
        });

        $('#filewt-input').on('change', function () {
            $('#replacementwt-form').submit();
        });
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/multiple-uploads.blade.php ENDPATH**/ ?>