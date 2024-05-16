<?php if(isset($signatories)): ?>
<section id="outflows-footer" class="mt-5 mb-3">
  <div class="row d-flex justify-content-center text-center">
    <?php $__currentLoopData = $signatories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="signatory-entry col-4 mt-2">
      <div class="sign-title"><?php echo e($sign->title); ?>:</div>
      <div id="prep-by" class="fw-bold mt-4"><?php echo e($sign->name); ?></div>
      <div id="position"><?php echo e($sign->position); ?></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<?php endif; ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/signatories.blade.php ENDPATH**/ ?>