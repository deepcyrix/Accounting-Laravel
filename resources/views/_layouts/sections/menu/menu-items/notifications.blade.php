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
  @livewire('notification.notification-header',['unread_notifications' => $unread_notifications])
  <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
    <div class="tab-content">
      <div class="tab-pane fade show active" id="all-notif-avatar1" role="tabpanel" aria-labelledby="all-notif-tab">
        <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
          @livewire('notification.notification')
        </div>
      </div>
      <div class="tab-pane fade" id="unread-avatar1" role="tabpanel" aria-labelledby="unread-tab">
        <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable">
          {{-- @livewire('notification.notification') --}}
        </div>
      </div>
    </div>
  </div>
  <div class="card-footer d-flex justify-content-center">
    <a href="{{ route('account.notifications') }}">View All Received Notification</a>
  </div>
</div>


@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Redirects the notification to the url when clicked, except the '.download-link' and/or '.markAs' elements.
      document.querySelectorAll('.redirect-notif').forEach(function(notif) {
        notif.addEventListener('click', function(event) {
          if (!event.target.closest('.download-link, .markAs')) {
            var redirectLink = $(this).data('redirect_link');
            var envUrl = "{{ env('APP_URL') }}"; // Get the environment URL from Laravel env file
            var fullUrl = redirectLink; // Append the redirectLink to the environment URL
            window.location.href = fullUrl;
          }
        });
      });
    });
  </script>
@endpush
