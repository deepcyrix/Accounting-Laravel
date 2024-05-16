<div class="admin-section no-print">
  <span>Admin Section</span>
</div>

<!------------------------------- Output Section ----------------------------->
<section class="signatories-output mt-4 mb-3">
  <div class="row d-flex justify-content-center text-center">
    <?php $__currentLoopData = $entry->signatories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $signatory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="signatory-entry col-4">
      <div class="sign-title"><?php echo e($signatory->title); ?></div>
      <div class="fw-bold mt-4"><?php echo e($signatory->name); ?></div>
      <div id="position"><?php echo e($signatory->position); ?></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<!------------------------------- Output Section End ------------------------->

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/signatories/show-page.blade.php ENDPATH**/ ?>