<style>
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
  th:nth-child(1),
  td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    color: #2487c8;
    font-weight: normal;
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
</style>
<div class="table-scroll ">
  <table id="dt-fund-trans" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
    <thead>
      <tr>
        <th style="background: #fff; color: #206bc4;"><input class="form-check-input my-0 align-middle checkAll" style="margin-right: 15px" type="checkbox" aria-label="Select all record"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code', 'Fund Code'));?></th>
        <th style="background: #fff; color: #206bc4;"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('date', 'Trans Date'));?></th>
        <th style="background: #fff; color: #206bc4;"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('desc', 'Description'));?></th>
        <th style="background: #fff; color: #206bc4;" class="text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('withdrawal', 'Expenses'));?></th>
        <th style="background: #fff; color: #206bc4;" class="text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('deposit', 'Replenishment'));?></th>
        <th style="background: #fff; color: #206bc4;" class="text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('balance'));?></th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Variance</th>
        <th style="background: #fff; color: #206bc4;"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('remarks'));?></th>
        <th style="background: #fff; color: #206bc4;"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('reference', 'Reference ID'));?></th>
        <th style="background: #fff; color: #206bc4;">Source <br/ >Docs</th>
        <th style="background: #fff; color: #206bc4;"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('vat_input', 'VAT Input'));?></th>
        <th style="background: #fff; color: #206bc4;"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('vat_output', 'VAT Output'));?></th>
        <th style="background: #fff; color: #206bc4;"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
        <th style="background: #fff; color: #206bc4;">Created By</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody id="entitybody">
      <tr>
        <td>
          <input type="checkbox" class="dt-checkboxes form-check-input my-0" style="margin-right: 12px" value="0">
          <span class="text-primary font-bold">Beginning Balance: </span>
        </td>
        <td></td>
        <td colspan="3"></td>
        <td class="text-end"><?php echo e(numReport($fundAcct->balances()->beginning()->first()?->balance)); ?></td>
        <td colspan="9"></td>
      </tr>
      <?php $__empty_1 = true; $__currentLoopData = $fundTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td>
              <input type="checkbox" class="dt-checkboxes form-check-input my-0" style="margin-right: 12px" value="<?php echo e($item->id); ?>">
              <a href="#"><?php echo e($item->code); ?></a>
            </td>
            <td><?php echo e(date('Y-m-d', strtotime($item->date))); ?></td>
            <td><?php echo e($item->desc); ?></td>
            <td class="text-end"><?php echo e(format2Dec($item->withdrawal)); ?></td>
            <td class="text-end"><?php echo e(format2Dec($item->deposit)); ?></td>
            <td class="text-end"><?php echo e(format2Dec($item->balance)); ?></td>
            <?php
              $cbalance = $item->previousBalance - $item->withdrawal + $item->deposit;
              $variance = $item->balance - $cbalance;
            ?>
            <td class="text-end text-danger"><?php echo e(format2Dec($variance)); ?></td>
            <td><?php echo e($item->remarks); ?></td>
            <td><?php echo e($item->reference); ?></td>
            <?php if($item->attachments()->first()): ?>
            <td class="text-center">
              <a href="<?php echo e(route(userside().'.media-files.retrieve', $item->attachments()->first()->uuid)); ?>" class="file-attach text-center " target="_blank">
                <i class="ti ti-file" data-bs-toggle="tooltip" data-bs-placement="top" title="Download File"></i>
              </a>
            </td>
            <?php else: ?>
            <td>-</td>
            <?php endif; ?>
            <td><?php echo e($item->vat_input); ?></td>
            <td><?php echo e($item->vat_output); ?></td>
            <td><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
            <td><?php echo e($item->creator?->full_name); ?></td>
            <td class="text-end">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update fund-transactions')): ?>
                <span class="text-nowrap"><a class="me-1 edit-record text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#addFundTrans"
                data-id="<?php echo e(encrypt($item->code)); ?>"><i class="ti ti-edit"></i></a>
                </span>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update fund-transactions')): ?>
                <span class="text-nowrap disabled-tbl-action cursor-not-allowed"><a><i class="ti ti-edit"></i></a>
                </span>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete fund-transactions')): ?>
                <a class="delete-record text-hover me-1 text-decoration-none" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route(userside().'.fund-transactions.destroy', $item->id)); ?>">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete fund-transactions')): ?>
                <a class="delete-record me-1 disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr>
        <td colspan="16" class="text-center">
          <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div class="px-3">
    <?php echo $fundTransactions->render(); ?>

  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/funding/fund-transactions/table.blade.php ENDPATH**/ ?>