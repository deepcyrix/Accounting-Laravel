<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all users"></th>
          <th class="dtheader">ID</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Online Status</th>
          <th class="dtheader">Last Activity</th>
          <th class="dtheader text-center">Verified?</th>
          <th class="dtheader">Role</th>
          <th class="dtheader">Position</th>
          <th class="dtheader text-center">User Status</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($user->id); ?>">
          </td>
          <td><?php echo e($user->id); ?></td>
          <td class="text-primary">
            <a href="<?php echo e(route('deep.users.show', encrypt($user->id))); ?>"><?php echo e($user->FullName); ?></a>
            <br><small><?php echo e($user->email); ?></small>
          </td>
          <td>
            <span class="badge bg-<?php echo e($user->isOnline() == 'online' ? 'success':'secondary'); ?>-lt"><?php echo e($user->isOnline()); ?></span>
          </td>
          <td>
            <?php echo e(lastLoggedIn($user)); ?>

          </td>
          <td class="text-center">
            <span class="text-<?php echo e($user->email_verified_at? 'success':'warning'); ?>"><?php echo e(YesNo($user->email_verified_at)); ?></span>
          </td>
          <td>
            <?php $__currentLoopData = $user->getRoleNames(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                <?php echo e($role); ?>

              </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </td>
          <td class="text-left"><?php echo e(substr($user->bio, 0, 20). '..' ?? 'Not set..'); ?></td>
          <td class="text-center">
            <span class="badge badge-light-No"><?php echo e($user->is_active? 'Active':'Inactive'); ?></span>
          </td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="<?php echo e($user->id); ?>" data-bs-toggle="offcanvas" href="#add-user" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.users.destroy', $user->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" <?php echo e(route('deep.users.show', $user->id)); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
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
      <?php echo $users->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/organizations/users/table.blade.php ENDPATH**/ ?>