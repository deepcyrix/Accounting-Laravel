<div class="dropdown-menu">
  <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e($submenu->url); ?>" class="dropdown-item">
      <span class="nav-link-icon d-md-none d-lg-inline-block">
        <i class="ti ti-<?php echo e($submenu->icon); ?>"></i>
      </span>
      <span class="nav-link-title"><?php echo e($submenu->name); ?></span>
    </a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/submenu-dropitem.blade.php ENDPATH**/ ?>