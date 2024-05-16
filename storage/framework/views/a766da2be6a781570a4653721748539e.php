<a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
  <?php if(auser()->avatar): ?>
    <img class="avatar avatar-sm rounded-circle"
    src="<?php echo e(getSftpFile(auser()->avatar)); ?>"
    height="40" width="40"/>
  <?php else: ?>
    <span class="avatar avatar-sm rounded-circle"
    id="attachment-span-tag" style="height:40px;width:40px;"><?php echo e(auser()->initialName()); ?></span>
  <?php endif; ?>
</a>
<div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
    <div class="dropdown-item d-flex">
      <?php if(auser()->avatar): ?>
        <span class="avatar avatar-sm rounded-circle me-2" style="background-image: url('<?php echo e(getSftpFile(auser()->avatar)); ?>')"
        id="attachment-span-tag" style="height:40px;width:40px;">
        </span>
      <?php else: ?>
      <span class="avatar avatar-sm rounded-circle me-2"
        id="attachment-span-tag" style="height:40px;width:40px;"><?php echo e(auser()->initialName()); ?>

      </span>
      <?php endif; ?>
      <div class="d-flex flex-column">
        <?php echo e(auser()->full_name); ?>

        <?php
            $bio = \App\Models\UserPosition::organizationWide()
              ->userWide(auser()->id)->first()
          ?>
        <span class="text-muted"><?php echo e($bio?->position ?? ''); ?></span>
      </div>
    </div>
    <a href="<?php echo e(route('account.profile')); ?>" class="dropdown-item <?php echo e(activeMenu('account.profile')); ?> ps-3"><i class="ti ti-settings me-1"></i>My Account</a>
    <?php if(auth()->guard()->check()): ?>
      <a class="dropdown-item ps-3" href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="ti ti-door-exit me-1"></i>Logout
      </a>
      <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
          <?php echo csrf_field(); ?>
      </form>
    <?php endif; ?>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/user-dropdown.blade.php ENDPATH**/ ?>