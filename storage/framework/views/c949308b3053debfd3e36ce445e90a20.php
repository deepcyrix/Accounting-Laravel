<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('type'));?></th>
          <th class="dtheader">Entry</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('email'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('tin'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('contact_num', 'Contact'));?></th>
          <th class="dtheader">Address</th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($record->id); ?>">
          </td>
          <td>
            <a href="<?php echo e(route('portal.vendors.show', encrypt($record->code))); ?>">
              <?php echo e($record->code); ?>

            </a>
          </td>
          <td><?php echo e($record->company_name? 'Corporate': 'Individual'); ?></td>
          <td><?php echo e($record->entry); ?></td>
          <td><?php echo e($record->email); ?></td>
          <td><?php echo e($record->tin); ?></td>
          <td><?php echo e($record->contact_num); ?></td>
          <td>
            <?php if($record->activeAddress()): ?>
              <span class="badge badge-pill bg-blue text-capitalize">
                <?php echo e($record->activeAddress()->type ?? ''); ?>

              </span>
              <br>
            <?php endif; ?>

            <?php echo $record->activeAddress()->entry ?? ''; ?>

            <a class="text-decoration-none" href="<?php echo e(route('core.addresses.book' , [ 'model'=> class_basename($record) ,'id'=> encrypt($record->code), 'storeurl' => true])); ?>">
              <i class="ti ti-address-book"></i>
            </a>
          </td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($record->created_at))); ?></td>
          <td class="text-end">
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update vendors')): ?>
                <a class="me-1 update-record update-vendorx text-decoration-none cursor-pointer" data-id="<?php echo e($record->id); ?>" data-bs-toggle="modal" data-bs-target="#modal-vendor-create"><i class="ti ti-edit"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update vendors')): ?>
                <a class="me-1 update-record update-vendorx text-muted cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete vendors')): ?>
                <a href="javascript:void(0);" class="text-decoration-none text-hover" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.vendors.destroy-vendor', $record->id)); ?>"><i class="ti ti-trash"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete vendors')): ?>
                <a class="text-muted cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              <?php endif; ?>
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
      <?php echo $vendors->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/vendors/table.blade.php ENDPATH**/ ?>