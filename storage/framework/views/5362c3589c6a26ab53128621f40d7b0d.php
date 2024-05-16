<a href="<?php echo e(route($route)); ?>" class="list-group-item list-group-item-action d-flex align-items-center <?php echo e(activeSideMenu($route, strtolower($label))); ?>">
  <div class="row">
    <div class="col-auto">
        <div class="sw-9 sh-10 d-inline-block d-flex justify-content-center align-items-center">
            <i class="ti ti-<?php echo e($icon); ?> icon text-primary"></i>
        </div>
    </div>
    <div class="col">
      <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
          <div class="d-flex flex-column">
          <div class="text-alternate"><?php echo e($label); ?></div>
          <div class="text-small text-muted"><?php echo e($description); ?></div>
          </div>
      </div>
    </div>
  </div>
</a>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/sidemenu-item.blade.php ENDPATH**/ ?>