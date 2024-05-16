<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view organizations')): ?>
      <?php echo $__env->make('_partials.sidemenu-item', [
        'route' => 'portal.organization.index',
        'label' => 'Invoice Settings',
        'description' => 'Setup billing invoice information',
        'icon' => 'file-invoice'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view organizations')): ?>
      <?php echo $__env->make('_partials.sidemenu-item', [
        'route' => 'portal.organization.bank-settings.index',
        'label' => 'Currency Settings',
        'description' => 'Currency Settings',
        'icon' => 'coin'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view organizations')): ?>
      <?php echo $__env->make('_partials.sidemenu-item', [
        'route' => 'portal.organization.document-settings.index',
        'label' => 'Signatories Settings',
        'description' => 'Setup signatories for documents',
        'icon' => 'signature'
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

    

    

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list organizations')): ?>
    <?php echo $__env->make('_partials.sidemenu-item', [
      'route' => 'portal.organization.logs',
      'label' => 'Activity Log',
      'description' => 'View all activities and audit trail',
      'icon' => 'activity'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('list users')): ?>
    <?php echo $__env->make('_partials.sidemenu-item', [
      'route' => 'portal.organization.users',
      'label' => 'Users',
      'description' => 'Manage all organization users',
      'icon' => 'users'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/_partials/sidemenu.blade.php ENDPATH**/ ?>