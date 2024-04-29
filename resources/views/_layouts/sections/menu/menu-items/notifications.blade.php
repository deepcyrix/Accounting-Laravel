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
{{-- <div id="notif-main-dropdown" class="card">
  <div class="card-header">
    <h3 class="card-title">Notification</h3>
    <div class="ms-auto lh-1">
      <a href="#" class="fs-5 mark-all-read" id="mark-all-read">
        {{ $notifications->empty() ?  'Mark all as read' : ''}}
      </a>
    </div>
  </div>
  <div id="notif-list" class="list-group list-group-flush list-group-hoverable card-body-scrollable"> --}}
    @livewire('notification',['notifications' => $notifications])
    <div class="card-footer d-flex justify-content-center">
      <a href="{{ route('account.notifications') }}">View All Received Notification</a>
    </div>
{{-- </div> --}}


@push('scripts')
  <script type="text/javascript">
    // To simulate the unread/read toggle of the notification (optional code block. This can depend on how you want to implement the notif states toggle :) ) 
    // $('.markAs-toggle').on('click', function() {
    //   const notification = $(this).closest('.list-group-item');
    //   const statusDotSection = notification.find('.status-dot-section');
    //   const heading = notification.find('.notif-heading');
    //   const notifBody = notification.find('.notif-body');
    //   const markAsText = $(this);

    //   if (notification.hasClass('unread')) {
    //     statusDotSection.find('span.status-dot').remove();
    //     statusDotSection.addClass('pe-3');
    //     heading.removeClass('text-primary fw-bold').addClass('text-muted fw-500');
    //     notifBody.addClass('text-muted');
    //     markAsText.text('Mark as unread');
    //     notification.removeClass('unread').addClass('read');
    //   } else if  (notification.hasClass('read')) {
    //     statusDotSection.append('<span class="status-dot status-dot-animated ' + $bgColor + ' d-block"></span>');
    //     statusDotSection.removeClass('pe-3');
    //     heading.removeClass('text-muted fw-500').addClass('text-primary fw-bold');
    //     notifBody.removeClass('text-muted');
    //     markAsText.text('Mark as read');
    //     notification.removeClass('read').addClass('unread');
    //   }
    // });
  </script>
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