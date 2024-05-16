<style>
  #notif-main-dropdown { width: 533px}
  #notif-list { max-height: 320px }
  #notif-list > .list-group-item {
    background-color: #f7fafce;
  }
  #notif-list > .list-group-item.read {
    background: transparent;
  }
  #notif-list > .list-group-item:hover{
    background-color: #e4ebf5 !important;
  }
  #notif-list a.notif-dropdown { padding: 3px 1px;}
  #notif-list a.notif-dropdown:hover {
    background: #fff;
    padding: 4px 0px 2px;
    border: 1px solid #aec6e2;
    border-radius: 5rem;
  }
  .notif-icon { font-size: 1.17em; }
  .notif-date { font-size: 0.865em; }
  .markAs {
    position: absolute;
    width: auto;
    height: auto;
    top: 42%; 
    right: 12px;
    z-index: 999;
  }
</style>
<div id="notif-main-dropdown" class="card">
  <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notification-header',['unread_notifications' => $unread_notifications]);

$__html = app('livewire')->mount($__name, $__params, 'lw-2569526999-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
  <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
    <div class="tab-content">
      <div class="tab-pane fade show active" id="all-notif-avatar1" role="tabpanel" aria-labelledby="all-notif-tab">
        <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
          <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notification');

$__html = app('livewire')->mount($__name, $__params, 'lw-2569526999-1', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
      </div>
      <div class="tab-pane fade" id="unread-avatar1" role="tabpanel" aria-labelledby="unread-tab">
        <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
          <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notification');

$__html = app('livewire')->mount($__name, $__params, 'lw-2569526999-2', $__slots ?? [], get_defined_vars());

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
  <div class="card-footer d-flex justify-content-center">
    <a href="<?php echo e(route('account.notifications')); ?>">View All Received Notification</a>
  </div>
</div>


<?php $__env->startPush('scripts'); ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Redirects the notification to the url when clicked, except the '.download-link' and/or '.markAs' elements.
      document.querySelectorAll('.redirect-notif').forEach(function(notif) {
        notif.addEventListener('click', function(event) {
          if (!event.target.closest('.download-link, .markAs')) {
            window.location.href = $(this).data('redirect_link');
          }
        });
      });
    });
  </script>
<?php $__env->stopPush(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/notifications.blade.php ENDPATH**/ ?>