<?php $__env->startSection('page-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/contents/avatar.css')); ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/select2/select2-first-style.css')); ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/select2/select2-second-style.css')); ?>">
  <style>
    .card {
      border: transparent;
    }
  </style>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<div class="mb-3">
  <header class="navbar navbar-expand-md navbar-light d-print-none">
    <div class="container-fluid">
      <div class="d-flex justify-content-start">
        <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
          <?php echo e($user->full_name); ?> </a>
        </h1>
        <div class="d-flex align-items-center">
          <div class="me-3" data-bs-toggle="tooltip" data-bs-placement="top" title="Position">
            <i class="ti ti-building-factory fw-bold me-1"></i> <?php echo e($user->position ?? 'Not set...'); ?>

          </div>
        </div>
      </div>
      <div class="navbar-nav order-md-last">
        <div class="d-flex align-items-center">
          <?php $__empty_1 = true; $__currentLoopData = $user->getRoleNames(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="badge bg-primary d-inline-flex align-items-center me-2">
              <i class="ti ti-user-check icon me-2"></i>
              <span><?php echo e($role); ?></span>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="badge bg-warning d-inline-flex align-items-center me-2">
              <i class="ti ti-user-exclamation icon me-2"></i><i class=""></i>
              <span>No role</span>
            </div>
          <?php endif; ?>
          <?php if($user->isOnline() == 'online'): ?>
            <div class="badge bg-warning d-inline-flex align-items-center">
              <i class="ti ti-circle-check icon me-2"></i>
              <span>Online</span>
            </div>
          <?php else: ?>
            <div class="badge bg-muted d-inline-flex align-items-center">
              <i class="ti ti-zzz icon me-2"></i>
              <span>Offline</span>
            </div>
          <?php endif; ?>
          <div class="dropdown ms-2">
            <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="ti ti-dots-vertical icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item text-green" data-id="<?php echo e($user->id); ?>" data-bs-toggle="modal" href="#inviteUsers" role="button" aria-controls="offcanvasEnd"><i class="ti ti-pencil me-2"></i>Edit</a>
              <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('deep.users.destroy', $user->id)); ?>"><i class="ti ti-trash me-2"></i>Delete</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/user-header-menu.blade.php ENDPATH**/ ?>