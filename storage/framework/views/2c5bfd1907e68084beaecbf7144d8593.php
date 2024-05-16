    <div>
      <div class="text-center">
        <div wire:loading wire:target="tabAll, tabUnread">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
      <div wire:loading.remove wire:target="tabAll, tabUnread">
      <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="list-group-item unread redirect-notif cursor-pointer position-relative ps-3"  id="notification-tab<?php echo e($notification->id); ?>"
          data-redirect_link=<?php echo e($notification->data['link']); ?>>
          <div class="row align-items-center">
            <div class="col-auto status-dot-section <?php echo e(!$notification->read_at ? '' : 'pe-3'); ?>">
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
              <?php if(!$notification->read_at): ?>
                <span class="status-dot status-dot-animated <?php echo e($bgColor); ?> d-block"></span>
              <?php endif; ?>
            </div>
            <div class="col me-3">
              <div class="notif-heading <?php echo e(!$notification->read_at ? 'text-primary fw-bold' : 'text-muted fw-500'); ?> d-block text-decoration-none"><?php echo e($notification->data['title']); ?></div>
              <div class="notif-body d-block text-truncate mt-n1 <?php echo e(!$notification->read_at ? '' : 'text-muted'); ?>">
                <?php echo e($notification->data['message']); ?>

              </div>
              
              <?php if(isset($notification->data['action'])): ?>
                <?php $__currentLoopData = $notification->data['action']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php if(Storage::disk('local_public')->exists($action['link'])): ?>
                  <div class="mt-2">
                    <a href="<?php echo e(Storage::disk('local_public')->url($action['link'])); ?>" target="_blank" class="download-link">
                      <?php echo e($action['display']); ?>

                    </a>
                  </div>
                  <?php else: ?>
                    <p class="text-muted mt-2">
                      The file is no longer available
                    </p>
                  <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <?php endif; ?>
              <div class="text-muted-sub notif-date mt-2">
                
                <?php echo e(date('M j, Y h:i A', strtotime($notification->created_at?->diffForHumans()))); ?>

              </div>
            </div>
          </div>
          
          <div class="markAs d-flex align-items-center justify-content-end">
            <div class="dropdown">
              <a class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" tabindex="-1" aria-expanded="false">
                <i class="ti ti-dots-vertical notif-icon"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end">
                <?php if(!$notification->read_at): ?>
                  <a class="markAs-toggle dropdown-item"
                  wire:click.prevent="markAsRead('<?php echo e($notification->id); ?>')"
                  >
                    Mark as read
                  </a>
                <?php else: ?>
                  <a class="markAs-toggle dropdown-item"
                  wire:click.prevent="markAsUnread('<?php echo e($notification->id); ?>')"
                  >
                    Mark as unread
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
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

    </div>


<?php $__env->startPush('scripts'); ?>
<script>
  Livewire.on("tab-all", () => {
    window.Livewire.find('<?php echo e($_instance->getId()); ?>').tabAll();
  });

  Livewire.on("tab-unread", (item) => {
      window.Livewire.find('<?php echo e($_instance->getId()); ?>').tabUnread();
  });

  document.addEventListener('livewire:init', function () {
    if (!window.livewireCounterMinusListener) {
      window.livewireCounterMinusListener = true;

      Livewire.on('counter-minus', function() {
        var count_badge = $('#notif-count').html();
        var count = parseInt($('#notif-count').text());
        if (count != 0) {
          $('#notif-count').html(parseInt(count_badge) - 1);
          count -= 1;
        }
        if (count == 0) {
          $('#notif-count').hide();
          $('#mark-all-read').hide();
        }
      });
    }
    if (!window.livewireCounterPlusListener) {
      window.livewireCounterPlusListener = true;
      Livewire.on('counter-plus', function() {
        var count_badge = $('#notif-count').html();
        var count = $('#notif-count').text();
        if (count <= 0 || count == null) {
          $('#notif-count').show();
          $('#mark-all-read').show();
        }
        $('#notif-count').html(parseInt(count_badge) + 1);
      });
    }

  });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/livewire/notification.blade.php ENDPATH**/ ?>