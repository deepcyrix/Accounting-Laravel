<aside class="navbar navbar-vertical navbar-expand-lg navbar-transparent">
  <div class="container-fluid">

    
    <div id="sidebar-header" class="d-flex align-items-center">
      <a href="/" class="navbar-brand navbar-brand-autodark">
        <img src="<?php echo e(asset('doi/assets/branding/maxima.png')); ?>" width="110" height="32" alt="<?php echo e(env('APP_NAME')); ?>" class="navbar-brand-image">
      </a>
      <a id="btn-closeSidebar" class="ms-auto">
        <i class="ti ti-chevrons-left"></i>
      </a>
    </div>
    

    <div class="navbar-collapse" id="navbar-menu">
      <ul class="navbar-nav pt-lg-3">
        <?php if(!empty($menuData[1]) && isset($menuData[1])): ?>
          <?php $__currentLoopData = $menuData[1]->menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php switch($menu->type):
              case ('navheader'): ?>
                <?php if(isset($menu->permission)): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check($menu->permission)): ?>
                    <h5 class="ms-3 mt-2">
                      <?php echo e(strtoupper($menu->navheader)); ?>

                    </h5>
                  <?php endif; ?>
                <?php else: ?>
                  <h5 class="ms-3 mt-2"><?php echo e(strtoupper($menu->navheader)); ?></h5>
                <?php endif; ?>
                <?php break; ?>

              <?php case ('dropdown'): ?>
                <?php if(isset($menu->permission)): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check($menu->permission)): ?>
                    <?php echo $__env->make('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php endif; ?>
                <?php else: ?>
                  <?php echo $__env->make('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
                <?php break; ?>

              <?php default: ?>
                <?php if($menu->type == 'url'): ?>
                  <li class="nav-item">
                    <a class="nav-link" href="<?php echo e($menu->url); ?>" target="_blank">
                      <span class="nav-link-icon d-md-none d-lg-inline-block">
                        <i class="ti ti-<?php echo e($menu->icon); ?>"></i>
                      </span>
                      <span class="nav-link-title"><?php echo e($menu->name); ?></span>
                    </a>
                  </li>
                <?php else: ?>
                  <?php if(isset($menu->permission)): ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check($menu->permission)): ?>
                      <?php echo $__env->make('_layouts.sections.menu.menu-items.item',['menu' => $menu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                  <?php else: ?>
                    <?php echo $__env->make('_layouts.sections.menu.menu-items.item',['menu' => $menu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php endif; ?>
                <?php endif; ?>
            <?php endswitch; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</aside>


<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/deep-vertical.blade.php ENDPATH**/ ?>