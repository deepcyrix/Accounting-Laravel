<style>
  .avatar{
    min-width: 32px;
  }
</style>
<div class="table-responsive border">
    <table class="table card-table table-vcenter datatable">
    <thead>
      <tr class="text-primary">
        <th class="text-center">User</th>
        <th>Birthday</th>
        <th>Position</th>
        <th class="text-center">Online Status</th>
        <th>Role</th>
        <th>Last Activity</th>
        <th class="text-center">Account Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td>
          <div class="me-auto d-flex align-items-center">
            <div class="d-inline-block position-relative me-2">
              <?php if($user->avatar): ?>
                <img class="avatar avatar-sm rounded-circle"
                src="<?php echo e(getSftpFile($user->avatar)); ?>"
                height="40" width="40"/>
              <?php else: ?>
                <span class="avatar avatar-sm rounded-circle"
                id="attachment-span-tag" style="height:40px;width:40px;"><?php echo e($user->initialName()); ?></span>
              <?php endif; ?>
            </span>
            </div>
            <div class="d-inline-block">
              <div class="text-reset fw-bold"><?php echo e($user->full_name); ?></div>
              <div class="text-muted text-nowrap fs-6"><i class="ti ti-mail me-1"></i><?php echo e($user->email); ?></div>
              <div class="text-muted fs-6"><i class="ti ti-phone me-1"></i><?php echo e($user->phone ?? 'Not set'); ?></div>
            </div>
          </div>
        </td>
        <td>
          <?php echo e($user->birthday? date('M d, Y', strtotime($user->birthday)) : 'Not set'); ?>

        </td>
        <td>
          <?php
            $bio = \App\Models\UserPosition::organizationWide()
              ->userWide($user->id)->first()
          ?>
          <?php echo e($bio?->position ?? ''); ?>

        </td>
        <td>
          <div class="text-center">
            <span class="badge bg-<?php echo e($user->isOnline() == 'online' ? 'green':'muted'); ?>-lt text-capitalize text-nowrap fw-normal fs-6 mt-1 mb-2"><?php echo e($user->isOnline() == 'online' ? 'online':'offline'); ?></span>
          </div>
        </td>
        <td>
          <?php $__currentLoopData = $user->roles->where('active_organization_id', auser()->active_organization_id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="#" class="role-permissions" data-bs-toggle="modal" data-role="<?php echo e($role->name); ?>" data-id="<?php echo e($user->id); ?>" data-bs-target="#modal-permissions"><?php echo e($role->name); ?></a>
            <?php if(!$loop->last): ?>, <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </td>
        <td>
          <?php echo e(lastLoggedIn($user)); ?>

        </td>
        <td>
          <div class="text-center">
            <span class="badge badge-outline text-nowrap text-<?php echo e($user->is_active? 'green':'muted'); ?> text-capitalize fw-normal fs-6"><?php echo e($user->is_active? 'Active':'Inactive'); ?></span>
          </div>
        </td>
        <td class="p-0 pe-1">
          <a href="#" class="btn-action p-0" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover" style="text-decoration:none">
            <i class="ti ti-dots-vertical icon"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item update-record" data-id="<?php echo e($user->id); ?>" data-bs-toggle="modal" data-bs-target="#editUser" href="#">
                <i class="ti ti-pencil me-2"></i>Edit User
              </a>
            </li>
            <li>
              <?php if($user->is_active): ?>
                <a class="dropdown-item status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-danger"
                data-url="<?php echo e(route('portal.organization.users.deactivate', $user->id)); ?>" style="color:#d63939!important">
                  <i class="ti ti-user-x me-2"></i> Disable User
                </a>
              <?php else: ?>
                <a class="dropdown-item status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-primary"
                data-url="<?php echo e(route('portal.organization.users.activate', $user->id)); ?>" style="color:#2fb344!important">
                  <i class="ti ti-user-check me-2"></i>Activate User
                </a>
              <?php endif; ?>
            </li>
          </ul>
        </td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="7" class="text-center">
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
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/users/table.blade.php ENDPATH**/ ?>