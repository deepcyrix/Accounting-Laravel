<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title">Bank Statements Files</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <div class="scroll-track-visible ms-3">
            <?php $__empty_1 = true; $__currentLoopData = $bankStatements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <div class="group group-start">
                  <h4>
                    <?php echo e($statement->date); ?>

                  </h4>
                  <div class="mb-3">
                    <a href="<?php echo e(route(userside().'.media-files.retrieve', $statement->attachments->first()->uuid)); ?>" id="bs-file-item" target="_blank">
                      <i class="ti ti-file-text me-2"></i>
                      <?php echo e($statement->attachments->first()->uuid); ?>

                    </a>
                    <a href="#"
                    data-url="<?php echo e(route( userSide().'.bank-transactions.bankStatementDestroy', $statement->id)); ?>"
                    data-bs-toggle="modal" data-bs-target="#entity-delete"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                      <i class="ti ti-trash ms-2 text-danger "></i>
                    </a>
                  </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty">
                    <div class="mb-4">
                        <img src="<?php echo e(asset('assets/illustrations/undraw_quitting_time_dm8t.svg')); ?>" height="128" alt="">
                    </div>
                    <p class="empty-title">No attachments found</p>
                    <p class="empty-subtitle text-muted">
                        No bank statement files are uploaded yet for this bank.
                    </p>
                </div>
            <?php endif; ?>
        </div>
        <?php if($bankStatements->hasMorePages()): ?>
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
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/livewire/bank-statement.blade.php ENDPATH**/ ?>