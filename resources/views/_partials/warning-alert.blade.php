@if ($message = session('warning'))
<div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
  <div class="d-flex">
    <div class="me-1">
      <i class="ti ti-alert-triangle icon"></i>
    </div>
    <div>
      {{ $message }}, 'Notice!'
    </div>
  </div>
  <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
</div>
@endif
