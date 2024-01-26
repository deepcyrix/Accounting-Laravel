@if (count($errors) > 0)
<div class="alert alert-important bg-danger-lt alert-dismissible" role="alert">
  <div class="d-flex">
    <div class="text-danger me-2">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
        <circle cx="12" cy="12" r="9"></circle>
        <line x1="12" y1="8" x2="12" y2="12"></line>
        <line x1="12" y1="16" x2="12.01" y2="16"></line>
      </svg>
    </div>
    <div>
      <h4 class="alert-title">Whoops! Something went wrong!</h4>
      <div class="text-muted">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{$error}}</li>
          @endforeach
        </ul>
      </div>
      <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
  </div>
</div>

@endif

@if (count($errors) > 0)
  <script type="text/javascript">
      var errorToast = `
           <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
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
  </script>
@endif

@if (session()->has('info'))
  <x-alert type="info" message="{{ session('info') }}" />
@endif
@if (session()->has('warning'))
  <x-alert type="warning" message="{{ session('warning') }}" />
@endif
@if (session()->has('danger'))
  <x-alert type="danger" message="{{ session('danger') }}" />
@endif
@if (session()->has('success'))
  <x-alert type="success" message="{{ session('success') }}" />
@endif