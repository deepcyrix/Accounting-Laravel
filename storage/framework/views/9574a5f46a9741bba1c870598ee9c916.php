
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
      statusDotSection.append('<span class="status-dot status-dot-animated bg-red d-block"></span>');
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
          window.location.href = '<?php echo e(route('account.notifications')); ?>';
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
</script><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_layouts/sections/menu/menu-items/notif-script.blade.php ENDPATH**/ ?>