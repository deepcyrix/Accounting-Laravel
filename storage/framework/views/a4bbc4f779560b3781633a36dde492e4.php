<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Module</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Type</th>
          <th class="dtheader">Line 1</th>
          <th class="dtheader">Line 2</th>
          <th class="dtheader">City</th>
          <th class="dtheader">Region</th>
          <th class="dtheader">Country</th>
          <th class="dtheader">Zip/Postal Code</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($address->id); ?>">
          </td>
          <td>
            <?php echo e(class_basename($address->addressable->getMorphClass())); ?>

          </td>
          <td>
            <?php if($address->addressable instanceof App\Models\User): ?>
              <?php echo e($address->addressable->full_name); ?>

            <?php elseif($address->addressable instanceof App\Models\Organization): ?>
              <?php echo e($address->addressable->name); ?>

            <?php else: ?>
              <?php echo e($address->addressable?->entry); ?>

            <?php endif; ?>
          </td>
          <td><?php echo e(ucfirst($address->type)); ?></td>
          <td><?php echo e($address->line); ?></td>
          <td><?php echo e($address->line2); ?></td>
          <td><?php echo e($address->city); ?></td>
          <td><?php echo e($address->region); ?></td>
          <td><?php echo e($address->country); ?></td>
          <td><?php echo e($address->zip); ?></td>
          <td class="text-center"><?php echo e(date('M j, Y h:i A', strtotime($address->created_at))); ?></td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="<?php echo e($address->id); ?>" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('core.addresses.destroy', $address->id)); ?>"><i class="ti ti-trash"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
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
          <td colspan="9" class="text-center">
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
      <?php echo $addresses->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/addresses/table.blade.php ENDPATH**/ ?>