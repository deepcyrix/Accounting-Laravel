<?php if(isset($signatories)): ?>
<section id="outflows-footer" class="mt-5 mb-3">
  <div class="row d-flex justify-content-center text-center px-5">
    <hr class="mt-0">
    <h3>Signatories</h3>
    <?php $__currentLoopData = $signatories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="signatory-entry col-4">
      <div class="sign-title">
        <input type="text" class="form-control form-control-sm d-inline" name="sign_title_<?php echo e($sign->level); ?>" value="<?php echo e($sign->title); ?>">
      </div>
      <div id="prep-by" class="fw-bold mt-4">
        <input type="text" class="form-control form-control-sm d-inline" name="sign_name_<?php echo e($sign->level); ?>" value="<?php echo e($sign->name); ?>">
      </div>
      <div id="position">
        <input type="text" class="form-control form-control-sm d-inline" name="sign_position_<?php echo e($sign->level); ?>" value="<?php echo e($sign->position); ?>">
      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<?php endif; ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/signatories-form.blade.php ENDPATH**/ ?>