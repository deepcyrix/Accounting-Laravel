<div>
  <ul class="list list-timeline mb-4">
      <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
              $subject = $log->subject;
              $causer = $log->causer;
          ?>
          <?php if($subject): ?>
              <?php switch($log->group):
                case ('inflows'): ?>
                <li>
                  <div class="list-timeline-icon timeline-border-green list-custom-icon-size">
                    <i class="ti ti-file-dollar icon"></i>
                  </div>
                  <div class="list-timeline-content">
                    <div class="list-timeline-time"> <?php echo e(date('M d, Y', strtotime($log->created_at))); ?> <span class="text-muted"><?php echo e(date('H:i A', strtotime($log->created_at))); ?></span></div>

                    <?php if(Route::has(userside(). '.' . underscoreToDash($log->log_name). '.show')): ?>
                      <?php
                        if($subject->category == 'service'){
                          $name = 'job_orders';
                        }
                        else{
                          $name = $log->log_name;
                        }
                      ?>
                      <p class="list-timeline-title"> <?php echo e(snakeToWords(singularize($name))); ?> <?php echo e($log->description); ?></p>
                      <p class="text-muted">
                        <a target="_blank" href="<?php echo e(route(userside(). '.' . underscoreToDash($name). '.show', encrypt($subject->code))); ?>">
                          <?php echo e(getDocPrefix($log->subject)); ?><?php echo e($subject->code); ?>

                        </a> amounting to <strong><?php echo e(monefy($subject->amount)); ?></strong> has been <?php echo e($log->description); ?> by <strong><?php echo e($causer->full_name); ?></strong>.
                      </p>
                    <?php else: ?>
                      <p class="list-timeline-title"> <?php echo e(snakeToWords(singularize($subject->category)) .' '. $log->log_name); ?> <?php echo e($log->description); ?></p>
                      <p class="text-muted"><a target="_blank" href="<?php echo e(route(userside(). '.' . $subject->category .'-'. $log->log_name .'.show', encrypt($subject->code))); ?>"><?php echo e(getDocPrefix($log->subject)); ?><?php echo e($subject->code); ?></a> amounting to <strong><?php echo e(monefy($subject->total)); ?></strong> has been <?php echo e($log->description); ?> by <strong><?php echo e($causer->full_name); ?></strong>.</p>
                    <?php endif; ?>
                  </div>
                </li>
              <?php break; ?>
              <?php case ('outflows'): ?>
                <li>
                  <div class="list-timeline-icon timeline-border-red list-custom-icon-size">
                    <i class="ti ti-cash icon"></i>
                  </div>
                  <div class="list-timeline-content">
                    <div class="list-timeline-time"> <?php echo e(date('M d, Y', strtotime($log->created_at))); ?> <span class="text-muted"><?php echo e(date('H:i A', strtotime($log->created_at))); ?></span></div>
                    <p class="list-timeline-title"> <?php echo e(snakeToWords(singularize($log->log_name))); ?> <?php echo e($log->description); ?></p>
                    <p class="text-muted"><a target="_blank" href="<?php echo e(route(userside(). '.' . underscoreToDash($log->log_name). '.show', encrypt($subject->code))); ?>"><?php echo e(getDocPrefix($log->subject)); ?><?php echo e($subject->code); ?></a> has been <?php echo e($log->description); ?> by <strong><?php echo e($causer->full_name); ?></strong>.</p>
                  </div>
                </li>
              <?php break; ?>
              <?php case ('banks'): ?>
                <li>
                  <div class="list-timeline-icon timeline-border-blue list-custom-icon-size">
                    <i class="ti ti-building-bank icon"></i>
                  </div>
                  <div class="list-timeline-content">
                    <div class="list-timeline-time"> <?php echo e(date('M d, Y', strtotime($log->created_at))); ?> <span class="text-muted"><?php echo e(date('H:i A', strtotime($log->created_at))); ?></span></div>
                    <p class="list-timeline-title"> <?php echo e(snakeToWords(singularize($log->log_name))); ?> <?php echo e($log->description); ?></p>
                    <p class="text-muted">
                      <!-- Label is for the Bank Account, code is for the Bank Transaction -->
                      <a target="_blank" href="<?php echo e(route(userside(). '.' . underscoreToDash($log->log_name). '.index',['search' => $subject->code ?? $subject->label ?? ''])); ?>">
                        <?php echo e(getDocPrefix($log->subject)); ?><?php echo e($subject->code ?? $subject->label); ?>

                      </a>
                      has been <?php echo e($log->description); ?> by <strong><?php echo e($causer->full_name); ?></strong>.
                    </p>
                  </div>
                </li>
              <?php break; ?>
              <?php case ('funds'): ?>
                <li>
                  <div class="list-timeline-icon timeline-border-cyan list-custom-icon-size">
                    <i class="ti ti-coins icon"></i>
                  </div>
                  <div class="list-timeline-content">
                    <div class="list-timeline-time"> <?php echo e(date('M d, Y', strtotime($log->created_at))); ?> <span class="text-muted"><?php echo e(date('H:i A', strtotime($log->created_at))); ?></span></div>
                    <p class="list-timeline-title"> <?php echo e(snakeToWords(singularize($log->log_name))); ?> <?php echo e($log->description); ?></p>
                    <p class="text-muted"><a target="_blank" href="<?php echo e(route(userside(). '.' . underscoreToDash($log->log_name). '.index',['search' => $subject->code ?? ''])); ?>"><?php echo e(getDocPrefix($log->subject)); ?><?php echo e($subject->code); ?></a> has been <?php echo e($log->description); ?> by <strong><?php echo e($causer->full_name); ?></strong>.</p>
                  </div>
                </li>
              <?php break; ?>
              <?php endswitch; ?>
          <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </ul>

  <?php if($activities->hasMorePages()): ?>
      <div class="btn-list justify-content-center mb-3">
          <button wire:click="loadMore" class="btn btn-outline-primary px-4">
              <span wire:loading.remove>See More</span>
              <span wire:loading>Loading...</span>
          </button>
      </div>
  <?php endif; ?>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/livewire/organization-logs.blade.php ENDPATH**/ ?>