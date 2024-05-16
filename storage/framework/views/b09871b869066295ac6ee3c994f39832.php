<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Date</th>
          <th class="dtheader">Conversion Amount</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">Created At</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $conversionRates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($rate->id); ?>">
          </td>
          <td><?php echo e(date('M j, Y', strtotime($rate->date))); ?></td>
          <td>
            1 <?php echo e($rate->targetCurrency->iso_code); ?> = <?php echo e($rate->baseCurrency->iso_code); ?> <?php echo e(accting_format($rate->amount)); ?>

          </td>
          <td><?php echo e($rate->remarks); ?></td>
          <td><?php echo e($rate->created_at? date('M j, Y h:i A', strtotime($rate->created_at)):'-'); ?></td>
          <td class="text-end">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="<?php echo e($rate->id); ?>" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.conversion-rates.destroy', $rate->id)); ?>"><i class="ti ti-trash"></i>
              </a>
            </span>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="6" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $conversionRates->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/conversion-rates/table.blade.php ENDPATH**/ ?>