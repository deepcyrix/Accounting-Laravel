<?php if(count($errors) > 0): ?>
  <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
      <div class="d-flex">
        <div class="me-1">
          <i class="ti ti-alert-circle icon"></i>
        </div>
        <div id="error-msg" class="error-msg">
          <?php echo e($error); ?>

        </div>
      </div>
      <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/error-alert.blade.php ENDPATH**/ ?>