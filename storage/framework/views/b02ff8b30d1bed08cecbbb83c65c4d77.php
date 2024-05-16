<div class="modal-content">
  <div class="modal-header">
      <h5 class="modal-title">Bank Balance History</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>
  <div class="modal-body">
      <div class="scroll-track-visible ms-3">
          <?php $__empty_1 = true; $__currentLoopData = $bankBalances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $balances): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="group group-start mb-3">
                <h4>
                  <?php echo e($key); ?>

                </h4>
                <?php $__currentLoopData = $balances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $balance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="ms-2">
                  <span><?php echo e(monefy($balance->balance, $balance->bankAccount?->currency?->symbol)); ?></span>(<?php echo e($balance->status); ?> balance)
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <div class="empty">
                  <div class="mb-4">
                      <img src="<?php echo e(asset('assets/illustrations/undraw_quitting_time_dm8t.svg')); ?>" height="128" alt="">
                  </div>
                  <p class="empty-title">No balance found</p>
                  <p class="empty-subtitle text-muted">
                      No bank balance yet for this bank.
                  </p>
              </div>
          <?php endif; ?>
      </div>
      <?php if($amount <= $balanceCount): ?>
          <button wire:click="load" class="btn btn-outline-primary px-4 ms-3">
              <span wire:loading.remove>See More</span>
              <span wire:loading>Loading...</span>
          </button>
      <?php endif; ?>
  </div>
  <div class="modal-footer">
      <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/livewire/bank-balance.blade.php ENDPATH**/ ?>