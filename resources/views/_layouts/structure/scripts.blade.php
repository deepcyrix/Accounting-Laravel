
{{-- Jquery --}}
<script src="{{ asset('doi/js/core/jquery.min.js') }}"></script>
{{-- <script src="{{ asset('js/jquery.barrating.min.js') }}"></script> --}}

<!-- Tabler Core -->
<script src="{{ asset('js/tabler.min.js') }}"></script>
<script src="{{ asset('js/demo.min.js') }}"></script>

<!-- Doi templates core -->
<script src="{{ asset('doi/js/core/config.js') }}"></script>

<!-- AJAX CSRF Token -->
<script>
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
</script>

{{-- Fullscreen --}}
<script src="{{ asset('doi/js/vendors/screenfull.min.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/screenfull.js') }}"></script>

{{-- Apex Charts --}}
<script src="{{ asset('libs/apexcharts/dist/apexcharts.min.js') }}"></script>

{{-- Nav Search  --}}
<script src="{{ asset('doi/js/scripts/functions/nav-search.js') }}"></script>

<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="{{asset('libs/nouislider/dist/nouislider.min.js')}}"></script>
{{-- <script src="//cdnjs.cloudflare.com/ajax/libs/knockout/3.5.0/knockout-min.js"></script> --}}
<script src="https://unpkg.com/tko@4.0.0-alpha3/dist/ko.js"
integrity="sha384-W6Un9ta1JSOmCbK7YkdGGfyu+fDGY5e0II5CCyMKKXaYrpiJAt2q5YQH2ICQi4QA"
crossorigin="anonymous"></script>
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>

<script src="{{ asset('doi/js/custom/helpers.js') }}"></script>

<script type="text/javascript">
  toastr.options = {
    positionClass: 'toast-top-center',
};
</script>


@if($message = session('success'))
	<script type="text/javascript">
    let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = '{{ $message }}'
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
	</script>
@endif


<!--
============================================================================
Spinner Button
============================================================================
-->
{{-- <script>
// General function to handle the spinner
function handleButtonSpinner(button) {
    const buttonText = button.querySelector('span');
    const spinner = button.querySelector('.spinner-border');
    
    // Show the spinner and hide the text
    buttonText.style.display = 'none';
    spinner.style.display = 'inline-block';
    
    // If it's a link, prevent the default action and redirect after a delay
    if (button.tagName === 'A') {
        event.preventDefault();
        const href = button.getAttribute('href');
        setTimeout(() => {
            window.location.href = href;
        }, 300);
    }
}

// Add event listeners to buttons with the class 'btn-with-spinner'
document.querySelectorAll('.btn-spinner').forEach(button => {
    button.addEventListener('click', function (event) {
        handleButtonSpinner(button);
    });
});
</script> --}}

