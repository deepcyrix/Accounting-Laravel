{{-- <div> --}}
  <div id="notif-main-dropdown" class="card">
    <div class="card-header">
      <h3 class="card-title">Notification</h3>
      <div class="ms-auto lh-1">
        <a href="#" class="fs-5" id="mark-all-read" wire:click.prevent="markAllAsRead">
          {{ $notifications->empty() ?  'Mark all as read' : ''}}
        </a>
      </div>
    </div>
    <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
      @forelse($notifications as $notification)
        <div class="list-group-item unread redirect-notif cursor-pointer position-relative ps-3"  id="notification-tab{{ $notification->id }}"
          data-redirect_link={{ $notification->data['link'] }}>
          <div class="row align-items-center">
            <div class="col-auto status-dot-section {{ !$notification->read_at ? '' : 'pe-3' }}">
              @php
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
              @endphp
              @if (!$notification->read_at)
                <span class="status-dot status-dot-animated {{ $bgColor }} d-block"></span>
              @endif
            </div>
            <div class="col me-3">
              <div class="notif-heading {{ !$notification->read_at ? 'text-primary fw-bold' : 'text-muted fw-500' }} d-block text-decoration-none">{{ $notification->data['title'] }}</div>
              <div class="notif-body d-block text-truncate mt-n1 {{ !$notification->read_at ? '' : 'text-muted' }}">
                {{ $notification->data['message'] }}
              </div>
              {{-- Downloadable Actions --}}
              @if (isset($notification->data['action']))
                @foreach ($notification->data['action'] as $action)
                  @if (Storage::disk('local_public')->exists($action['link']))
                  <div class="mt-2">
                    <a href="{{ asset($action['link']) }}" class="download-link">
                      {{ $action['display'] }}
                    </a>
                  </div>
                  @else
                    <p class="text-muted">The file is no longer available</p>
                  @endif
                @endforeach
              @endif
              {{-- NOTE: Kindly add this date format :))) --}}
              <div class="text-muted-sub notif-date mt-2">
                {{-- Mar 19, 2024 at 03:03 PM --}}
                {{ date('M j, Y h:i A', strtotime($notification->created_at?->diffForHumans())) }}
              </div>
            </div>
          </div>
          {{-- NOTE: Dropdown for the 'Mark as read/unread' toggle functionality --}}
          <div class="markAs d-flex align-items-center justify-content-end">
            <div class="dropdown">
              <a class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" tabindex="-1" aria-expanded="false">
                <i class="ti ti-dots-vertical notif-icon"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end">
                @if (!$notification->read_at)
                  <a class="markAs-toggle dropdown-item" 
                  wire:click.prevent="markAsRead('{{ $notification->id }}')"
                  >
                    Mark as read
                  </a>
                @else
                  <a class="markAs-toggle dropdown-item" 
                  wire:click.prevent="markAsUnread('{{ $notification->id }}')"
                  >
                    Mark as unread
                  </a>
                @endif
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="empty">
          <div class="empty-img">
            <img src="{{ asset('static/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128"  alt="">
          </div>
          <p class="empty-title">No Notification.</p>
          <p class="empty-subtitle text-muted text-nowrap">
            We'll let you know when we get news for you.
          </p>
        </div>
      @endforelse
    </div>
  </div>
  
{{-- </div> --}}


@push('scripts')
<script>
  document.addEventListener('livewire:load', function () {
    if (!window.livewireCounterMinusListener) {
      window.livewireCounterMinusListener = true;

      Livewire.on('counterMinus', function() {
        var count_badge = $('#notif-count').html();
        $('#notif-count').html(parseInt(count_badge) - 1);
        var count = $('#notif-count').text();
        if (count == 0) {
          $('#notif-count').hide();
          $('#mark-all-read').hide();
        }
      });
    }
    if (!window.livewireCounterPlusListener) {
      window.livewireCounterPlusListener = true;
      Livewire.on('counterPlus', function() {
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
@endpush
