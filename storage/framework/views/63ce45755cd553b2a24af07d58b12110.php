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
<div class="card">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all productItems"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('name'));?></th>
          
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('currency'));?></th>
          <th class="dtheader text-end"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('amount'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('unit'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('quantity'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('kind'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('vat_type', 'VAT Type'));?></th>
          
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('description'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('created_at', 'Created At'));?></th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        <?php $__empty_1 = true; $__currentLoopData = $productItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td>
            <input class="form-check-input align-middle my-0" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
            <a href="#">
              <?php echo e($item->code); ?>

            </a>
          </td>
          <td><?php echo e($item->name); ?></td>
          <td style="max-width: 50px;" class="text-end">
            <?php echo e($item->moneyable?->iso_code ?? 'PHP'); ?>

          </td>
          <td class="text-end"><?php echo e(accting_format($item->amount, getDocSymbol($item))); ?></td>
          <td><?php echo e(strtoupper($item->unit)); ?></td>
          <td class="text-end"><?php echo e(remDec($item->duration)); ?></td>
          <td><?php echo e($item->kind == 'exvat'? 'Ex VAT': 'Inc VAT'); ?></td>
          <td><?php echo e($item->vat_type == 'VATable'? 'VAT Sales': $item->vat_type); ?></td>
          <td class="text-wrap"><?php echo e($item->description); ?></td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td class="text-end">
            <span class="text-nowrap">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update product-items')): ?>
                <a class="me-1 update-product text-decoration-none cursor-pointer" id="item-edit" data-id="<?php echo e($item->id); ?>" data-bs-toggle="modal" data-bs-target="#modal-edit-product"><i class="ti ti-edit"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update product-items')): ?>
                <a class="me-1 update-product text-muted cursor-not-allowed" id="item-edit"><i class="ti ti-edit"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete product-items')): ?>
                <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.product-items.destroy', $item->id)); ?>"><i class="ti ti-trash"></i>
                </a>
              <?php endif; ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete product-items')): ?>
                <a class="text-muted cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              <?php endif; ?>
            </span>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="14" class="text-center">
            <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
    <div class="px-3">
      <?php echo $productItems->render(); ?>

    </div>
</div>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/product-items/table.blade.php ENDPATH**/ ?>