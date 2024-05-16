<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">User</th>
          <th class="dtheader">Roles</th>
          <th class="dtheader">Position</th>
          <th class="dtheader">Organization</th>
          <th class="dtheader">Rating</th>
          <th class="dtheader">Reason</th>
          <th class="dtheader">Created At</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $feedbacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td>
            <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($feedback->id); ?>">
          </td>
          <td>
            <?php echo e($feedback->user->full_name); ?>

          </td>
          <td>
            <?php $__currentLoopData = $feedback->user->getRoleNames(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                <?php echo e($role); ?>

              </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </td>
          <td>
            <?php echo e($feedback->user->bio); ?>

          </td>
          <td>
            <?php echo e($feedback->platform->name); ?>

          </td>
          <td>
            <?php echo e($feedback->rating_name); ?>

          </td>
          <td>
            <?php echo e($feedback->reason); ?>

          </td>
          <td>
            <?php echo e(date('M j, Y h:i A', strtotime($feedback->created_at))); ?>

          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="7" class="text-center">
            <?php echo $__env->make('_partials.empty-state', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $feedbacks->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/feedbacks/table.blade.php ENDPATH**/ ?>