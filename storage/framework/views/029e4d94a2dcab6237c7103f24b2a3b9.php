<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Id</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Organization</th>
          <th class="dtheader">Created</th>
          <th class="dtheader">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($role->id); ?>">
            </td>
            <td><?php echo e($role->id); ?></td>
            <td><?php echo e($role->name); ?></td>
            <td><?php echo e($role->organization?->name); ?></td>
            <td><?php echo e(date('M j, Y h:i A', strtotime($role->created_at))); ?></td>
            <td>
              <span class="text-nowrap">
                <a class="me-1 update-record" href=" <?php echo e(route('core.roles.edit', $role->id)); ?>"><i class="ti ti-edit"></i>
                </a>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('core.roles.destroy', $role->id)); ?>"><i class="ti ti-trash"></i>
                </a>
              </span>
              
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="10" class="text-center">
            <div class="empty">
              <div class="mb-3">
                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
              </div>
              <p class="empty-title">No results found</p>
              <p class="empty-subtitle text-muted">
                Try adjusting your search or filter to find what you're looking for.
              </p>
            </div>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="px-3">
    <?php echo $roles->render(); ?>

  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/roles/table.blade.php ENDPATH**/ ?>