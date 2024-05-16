<form action="<?php echo e($url); ?>" method="POST" enctype="multipart/form-data" id="entityUploadForm">
  <?php echo csrf_field(); ?>
  <div class="d-flex py-1 align-items-center">
    <div class="flex-fill">
      
      <input type="file" name="entity_upload_file" id="file-uploader" class="form-control mb-1" required />
      <button id="form-submit-btn" class="btn btn-primary float-end ms-2 mb-0" type="submit">UPLOAD</button>
      <small>Please upload file less than 5MB.</small>
    </div>
  </div>
</form>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/contract-file-upload.blade.php ENDPATH**/ ?>