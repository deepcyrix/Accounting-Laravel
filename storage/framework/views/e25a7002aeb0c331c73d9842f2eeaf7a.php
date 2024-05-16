<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="<?php echo e($url); ?>" method="POST" enctype="multipart/form-data" id="entityUploadForm" class="needs-validation" novalidate>
      <?php echo csrf_field(); ?>
      <div class="d-flex py-1 align-items-center">
        <div class="flex-fill">
          <div class="form-label required"><?php echo e($entity); ?> Received Date</div>
          <input type="date" name="received_date" class="form-control" required />
          <?php $__errorArgs = ['received_date'];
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
            'invalid' => 'select a date.'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
      <div class="d-grid gap-2 mb-3 mt-2">
        <button id="form-submit-btn" class="btn btn-outline-primary" type="button">Mark As Received</button>
      </div>
    </form>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/mark-as-received.blade.php ENDPATH**/ ?>