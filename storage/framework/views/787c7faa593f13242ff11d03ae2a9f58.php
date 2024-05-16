<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
    <span class="nav-link-icon d-md-none d-lg-inline-block">
      <i class="ti ti-<?php echo e($menu->icon); ?>"></i>
    </span>
    <span class="nav-link-title"><?php echo e($menu->name); ?></span>
  </a>
  <?php if(isset($menu->submenu)): ?>
    <?php echo $__env->make('_layouts.sections.menu.menu-items.vertical-submenu',['menu' => $menu->submenu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>
</li>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/dropdown.blade.php ENDPATH**/ ?>