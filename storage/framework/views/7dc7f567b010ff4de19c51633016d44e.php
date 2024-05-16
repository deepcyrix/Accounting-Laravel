<?php
  $usingStatusFlags = $usingStatusFlags ?? false;
?>
<div class="card mb-3">
  <div class="card-body p-0">
    <div class="text-center">
      <div class="steps mt-4 mb-3">
        <?php if($usingStatusFlags == false): ?>
          
          <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($loop->first): ?>
              <a href="#" class="step-item <?php echo e($model->status == $step['status']? 'active':''); ?>" data-bs-toggle="tooltip" title="<?php echo e($step['date']); ?>">
                <?php echo e($step['display']); ?>

              </a>
            <?php elseif($loop->last): ?>
              <span href="#" class="step-item <?php echo e($model->status == $step['status']? 'active':''); ?>" data-bs-toggle="tooltip" title="<?php echo e($step['date']); ?>">
                <?php echo e($step['display']); ?>

              </span>
            <?php else: ?>
              <a href="#" class="step-item <?php echo e($model->status == $step['status']? 'active':''); ?>" data-bs-html="true" data-bs-toggle="tooltip" title="<?php echo e($step['date']); ?>">
                <?php if($model->status == $step['status']): ?>
                  <i class="ti ti-confetti icon"></i>
                <?php endif; ?>
                <?php echo e($step['display']); ?>

              </a>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <?php if($usingStatusFlags == true): ?>
          
          <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($loop->first): ?>
              <a href="#" class="step-item <?php echo e($model->currentStatus()->name == $step['status']? 'active':''); ?>" data-bs-toggle="tooltip" title="<?php echo e($step['date']); ?>">
                <?php echo e($step['display']); ?>

              </a>
            <?php elseif($loop->last): ?>
              <span href="#" class="step-item <?php echo e($model->currentStatus()->name == $step['status']? 'active':''); ?>" data-bs-toggle="tooltip" title="<?php echo e($step['date']); ?>">
                <?php echo e($step['display']); ?>

              </span>
            <?php else: ?>
              <a href="#" class="step-item <?php echo e($model->currentStatus()->name == $step['status']? 'active':''); ?>" data-bs-html="true" data-bs-toggle="tooltip" title="<?php echo e($step['date']); ?>">
                <?php if($model->status == $step['status']): ?>
                  <i class="ti ti-confetti icon"></i>
                <?php endif; ?>
                <?php echo e($step['display']); ?>

              </a>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/displays/activity-steps.blade.php ENDPATH**/ ?>