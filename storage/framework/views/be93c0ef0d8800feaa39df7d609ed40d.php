<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('page-styles'); ?>
<style>
    .read-notification{
        background-color: #f2f4f4;
    }
    .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active{
      background-color: #407BFF;
      color: white;
    }

    .theme-dark .list-group-item-action:hover, .theme-dark .list-group-item-action:focus{
      background-color: #1b2434 !important;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-12">
        <div class="row d-flex justify-content-center mb-3">
          <div class="col-sm-12 col-md-10 col-lg-8">
            <div class="card mb-3">
              <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notification-header',['unread_notifications' => $unread_notifications]);

$__html = app('livewire')->mount($__name, $__params, 'lw-3627163949-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
              <div class="tab-content">
                <div class="tab-pane fade show active" id="all-notif-avatar1" role="tabpanel" aria-labelledby="all-notif-tab">
                  <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notification');

$__html = app('livewire')->mount($__name, $__params, 'lw-3627163949-1', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                </div>
                <div class="tab-pane fade" id="unread-avatar1" role="tabpanel" aria-labelledby="unread-tab">
                  <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notification');

$__html = app('livewire')->mount($__name, $__params, 'lw-3627163949-2', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/pages/notifications.blade.php ENDPATH**/ ?>