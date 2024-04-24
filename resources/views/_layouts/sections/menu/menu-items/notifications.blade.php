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
  <div class="card-header">
    <h3 class="card-title">Notification</h3>
    <div class="ms-auto lh-1">
      <a href="#" class="fs-5 mark-all-read" id="mark-all-read">
        {{ $notifications->empty() ?  'Mark all as read' : ''}}
      </a>
    </div>
  </div>
  <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">

    @forelse($notifications as $notification)
    <div class="list-group-item unread redirect-notif cursor-pointer position-relative ps-3"  id="notification-tab{{ $notification->id }}">
      <div class="row align-items-center">
        <div class="col-auto status-dot-section">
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
          <span class="status-dot status-dot-animated {{ $bgColor }} d-block"></span>
        </div>
        <div class="col me-3">
          <div class="notif-heading text-primary fw-bold d-block text-decoration-none">{{ $notification->data['title'] }}</div>
          <div class="notif-body d-block text-truncate mt-n1">
            {{ $notification->data['message'] }}
          </div>
          {{-- NOTE: Kindly add this date format :))) --}}
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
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
            <a class="markAs-toggle dropdown-item">Mark as read</a>
          </div>
        </div>
      </div>
      @if (isset($notification->data['action']))
        <hr class="my-0">
        <div @class(['mt-2', 'd-flex' => count($notification->data['action']) > 0, 'text-center' ])>
          @foreach ($notification->data['action'] as $action)
            @if (Storage::disk('local_public')->exists($action['link']))
              <a href="{{ asset($action['link']) }}">{{ $action['display'] }}</a>
            @else
              <p class="text-muted">The file is no longer available</p>
            @endif
          @endforeach
        </div>
      @endif
    </div>

    {{-- NOTE: This is the read state of the notifications --}} 
    <div class="list-group-item read redirect-notif cursor-pointer position-relative ps-3">
      <div class="row align-items-center">
        <div class="col-auto status-dot-section pe-3"></div>
        <div class="col me-3">
          <div class="notif-heading text-muted fw-500 d-block text-decoration-none">Example 2</div>
          <div class="notif-body d-block text-muted text-truncate mt-n1">
            justify-content-tblr:between ⇒ justify-content-tblr:space-between (#29734)
          </div>
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
          </div>
        </div>
      </div>
      <div class="markAs d-flex align-items-center justify-content-end">
        <div class="dropdown">
          <a class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" tabindex="-1" aria-expanded="false">
            <i class="ti ti-dots-vertical notif-icon"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="markAs-toggle dropdown-item">Mark as unread</a>
          </div>
        </div>
      </div>
    </div>

    {{-- NOTE: This is for the import/export related notif with clickable download link --}}
    <div class="list-group-item read redirect-notif cursor-pointer position-relative ps-3">
      <div class="row align-items-center">
        <div class="col-auto status-dot-section pe-3"></div>
        <div class="col me-3">
          <div class="notif-heading text-muted fw-500 d-block text-decoration-none">Import Completed</div>
          <div class="notif-body d-block text-muted text-truncate mt-n1">
            Your Import Process has been completed and 1 row im hehe
          </div>
          <div class="mt-2">
            <a class="download-link">
              Download for more information about failed rows.
            </a>
          </div>
          <div class="text-muted-sub notif-date mt-2">
            Mar 19, 2024 at 03:03 PM
          </div>
        </div>
      </div>
      <div class="markAs d-flex align-items-center justify-content-end">
        <div class="dropdown">
          <a class="notif-dropdown text-decoration-none" data-bs-toggle="dropdown" tabindex="-1" aria-expanded="false">
            <i class="ti ti-dots-vertical notif-icon"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="markAs-toggle dropdown-item">Mark as unread</a>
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
  <div class="card-footer d-flex justify-content-center">
    <a href="{{ route('account.notifications') }}">View All Received Notification</a>
  </div>
</div>


@push('scripts')
  <script type="text/javascript">
    // To simulate the unread/read toggle of the notification (optional code block. This can depend on how you want to implement the notif states toggle :) ) 
    $('.markAs-toggle').on('click', function() {
      const notification = $(this).closest('.list-group-item');
      const statusDotSection = notification.find('.status-dot-section');
      const heading = notification.find('.notif-heading');
      const notifBody = notification.find('.notif-body');
      const markAsText = $(this);

      if (notification.hasClass('unread')) {
        statusDotSection.find('span.status-dot').remove();
        statusDotSection.addClass('pe-3');
        heading.removeClass('text-primary fw-bold').addClass('text-muted fw-500');
        notifBody.addClass('text-muted');
        markAsText.text('Mark as unread');
        notification.removeClass('unread').addClass('read');
      } else if  (notification.hasClass('read')) {
        statusDotSection.append('<span class="status-dot status-dot-animated ' + $bgColor + ' d-block"></span>');
        statusDotSection.removeClass('pe-3');
        heading.removeClass('text-muted fw-500').addClass('text-primary fw-bold');
        notifBody.removeClass('text-muted');
        markAsText.text('Mark as read');
        notification.removeClass('read').addClass('unread');
      }
    });
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Redirects the notification to the url when clicked, except the '.download-link' and/or '.markAs' elements.
      document.querySelectorAll('.redirect-notif').forEach(function(notif) {
        notif.addEventListener('click', function(event) {
          // console.log('Clicked');
          if (!event.target.closest('.download-link, .markAs')) {
            window.location.href = '{{ route('account.notifications') }}';
          }
        });
      });
      // sample download file creation to simulate the notification with import download link scenario (optional code block :) )
      document.querySelectorAll('.download-link').forEach(function(link) {
        link.addEventListener('click', function(e) {
          const link = document.createElement("a");
          const content = "Sample content";
          const file = new Blob([content], { type: 'text/plain' });
          link.href = URL.createObjectURL(file);
          link.download = "sample.txt";
          link.click();
          URL.revokeObjectURL(link.href);
        });
      });
    });
  </script>
@endpush