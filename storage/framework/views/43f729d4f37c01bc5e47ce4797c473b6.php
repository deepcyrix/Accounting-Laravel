<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="<?php echo e($url); ?>" method="POST" enctype="multipart/form-data" id="caUploadForm">
      <?php echo csrf_field(); ?>
      <div class="d-flex py-1 align-items-center">
        <div class="flex-fill">
          <div class="form-label required">
            <?php echo e(isset($message) ? $message : ''); ?> Approved File
          </div>
          <input type="file" id="file-uploader" name="attachment" class="form-control" required />
          <span>Please upload file less than 5MB.</span>
        </div>
      </div>
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">UPLOAD</button>
    </form>
  </div>
</div><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/components/cardBorder/sent.blade.php ENDPATH**/ ?>