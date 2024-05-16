<div class="card mb-3">
  <div class="card-body">
    <div class="text-center">
      <div class="steps mt-4 mb-3">
        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $mstat = $model->statusFlags->where('name', $status);
            $currentStatus = $model->currentStatus()->name;
          ?>
          <?php if($mstat->count()): ?>
            <span href="#" class="step-item <?php echo e($currentStatus == $status? 'active':''); ?>" data-bs-toggle="tooltip" title="<?php echo e($mstat->first()->created_at->format('M d, Y h:i A')); ?>">
              <?php if($currentStatus == $status): ?>
                <i class="ti ti-confetti icon"></i>
              <?php endif; ?>
               <?php echo e(ucwords($status)); ?>

            </span>
          <?php else: ?>
            <?php if($currentStatus == 'Fully collected'): ?>
              <span class="step-item <?php echo e($status == 'Tax certificate receivable' ? 'active' : ''); ?>" data-bs-toggle="tooltip" title="">
                <?php echo e(ucwords($status)); ?>

              </span>
            <?php else: ?>
              <span href="#" class="step-item" data-bs-toggle="tooltip" title=""><?php echo e(ucwords($status)); ?></span>
            <?php endif; ?>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/steps.blade.php ENDPATH**/ ?>