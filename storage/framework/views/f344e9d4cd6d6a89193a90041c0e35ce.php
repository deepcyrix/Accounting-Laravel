<li class="nav-item <?php echo e(activeMenu($menu->slug ?? '')); ?>">
  <a class="nav-link" href="<?php if(isset($menu->url)): ?><?php echo e(asset($menu->url)); ?> <?php endif; ?>">
    <span class="nav-link-icon d-md-none d-lg-inline-block">
      <i class="ti ti-<?php echo e($menu->icon); ?>"></i>
    </span>
    <span class="nav-link-title"><?php echo e($menu->name); ?></span>
  </a>
</li>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/item.blade.php ENDPATH**/ ?>