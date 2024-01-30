@if (count($errors) > 0)
  @foreach ($errors->all() as $error)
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
  @endforeach
@endif
