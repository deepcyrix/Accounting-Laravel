<div class="dropdown-menu">
  <div class="dropdown-menu-columns">
    <div class="dropdown-menu-column">
      <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($submenu->dropend == "true"): ?>
          <div class="dropend">
            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button">
              
              <span class="nav-link-title"><?php echo e($submenu->name); ?></span>
            </a>
            <?php if(isset($submenu->dropitems)): ?>
              <?php echo $__env->make('_layouts.sections.menu.menu-items.submenu-dropitem',['menu' => $submenu->dropitems], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <a class="dropdown-item" href="<?php if(isset($submenu->url)): ?><?php echo e(asset($submenu->url)); ?> <?php endif; ?>">
            
            <span class="nav-link-title"><?php echo e($submenu->name); ?></span>
          </a>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/vertical-submenu.blade.php ENDPATH**/ ?>