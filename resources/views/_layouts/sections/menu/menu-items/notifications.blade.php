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
    <h3 class="card-title">Notifications</h3>
    <div class="ms-auto lh-1">
      <a href="#" class="fs-5 mark-all-read" id="mark-all-read">
        {{ $notifications->empty() ?  'Mark all as read' : ''}}
      </a>
    </div>
  </div>
  <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
    @forelse($notifications as $notification)
      <div class="list-group-item unread redirect-notif cursor-pointer position-relative ps-3" data-id="{{ $notification->id }}" id="notification-tab{{ $notification->id }}" {{--  !! note: !! this option can also be used for redirecting the notif to its applicable link (just need to remove the redirect-notif class) onclick="window.location.href = '{{ route('notification') }}';" --}}>
        <div class="row align-items-center">
          <div class="col-auto status-dot-section">
            @php
            $bgColor = 'bg-primary';
            if(isset($notification->data['type'])){
              switch ($notification->data['type']) {
              case 'due':
                $bgColor = 'bg-pink';
                break;
              case 'announcement':
                $bgColor = 'bg-blue';
                break;
              case 'success':
                $bgColor = 'bg-green';
                break;
              case 'reminder':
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
            <a class="notif-heading text-body text-primary fw-bold d-block text-decoration-none">{{ $notification->data['title'] }}</a>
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
      </div>
      {{-- NOTE: This is the read state of the notifications --}}      
      <div class="list-group-item read redirect-notif cursor-pointer position-relative ps-3">
        <div class="row align-items-center">
          <div class="col-auto status-dot-section pe-3"></div>
          <div class="col me-3">
            <a class="notif-heading text-muted fw-500 d-block text-decoration-none">Example 2</a>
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
            <a class="notif-heading text-muted fw-500 d-block text-decoration-none">Import Completed</a>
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