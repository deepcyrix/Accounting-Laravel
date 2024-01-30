@if ($message = session('info'))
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
@endif
