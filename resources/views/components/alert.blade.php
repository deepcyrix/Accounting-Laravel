<div class="alert alert-important bg-{{$type}}-lt alert-dismissible" role="alert">
    {{--
    This is the method on how will the Front includes the icons
    @if($type == 'success')
		<i class="bx bx-check-shield"></i>
    @elseif($type == 'info')
      <i class="bx bx-bell"></i>
    @elseif($type == 'warning')
      <i class="bx bx-error-circle"></i>
    @elseif($type == 'danger')
      <i class="bx bx-error"></i>
    @endif
    --}}
  <div class="d-flex">
      @if($type == 'success')
      <div class="text-success me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M5 12l5 5l10 -10"></path>
        </svg>
      </div>
      @elseif($type == 'info')
      <div class="text-info me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-info-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <circle cx="12" cy="12" r="9"></circle>
          <line x1="12" y1="8" x2="12.01" y2="8"></line>
          <polyline points="11 12 12 12 12 16 13 16"></polyline>
        </svg>
      </div>
      @elseif($type == 'warning')
      <div class="text-warning me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M12 9v2m0 4v.01"></path>
          <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
        </svg>
      </div>
      @elseif($type == 'danger')
      <div class="text-danger me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <circle cx="12" cy="12" r="9"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
      </div>
      @endif
      
    <div class="div-alert">
      @if($type == 'success')
        <h4 class="alert-title">Successfull!</h4>
      @elseif($type == 'info')
        <h4 class="alert-title">Information:</h4>
      @elseif($type == 'warning')
        <h4 class="alert-title">Warning</h4>
      @elseif($type == 'danger')
       <h4 class="alert-title">Something Went Wrong</h4>
      @endif
      <div class="text-muted">{{$message}}</div>
      <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
  </div>
</div>

{{-- <div class="alert alert-important bg-{{$type}}-lt alert-dismissible" role="alert">
  
    This is the method on how will the Front includes the icons
    @if($type == 'success')
		<i class="bx bx-check-shield"></i>
    @elseif($type == 'info')
      <i class="bx bx-bell"></i>
    @elseif($type == 'warning')
      <i class="bx bx-error-circle"></i>
    @elseif($type == 'danger')
      <i class="bx bx-error"></i>
    @endif
   
  <div>
    @isset($message){{$message}}@endisset
  </div>
  <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>
</div> --}}