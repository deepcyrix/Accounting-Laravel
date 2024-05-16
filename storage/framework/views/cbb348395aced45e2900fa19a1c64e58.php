<div class="navbar-nav flex-row order-md-last">
  <div class="d-none d-md-flex">
    <div class="nav-item d-none d-md-flex">
      
    </div>
    <div class="nav-item d-none d-md-flex">
      <a class="nav-link nav-link-expand px-0" title="Maximize">
        <i class="ti ti-maximize icon" style="cursor:pointer"></i>
      </a>
    </div>
    <div class="nav-item d-md-flex">
      <a href="#" id="search-open" class="nav-link px-0">
        <i class="ti ti-search icon"></i>
      </a>
    </div>
    
    <div class="nav-item dropdown d-md-flex">
      <?php echo $__env->make('_layouts.sections.menu.menu-items.user-notifications', 
      [
        'notifications' => auser()->notifications->filter(function ($notification){
          return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        }),
        'unread_notifications' => auser()->unreadNotifications->filter(function ($notification){
          return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        })
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>

  <div class="nav-item dropdown">
    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
      <?php if(auser()->avatar): ?>
        <img class="avatar avatar-sm rounded-circle"
        src="<?php echo e(getSftpFile(auser()->avatar)); ?>"
        height="40" width="40"/>
      <?php else: ?>
        <span class="avatar avatar-sm rounded-circle"
        id="attachment-span-tag" style="height:40px;width:40px;"><?php echo e(auser()->initialName()); ?></span>
      <?php endif; ?>
      <div class="d-none d-xl-block ps-2">
        <div><?php echo e(auser()->full_name); ?></div>
        <div class="mt-1 small text-muted"><?php echo e(auser()->bio); ?></div>
      </div>
    </a>
    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
      <a href="<?php echo e(route('account.profile')); ?>" class="dropdown-item <?php echo e(activeMenu('account.profile')); ?>"><i class="ti ti-settings me-1"></i>Profile & account</a>
        <?php if(auth()->guard()->check()): ?>
          <a class="dropdown-item" href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="ti ti-door-exit me-1"></i>Logout
          </a>
          <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
              <?php echo csrf_field(); ?>
          </form>
        <?php endif; ?>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/menu-tools.blade.php ENDPATH**/ ?>