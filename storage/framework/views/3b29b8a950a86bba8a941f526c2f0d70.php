<header class="navbar navbar-expand-md navbar-light d-print-none">
  <div class="container-fluid">

    
    <a id="btn-openSidebar">
      <i class="hover-collapse ti ti-align-justified"></i>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
    </h1>
    <?php echo $__env->make('_layouts.sections.menu.menu-items.menu-tools', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="collapse navbar-collapse" id="navbarSupportedContent" >
      <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
        <ul class="navbar-nav">
          <?php if(!empty($menuData[0]) && isset($menuData[0])): ?>
            <?php $__currentLoopData = $menuData[0]->menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php switch($menu->type):
                case ('navheader'): ?>
                  <?php if(isset($menu->frole)): ?>
                    <?php if(auser()->frole() == $menu->frole || auser()->frole() == 'Administrator' || auser()->frole() == 'CEO'): ?>
                      <h5 class="ms-3 mt-2"> <?php echo e(strtoupper($menu->navheader)); ?></h5>
                    <?php endif; ?>
                  <?php else: ?>
                    <h5 class="ms-3 mt-2"> <?php echo e(strtoupper($menu->navheader)); ?></h5>
                  <?php endif; ?>
                  <?php break; ?>

                <?php case ('dropdown'): ?>
                  <?php if(isset($menu->frole)): ?>
                    <?php if(auser()->frole() == $menu->frole || auser()->frole() == 'Administrator' || auser()->frole() == 'CEO'): ?>
                      <?php echo $__env->make('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                  <?php else: ?>
                    <?php echo $__env->make('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php endif; ?>
                  <?php break; ?>

                <?php default: ?>
                  <?php if(isset($menu->frole)): ?>
                    <?php if(auser()->frole() == $menu->frole || auser()->frole() == 'Administrator' || auser()->frole() == 'CEO'): ?>
                      <?php echo $__env->make('_layouts.sections.menu.menu-items.item',['menu' => $menu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                  <?php else: ?>
                    <?php echo $__env->make('_layouts.sections.menu.menu-items.item',['menu' => $menu], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  <?php endif; ?>
              <?php endswitch; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</header>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/deep-horizontal.blade.php ENDPATH**/ ?>