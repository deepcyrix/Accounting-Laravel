<style>
.list-group-item:hover{
  background-color: #f4f7fb;
}
</style>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Notification</h3>
    <div class="ms-auto lh-1">
      <a href="#" class="fs-5 mark-all-read" id="mark-all-read">
        <?php echo e($notifications->empty() ?  'Mark all as read' : ''); ?>

      </a>
    </div>
  </div>
  <div class="list-group list-group-flush list-group-hoverable card-body-scrollable" id="notif-list" style="max-height: 300px; width: 530.6px !important;">

    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="list-group-item list-group-item-action notif-item "  id="notification-tab<?php echo e($notification->id); ?>">
      <a href="<?php echo e($notification->data['link']); ?>" class="row align-items-center text-decoration-none mark-as-read" data-id="<?php echo e($notification->id); ?>">
        <div class="col-auto">
          <?php
            $bgColor = 'bg-primary';
            if(isset($notification->data['type'])){
              switch ($notification->data['type']) {
              case 'due':
              case 'danger':
                $bgColor = 'bg-pink';
                break;
              case 'announcement':
              case 'primary':
                $bgColor = 'bg-blue';
                break;
              case 'success':
                $bgColor = 'bg-green';
                break;
              case 'reminder':
              case 'warning':
                $bgColor = 'bg-yellow';
                break;
              default:
                $bgColor = 'bg-primary';
                break;
              }
            }
          ?>
          <span class="status-dot status-dot-animated <?php echo e($bgColor); ?> d-block"></span>
        </div>
        <div class="col text-truncate">
          <span class="text-primary fw-bold d-block"><?php echo e($notification->data['title']); ?></span>
          <div class="d-block text-muted text-truncate mt-n1">
            <?php echo e($notification->data['message']); ?>

          </div>
        </div>
        <div class="col-auto">
          <div class="text-muted fs-5 float-end">
            <?php echo e($notification->created_at?->diffForHumans()); ?>

          </div>
          <div class="col">
            <span class="span-mar float-end fs-5 mark-as-read" data-id="<?php echo e($notification->id); ?>">Mark as read</span>
          </div>
        </div>
      </a>
      <?php if(isset($notification->data['action'])): ?>
        <hr class="my-0">
        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mt-2', 'd-flex' => count($notification->data['action']) > 0, 'text-center' ]); ?>">
          <?php $__currentLoopData = $notification->data['action']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(Storage::disk('local_public')->exists($action['link'])): ?>
              <a href="<?php echo e(asset($action['link'])); ?>"><?php echo e($action['display']); ?></a>
            <?php else: ?>
              <p class="text-muted">The file is no longer available</p>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>
    </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="empty">
      <div class="empty-img">
        <img src="<?php echo e(asset('static/illustrations/undraw_quitting_time_dm8t.svg')); ?>" height="128"  alt="">
      </div>
      <p class="empty-title">No Notification.</p>
      <p class="empty-subtitle text-muted text-nowrap">
        We'll let you know when we get news for you.
      </p>
    </div>

    <?php endif; ?>
  </div>
  <div class="card-footer d-flex justify-content-center">
    <a href="<?php echo e(route('account.notifications')); ?>">View All Received Notification</a>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
  $('.span-mar').click(function(event) {
    event.stopPropagation();
    event.preventDefault();
    // Add any additional logic or actions you want to perform when the "Mark as read" span is clicked
  });
</script>
<?php $__env->stopPush(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/notif-recent-backup.blade.php ENDPATH**/ ?>