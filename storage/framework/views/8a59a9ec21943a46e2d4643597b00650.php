<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Company</th>
          <th class="dtheader">First Name</th>
          <th class="dtheader">Middle Name</th>
          <th class="dtheader">Last Name</th>
          <th class="dtheader">Email</th>
          <th class="dtheader">TIN</th>
          <th class="dtheader">Contact</th>
          <th class="dtheader">Address</th>
          <th class="dtheader">Organization</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($entry->id); ?>">
          </td>
          <td><?php echo e($entry->code); ?></td>
          <td><?php echo e($entry->company_name); ?></td>
          <td><?php echo e($entry->first_name); ?></td>
          <td><?php echo e($entry->middle_name); ?></td>
          <td><?php echo e($entry->last_name); ?></td>
          <td><?php echo e($entry->email); ?></td>
          <td><?php echo e($entry->tin); ?></td>
          <td><?php echo e($entry->contact_num); ?></td>
          <td>
            <?php if($entry->activeAddress()): ?>
              <span class="badge badge-pill bg-blue text-capitalize">
                <?php echo e($entry->activeAddress()->type ?? ''); ?>

              </span>
              <br>
            <?php endif; ?>

            <?php echo $entry->activeAddress()->entry ?? '-'; ?>

            <a href="<?php echo e(route('core.addresses.book' , [ 'model'=> class_basename($entry) ,'id'=> encrypt($entry->code), 'storeurl' => true])); ?>">
              <i class="ti ti-address-book"></i>
            </a>
          </td>
          <td><?php echo e($entry->organization?->name); ?></td>
          <td class="text-center"><?php echo e(date('M j, Y h:i A', strtotime($entry->created_at))); ?></td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="<?php echo e($entry->id); ?>" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('core.customers.destroy', $entry->id)); ?>"><i class="ti ti-trash"></i>
              </a>
            </span>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="13" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $entries->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/customers/table.blade.php ENDPATH**/ ?>