<div class="card-header">
  <h3 class="card-title">Notification</h3>
  <div class="ms-auto lh-1">
    <a href="#" class="fs-5"
    wire:click.prevent="markAllAsRead">
      {{ $notifications->empty() ?  'Mark all as read' : ''}}
    </a>
  </div>
</div>

@push('scripts')
<script>
  document.addEventListener('livewire:load', function () {
    Livewire.on('allRead', function() {
      $('#notif-count').html(0);
      $('#notif-count').hide();
      $('#mark-all-read').closest('.notif-content').hide();
    });
  });
</script>
@endpush