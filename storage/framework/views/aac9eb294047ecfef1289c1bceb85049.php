<?php if($message = session('danger')): ?>
  <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
    <div class="d-flex">
      <div class="me-1">
        <i class="ti ti-alert-circle icon"></i>
      </div>
      <div id="error-msg" class="error-msg">
        <?php echo e($message); ?>

      </div>
    </div>
    <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
  </div>
<?php endif; ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/danger-alert.blade.php ENDPATH**/ ?>