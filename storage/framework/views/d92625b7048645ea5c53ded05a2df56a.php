<div id="topnav-notifs" class="nav-item dropdown d-none d-md-flex me-3">
  <a href="" class="nav-link px-0"  data-bs-toggle="dropdown"  data-bs-auto-close="outside" tabindex="-1" aria-label="Show notifications">
    <i class="ti ti-bell icon"></i>
    <?php if($unread_notifications->count() > 0): ?>
      <span class="badge badge-pill bg-red mb-3 fs-6" id="notif-count"><?php echo e($unread_notifications->count()); ?></span></h3>
    <?php else: ?>
      <span class="bell" id="bell"></span>
      </h3>
    <?php endif; ?>
    </span>
  </a>
  <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
    <?php echo $__env->make('_layouts.sections.menu.menu-items.notifications', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/user-notifications.blade.php ENDPATH**/ ?>