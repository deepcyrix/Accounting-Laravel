<div class="dropdown">
  <button id="create-dropdown" class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
    <i class="ti ti-plus me-1 icon"></i> New
  </button>
  <div class="dropdown-menu dropdown-menu-end">
    <a class="dropdown-item" href="<?php echo e(route($side .'.budget-allocations.create', ['type' => 'onetime'])); ?>">
       Onetime
    </a>
    <a class="dropdown-item" href="<?php echo e(route($side .'.budget-allocations.create', ['type' => 'daily'])); ?>">
       Daily
    </a>
    <a class="dropdown-item" href="<?php echo e(route($side .'.budget-allocations.create', ['type' => 'weekly'])); ?>">
       Weekly
    </a>
    <a class="dropdown-item" href="<?php echo e(route($side .'.budget-allocations.create', ['type' => 'monthly'])); ?>">
       Monthly
    </a>
    <a class="dropdown-item" href="<?php echo e(route($side .'.budget-allocations.create', ['type' => 'quarterly'])); ?>">
       Quarterly
    </a>
    <a class="dropdown-item" href="<?php echo e(route($side .'.budget-allocations.create', ['type' => 'yearly'])); ?>">
       Yearly
    </a>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/ba-multi-new.blade.php ENDPATH**/ ?>