<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="<?php echo e($url); ?>" method="POST" enctype="multipart/form-data" id="entityUploadForm" class="needs-validation" novalidate>
      <?php echo csrf_field(); ?>
      <div class="d-flex py-1 align-items-center">
        <div class="flex-fill">
          <div class="form-label required"><?php echo e($entity); ?> File</div>
          <input type="file" name="entity_upload_file" id="file-uploader" class="form-control" accept=".pdf" required />
          <?php $__errorArgs = ['entity_upload_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="invalid-feedback" role="alert">
              <strong><?php echo e($message); ?></strong>
            </span>
          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'upload a supporting document'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <span class="text-muted text-center">Please upload file less than 5MB. Supported File Format: PDF</span>
        </div>
      </div>
      <button id="form-submit-btn" class="btn btn-primary float-end" type="button">UPLOAD</button>
    </form>
  </div>
  <?php if(isset($approveUrl)): ?>
  <div class="hr-text">Or</div>
  <div class="card-body row m-1">
    <form action="<?php echo e($approveUrl); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="d-grid gap-2">
        <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i>Mark as Approved by Client</button>
      </div>
    </form>
  </div>
  <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/file-upload.blade.php ENDPATH**/ ?>