<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">

    <?php echo $__env->make('_partials.sidemenu-item', [
      'route' => 'portal.aging-reports.index',
      'label' => 'Detailed Report',
      'description' => 'Aging per Invoice order by most days outanding.',
      'icon' => 'file-invoice'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('_partials.sidemenu-item', [
      'route' => 'portal.aging-reports.perCustomer',
      'label' => 'Per Customer',
      'description' => 'computed from Detailed Aging Report summarized by Customer',
      'icon' => 'file-invoice'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('_partials.sidemenu-item', [
      'route' => 'portal.aging-reports.statement',
      'label' => 'Statement of Account',
      'description' => 'Generate a breakdown of invoice per Customer',
      'icon' => 'file-invoice'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/_partials/sidemenu.blade.php ENDPATH**/ ?>