<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">

    <?php echo $__env->make('_partials.sidemenu-item', [
      'route' => 'portal.master-lists.customers',
      'label' => 'Customers',
      'description' => 'List of all the organizations customer',
      'icon' => 'users'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list projects')): ?>
      <?php echo $__env->make('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.projects',
        'label' => 'Projects',
        'description' => 'List of all the organizations project',
        'icon' => 'checklist'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list product-items')): ?>
      <?php echo $__env->make('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.product-items',
        'label' => 'Product Items',
        'description' => 'List of all the product items',
        'icon' => 'dice'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list service-items')): ?>
      <?php echo $__env->make('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.service-items',
        'label' => 'Service Items',
        'description' => 'List of all the service items',
        'icon' => 'dice'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list vendors')): ?>
      <?php echo $__env->make('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.vendors',
        'label' => 'Vendors',
        'description' => 'List of all the vendors',
        'icon' => 'building-store'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list approvers')): ?>
      <?php echo $__env->make('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.approvers',
        'label' => 'Approvers',
        'description' => 'List of all the document approvers',
        'icon' => 'signature'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/_partials/masterlist-sidemenu.blade.php ENDPATH**/ ?>