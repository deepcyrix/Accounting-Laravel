  
{{-- Jquery --}}
<script src="{{ asset('doi/js/core/jquery.min.js') }}"></script>
{{-- <script src="{{ asset('js/jquery.barrating.min.js') }}"></script> --}}

<!-- Tabler Core -->
<script src="{{ asset('js/tabler.min.js') }}"></script>
<script src="{{ asset('js/demo.min.js') }}"></script>

<!-- Doi templates core -->
<script src="{{ asset('doi/js/core/config.js') }}"></script>

{{-- Fullscreen --}}
<script src="{{ asset('doi/js/vendors/screenfull.min.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/screenfull.js') }}"></script>

{{-- Apex Charts --}}
<script src="{{ asset('libs/apexcharts/dist/apexcharts.min.js') }}"></script>

{{-- Nav Search  --}}
<script src="{{ asset('doi/js/scripts/functions/nav-search.js') }}"></script>

<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
{{-- <script src="//cdnjs.cloudflare.com/ajax/libs/knockout/3.5.0/knockout-min.js"></script> --}}
<script src="https://unpkg.com/tko@4.0.0-alpha3/dist/ko.js"
integrity="sha384-W6Un9ta1JSOmCbK7YkdGGfyu+fDGY5e0II5CCyMKKXaYrpiJAt2q5YQH2ICQi4QA"
crossorigin="anonymous"></script>
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>

@if (count($errors) > 0)
	@foreach($errors->all() as $error)
		<script type="text/javascript">
			toastr.error('{{ $error }}', 'Something\'s wrong!', { "progressBar": true });
		</script>
  @endforeach
@endif

@if($message = session('success'))
	<script type="text/javascript">
		toastr.success('{{ $message }}', 'Success!', { "progressBar": true });
	</script>
@endif

@if ($message = session('danger'))
	<script type="text/javascript">
		toastr.error('{{ $message }}', 'Error!', { "progressBar": true });
	</script>
@endif

@if ($message = session('info'))
	<script type="text/javascript">
		toastr.info('{{ $message }}', 'Notice!', { "progressBar": true });
	</script>
@endif

@if ($message = session('warning'))
	<script type="text/javascript">
		toastr.warning('{{ $message }}', 'Notice!', { "progressBar": true });
	</script>
@endif

{{-- <script type="text/javascript">
  let timeout;
  // Reset the idle timer on user activity
  function resetIdleTimer() {
    clearTimeout(timeout);
    timeout = setTimeout(function() {
      // User is idle
      alert('User is idle');
    }, 10000); //1min 300000 : 5 minutes
  }

  // Attach event listeners to reset the idle timer on user activity
  document.addEventListener('mousemove', resetIdleTimer);
  document.addEventListener('keydown', resetIdleTimer);
  document.addEventListener('click', resetIdleTimer);
</script> --}}

<script type="text/javascript">
  var lockScreenTimeout;
  function startLockScreenTimeout() {
    // Check if the current URL is not the lock screen page
    if (window.location.pathname !== '/lock-screen') {
      lockScreenTimeout = setTimeout(function() {
        var currentUrl = window.location.href;
        window.location.href = '/lock-screen?url=' + currentUrl;
      }, 300000); // 5 minutes in milliseconds
    }
  }
  $(document).ready(function() {
    startLockScreenTimeout();
    $(document).on('mousemove click keydown', function() {
      clearTimeout(lockScreenTimeout);
      startLockScreenTimeout();
    });
  });
</script>

<script>
  $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': '<?= csrf_token() ?>'
      }
    });
  function sendMarkRequest(id = null) {
      return $.ajax("{{ route('account.notifications.read') }}", {
          method: 'POST',
          data: {
              id
          }
      });
  }
  function markReadBtn() {
        let request = sendMarkRequest($(this).data('id'));
        var id = $(this).data('id');
        var notif_obj = $('#notification-tab'+id);
        var Obj = $(this);
        var count_badge = $('#notif-count').html();
        var empty_html = `<div class="empty">
                            <div class="empty-img">
                              <img src="{{ asset('static/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128"  alt="">
                            </div>
                            <p class="empty-title">No Notification.</p>
                            <p class="empty-subtitle text-muted text-nowrap">
                              We'll let you know when we get news for you.
                            </p>
                          </div>`;
        request.done(() => {
            $('#notif-count').html(parseInt(count_badge)-1);
            var count = $('#notif-count').text();
            Obj.closest('.notif-item').remove();
            notif_obj.hide();
            $('#unread-tab'+id).hide();
            if(count == 0){
              $('.unread-tabs').html(empty_html);
              $('#notif-list').html(empty_html);
              $('#notif-count').remove();
              $('#mark-all-read').remove();
              // Obj.closest('#mark-all-read').remove();
            }
            Obj.hide();
        });
  }
  $(function() {
      $('.mark-as-read').click(markReadBtn);
      $('.mark-all-read').click(function() {
        var itemObj = $('.list-group-item');
        var empty_html = `<div class="empty">
                            <div class="empty-img">
                              <img src="{{ asset('static/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128"  alt="">
                            </div>
                            <p class="empty-title">No Notification.</p>
                            <p class="empty-subtitle text-muted text-nowrap">
                              We'll let you know when we get news for you.
                            </p>
                          </div>`;
        let request = sendMarkRequest();
        var Obj = $(this);
        request.done(() => {
            $('#notif-count').remove();
            $('#mark-all-read').closest('.notif-content').remove();
            itemObj.closest('.notif-item').remove();
            $('.mark-as-read').hide();
            $('.unread-tabs').html(empty_html);
            $('#notif-list').html(empty_html);
            Obj.hide();
        })
      });
  });
</script>