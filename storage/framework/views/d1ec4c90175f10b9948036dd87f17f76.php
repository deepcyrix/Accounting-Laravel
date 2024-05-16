<h3>Document Activity</h3>
<div class="card" style="max-height: 40rem">
  <div class="card-body card-body-scrollable card-body-scrollable-shadow">
    <?php if($activities->count() < 1): ?>
      No Activities found..
    <?php endif; ?>
    <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if($loop->first): ?>
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1"></div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col mb-1">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <a href="#" class="heading stretched-link"><?php echo e($entity); ?> <?php echo e($activity->event); ?></a>
                  <div class="text-alternate"><?php echo e(date('M j, Y h:i A', strtotime($activity->created_at))); ?></div>
                  <div class="text-muted mt-1">
                    <?php echo e($activity->created_at?->diffForHumans()); ?>

                    <p class="text-muted mt-1">
                      <?php echo e($entity); ?> has been <?php echo e($activity->description); ?> by <strong><?php echo e($activity->causer_id? $activity->causer->full_name:'system'); ?></strong>
                      <?php if(!empty($activity->properties['approval_id'])): ?>
                        <br>
                        Approval ID: <strong><?php echo e($activity->properties['approval_id']); ?></strong>
                      <?php endif; ?>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php elseif($loop->last): ?>
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-green sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <a href="#" class="heading stretched-link pt-0"><?php echo e($entity); ?> <?php echo e($activity->event); ?></a>
                  <div class="text-alternate"><?php echo e(date('M j, Y h:i A', strtotime($activity->created_at))); ?></div>
                  <div class="text-muted mt-1">
                    <?php echo e($activity->created_at?->diffForHumans()); ?>

                    <p class="text-muted mt-1">
                      <?php echo e($entity); ?> has been <?php echo e($activity->description); ?> by <?php echo e($activity->causer_id? $activity->causer->full_name:'system'); ?>

                      <?php if(!empty($activity->properties['approval_id'])): ?>
                        <br>
                        Approval ID: <strong><?php echo e($activity->properties['approval_id']); ?></strong>
                      <?php endif; ?>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="row g-0">
          <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-3">
            <div class="w-100 d-flex sh-1 position-relative justify-content-center">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
            <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
              <div class="bg-red sw-1 sh-1 rounded-xl position-relative"></div>
            </div>
            <div class="w-100 d-flex h-100 justify-content-center position-relative">
              <div class="line-w-1 bg-separator h-100 position-absolute"></div>
            </div>
          </div>
          <div class="col">
            <div class="h-100">
              <div class="d-flex flex-column justify-content-start">
                <div class="d-flex flex-column">
                  <a href="#" class="heading stretched-link"><?php echo e($entity); ?> <?php echo e($activity->event); ?></a>
                  <div class="text-alternate"><?php echo e(date('M j, Y h:i A', strtotime($activity->created_at))); ?></div>
                  <div class="text-muted mt-1">
                    <?php echo e($activity->created_at?->diffForHumans()); ?>

                    <p class="text-muted mt-1">
                      <?php echo e($entity); ?> has been <?php echo e($activity->description); ?> by <?php echo e($activity->causer_id? $activity->causer->full_name:'system'); ?>

                      <?php if(!empty($activity->properties['approval_id'])): ?>
                        <br>
                        Approval ID: <strong><?php echo e($activity->properties['approval_id']); ?></strong>
                      <?php endif; ?>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/displays/activity-log.blade.php ENDPATH**/ ?>