{{-- <script>
  document.getElementById('download-button').addEventListener('click', function (e) {
      const spinner = document.getElementById('spinner');
      const buttonText = document.getElementById('button-text');

      // Show spinner and hide button text
      spinner.style.display = 'inline-block';
      buttonText.style.display = 'none';

      // Delay to ensure spinner is shown before download starts
      setTimeout(() => {
          // Hide spinner (download will handle completion after this)
          spinner.style.display = 'none';
          buttonText.style.display = 'inline-block';
      }, 8000); // Adjust delay if necessary based on typical generation time
  });
</script> --}}


 {{-- @if (count($errors) > 0)
	@foreach($errors->all() as $error)
		<script type="text/javascript">
			toastr.error('{{ $error }}', 'Something\'s wrong!', { "progressBar": true });

      let alerts = document.querySelectorAll(".alert");
      alerts.forEach(function(alert) {
        alert.classList.remove("d-none");
        alert.querySelector(".error-msg").innerHTML = '{{ $error }}';
      });
		</script>
  @endforeach
@endif --}}
{{-- <script>
@if (count($errors) > 0)
    @foreach($errors->all() as $error)
      var errorToast = `
           <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  {{ $error }}
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
        $('#alert-con').append(errorToast);
    @endforeach
@endif
</script> --}}


{{--
@if ($message = session('danger'))

  <script type="text/javascript">
     let alert = document.getElementById("alert")
      alert.classList.remove("d-none");
      document.getElementById("error-msg").innerHTML = '{{ $message }}'
  </script>

@endif --}}

{{-- <script>
@if ($message = session('danger'))
    var errorToast = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
            <div class="d-flex">
            <div class="me-1">
                <i class="ti ti-alert-circle icon"></i>
            </div>
            <div id="error-msg" class="error-msg">
              {{ $message }}
            </div>
            </div>
            <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      `;
      var autherrorToast = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert">
            <div class="d-flex">
            <div class="me-1">
                <i class="ti ti-alert-circle icon"></i>
            </div>
            <div id="error-msg" class="error-msg">
              {{ $message }}
            </div>
            </div>
            <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      `;
    $('#alert-con').append(errorToast);
    $('#auth-alert-con').append(autherrorToast);
@endif
</script> --}}


{{-- @if ($message = session('info'))
	<script type="text/javascript">
    var infoAlert = `
      <div class="alert alert-important bg-blue-lt alert-dismissible" role="alert">
        <div class="d-flex">
          <div class="me-1">
            <i class="ti ti-info-circle"></i>
          </div>
          <div>
            {{ $message }}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>
      `;
    $('#alert-con').append(infoAlert);
	</script>
@endif --}}

{{-- @if ($message = session('warning'))
	<script type="text/javascript">
    var warningAlert = `
    <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
      <div class="d-flex">
        <div class="me-1">
          <i class="ti ti-alert-triangle icon"></i>
        </div>
        <div>
          {{ $message }}
        </div>
      </div>
      <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
    </div>`;
    $('#alert-con').append(warningAlert);
	</script>
@endif --}}

@auth
<!--
============================================================================
Lock Screen Feature Backlog June 08, 2023
============================================================================
-->
{{-- <script type="text/javascript">
  var lockScreenTimeout;
  var timelock = 600000;
  var idleDuration = 300000; // 5 minutes

  function startLockScreenTimeout() {
    if (window.location.pathname !== '/lock-screen' && window.location.pathname !== '/login') {
      lockScreenTimeout = setTimeout(function() {
        window.location.href = '/lock-screen?url=' + window.location.href;
      }, timelock);
    }
  }

  var activityTimer; // Timer to track user activity
  function resetActivityTimer() {
    clearTimeout(activityTimer);
    activityTimer = setTimeout(function() {
      clearTimeout(lockScreenTimeout);
      startLockScreenTimeout();
    }, idleDuration);
  }

  $(document).ready(function() {
    startLockScreenTimeout();

    $(document).on('mousemove click keydown', function() {
      resetActivityTimer();
    });
  });
</script> --}}
@endauth

<!--
============================================================================
Mark As Read Feature for Notifications April 29, 2024
============================================================================
-->
{{-- <script>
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

</script> --}}

<script>
  function checkZero(input) {
    if (input.value == 0) {
      input.setCustomValidity('The number must not be zero.');
    } else {
      // input is fine -- reset the error message
      input.setCustomValidity('');
    }
  }

  function flashAlert(msg, type = 'error') {
    if(! ['success', 'warning', 'info', 'danger', 'error'].includes(type)) {
      throw new Error(`Type ${type} does not include on approved toast. WARNING, INFO, DANGER, ERROR, SUCCESS`);
    }

    if(type == 'success') {
      let alert = document.getElementById("alert-success")
        alert.classList.remove("d-none", "fade-out"); // Remove both classes
        document.getElementById("success-msg").innerHTML = msg;
        setTimeout(function() {
          alert.classList.add('fade-out');
        }, 1100);

      return;
    }

    if(type == 'error') {
      var error = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert">
        <div class="d-flex">
          <div class="me-1">
            <i class="ti ti-alert-circle icon"></i>
          </div>
          <div id="error-msg" class="error-msg">
            ${msg}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>`;
      $('#alert-con').append(error);
      return
    }

    if(type == 'danger') {
      var danger = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert">
        <div class="d-flex">
          <div class="me-1">
              <i class="ti ti-alert-circle icon"></i>
          </div>
          <div id="error-msg" class="error-msg">
            ${msg}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>
      `
      $('#alert-con').append(danger);

      return
    }

    if(type == 'warning') {
      var warning = `
      <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
        <div class="d-flex">
          <div class="me-1">
            <i class="ti ti-alert-triangle"></i>
          </div>
          <div>
            ${msg}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>
      `
      $('#alert-con').append(warning);
      return
    }

    if(type == 'info') {
      var info = `
      <div class="alert alert-important bg-blue-lt alert-dismissible" role="alert">
        <div class="d-flex">
          <div class="me-1">
            <i class="ti ti-info-circle"></i>
          </div>
          <div>
            ${msg}
          </div>
        </div>
        <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
      </div>`
      $('#alert-con').append(info)
      return;
    }
  }
</script>
