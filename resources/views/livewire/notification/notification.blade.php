    <div>
      <div class="text-center">
        <div wire:loading wire:target="tabAll, tabUnread">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
      <div wire:loading.remove wire:target="tabAll, tabUnread">
      @forelse($notifications as $notification)
        @php
          $data = $notification->data;
          $side = $data['side'] ?? '';
          $module = Str::plural(Str::kebab($data['module'] ?? ''));
          $method = $data['method'] ?? '';
          $parameters = $data['parameters'] ?? null;

          $link = $side && $module && $method ? (
            $parameters ? route("{$side}.{$module}.{$method}", $parameters) : route("{$side}.{$module}.{$method}")
          ) : "#";
        @endphp
        <div class="list-group-item unread redirect-notif cursor-pointer position-relative ps-3"  id="notification-tab{{ $notification->id }}"
          {{-- data-redirect_link="{{ route('account.notifications.show', ['code' => $code, 'namespace' => $namespace]) }}" --}}
          data-redirect_link="{{ isset($notification->data['link']) ? $notification->data['link'] : $link }}"
          >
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
                  case 'assignment':
                  case 'primary':
                    $bgColor ="bg-purple";
                    break;
                  case 'review':
                  case 'info':
                    $bgColor = 'bg-cyan';
                    break;
                  case 'approval':
                  case 'info':
                    $bgColor = 'bg-orange';
                    break;
                  default:
                    $bgColor = 'bg-teal';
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
                    <a href="{{ Storage::disk('local_public')->url($action['link']) }}" target="_blank" class="download-link">
                      {{ $action['display'] }}
                    </a>
                  </div>
                  @else
                    <p class="text-muted mt-2">
                      The file is no longer available
                    </p>
                  @endif
                @endforeach
              @endif
              <div class="text-muted-sub notif-date mt-2">
                {{-- Mar 19, 2024 at 03:03 PM --}}
                {{ date('M j, Y h:i A', strtotime($notification->created_at?->diffForHumans())) }}
              </div>
            </div>
          </div>
          {{-- NOTE: Dropdown for the 'Mark as read/unread' toggle functionality --}}
          {{-- <div class="markAs d-flex align-items-center justify-content-end">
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
          </div> --}}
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
      @if ($hasMore)
        {{-- <div class="mt-2">
          <a class="text-center cursor-pointer" wire:click="reload()">
            <p>See More</p>
          </a>
        </div> --}}
        @livewire('notification.load-button', ['page' => $page, 'perPage' => $perPage, 'type' => $type])
      @endif
    </div>


@push('page-scripts')
<script>
  Livewire.on("tab-all", () => {
    @this.tabAll();
  });

  Livewire.on("tab-unread", (item) => {
      @this.tabUnread();
  });

  Livewire.on('reload', () => {
    @this.loadNotifications(); // dynamically reload the notifications list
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
@endpush
