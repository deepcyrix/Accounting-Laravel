<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Type</th>
          <th class="dtheader">industry</th>
          <th class="dtheader">Status</th>
          <th class="dtheader text-center">Icon Logo</th>
          <th class="dtheader">Platforms</th>
          <th class="dtheader text-center">Users</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($organization->id); ?>">
          </td>
          <td><?php echo e($organization->code); ?></td>
          <td class="text-primary">
            <a href="<?php echo e(route('deep.organizations.show', encrypt($organization->code))); ?>"><?php echo e($organization->name); ?></a>
          </td>
          <td>
            <?php echo e(ucfirst($organization->type)); ?>

          </td>
          <td>
            <?php echo e(ucfirst($organization->industry->name ?? '')); ?>

          </td>
          <td>
            <?php echo e(ucfirst($organization->status)); ?>

          </td>
          <td class="text-center">
            <?php if($organization->uuid && $organization->icon_logo): ?>
              <span class="avatar avatar" style="background-image: url(
                <?php echo e(getSftpFile($organization->icon_logo)); ?>)">
              </span>
            <?php else: ?>
              <span class="avatar avatar" style="background-image: url(<?php echo e(asset('/doi/assets/branding/maxima-icon.png')); ?>)">
              </span>
            <?php endif; ?>
          </td>
          <td>
            <?php $__currentLoopData = $organization->platforms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                <?php echo e($platform->name); ?>

              </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </td>
          <td class="text-center"><?php echo e($organization->users()->count()); ?></td>
          <td class="text-center"><?php echo e(date('M j, Y h:i A', strtotime($organization->created_at))); ?></td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="<?php echo e($organization->id); ?>" data-bs-toggle="offcanvas" href="#add-org" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.organizations.destroy', $organization->id)); ?>"><i class="ti ti-trash text-decoration-none"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" <?php echo e(route('deep.organizations.show', $organization->code)); ?>">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li class="mt-0 mb-0">
                <hr class="dropdown-divider">
              </li>
              <li>
                <?php if(!$organization->profile): ?>
                <a class="dropdown-item profile-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-profile" data-id="<?php echo e(encrypt($organization->code)); ?>">
                  Org Profile
                </a>
                <?php else: ?>
                <a class="dropdown-item profile-update-record" href="javascript:void(0);" data-bs-toggle="modal"
                data-bs-target="#entity-profile"
                data-cipher="<?php echo e(encrypt($organization->code)); ?>"
                data-id="<?php echo e($organization->profile->id); ?>">
                  Org Profile
                </a>
                <?php endif; ?>
              </li>
              <li class="mt-0 mb-0">
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-symlink me-1"></i>View PRF</a></li>
              <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-report me-1"></i>View Liquidation</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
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
      <?php echo $organizations->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/organizations/table.blade.php ENDPATH**/ ?>