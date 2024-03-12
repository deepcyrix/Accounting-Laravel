{{-- <div id="si-widgets" class="d-flex justify-content-center row px-5 mb-2">
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-blue-lt"><i class="ti ti-file-text icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Total Entries</div>
            <div class="fw-bold fs-2">{{ $total }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-edit icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Draft</div>
            <div class="fw-bold fs-2">{{ $draftCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-auto mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-yellow-lt"><i class="ti ti-rotate-clockwise-2 icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Pending Supporting Doc</div>
            <div class="fw-bold fs-2">{{ $pendingCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-green-lt"><i class="ti ti-login icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Received</div>
            <div class="fw-bold fs-2">{{ $receivedCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-azure-lt"><i class="ti ti-files icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">With Uploaded files</div>
            <div class="fw-bold fs-2">{{ $withFileCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div> --}}

<div>
  <div id="si-widgets" class="row mb-0" style="margin-left: 15em; margin-right: 15em">
    @foreach ($layouts as $layout)
      @include('widgets.abstract_widget', ['item' => $layout])
    @endforeach
  </div>
</div>

@push('scripts')
<script>
  function setMargin(target, width) {
    $(target).css({
      "margin-right": width,
      "margin-left": width
    })
  }

  $(document).ready(function(){
    $(window).resize(function () {
      if($(window).width() <= 992) {
        setMargin('#si-widgets', '0em');
      } else {
        setMargin('#si-widgets', '15em');
      }
    })

    if($(window).width() <= 992) {
      setMargin('#si-widgets', '0em');
    } else {
      setMargin('#si-widgets', '15em');
    }
  })
</script>
@endpush
