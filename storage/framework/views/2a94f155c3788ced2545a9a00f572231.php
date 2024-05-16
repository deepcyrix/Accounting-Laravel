<a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
  <?php if(auser()->organization->icon_logo): ?>
    <img class="avatar avatar-xs rounded-circle"
    src="<?php echo e(getSftpFile(auser()->organization->icon_logo)); ?>" />
  <?php else: ?>
    <span class="avatar avatar-xs rounded-circle"
    id="attachment-span-tag"><?php echo e(ucfirst(auser()->organization->name[0])); ?></span>
  <?php endif; ?>
  <div class="d-none d-xl-block ps-2">
    <div>
      <?php if(auser()->active_organization_id): ?>
        <?php $__currentLoopData = auser()->organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userOrg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if($userOrg->id == auser()->active_organization_id): ?>
            <strong><?php echo e($userOrg->name); ?></strong>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </div>
  </div>
  <span class="ms-1 me-3"><i class="ti ti-chevron-down"></i></span>
</a>

<div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view organizations')): ?>
    <a href="<?php echo e(route('portal.organization.index')); ?>" class="dropdown-item <?php echo e(activeMenu('account.profile')); ?>"><i class="ti ti-settings me-1"></i>Manage Organization</a>
  <?php endif; ?>
  
    <a href="<?php echo e(route('portal.master-lists.customers')); ?>" class="dropdown-item <?php echo e(activeMenu('account.profile')); ?>"><i class="ti ti-hierarchy me-1"></i>Manage Masterlist</a>
  
  <?php if(auser()->organizations()->count() > 1): ?>
    <div class="dropdown-divider mt-0"></div>
    <label class="subheader px-3 py-2">Switch Organization</label>
    <?php if(auser()->active_organization_id): ?>
      <?php $__currentLoopData = auser()->organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userOrg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($userOrg->id != auser()->active_organization_id): ?>
          <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Set As Active">
            <a href="<?php echo e(route('portal.company.activate', encrypt($userOrg->code))); ?>" class="dropdown-item">
              <i class="ti ti-building-skyscraper me-1"></i>
              <strong><?php echo e($userOrg->name); ?></strong>
            </a>
          </span>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/org-dropdown.blade.php ENDPATH**/ ?>