{{-- <div id="ba-widgets" class="d-flex justify-content-center row px-5 mb-2">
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
  <div class="col-sm-6 col-lg-auto">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-teal-lt"><i class="ti ti-cash icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader pe-2">Primary Currency Balance</div>
            <div class="fw-bold fs-2">{{ auser()->organization->getPrimaryCurrency() }} {{ $primary ?? "999999" }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-auto">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col ps-2">
            <span class="avatar avatar-sm bg-lime-lt"><i class="ti ti-cash icon"></i></span>
          </div>
          <div class="col-auto">
            <div class="subheader pe-2">Secondary CurrencyBalance </div>
            <div class="fw-bold fs-2">{{ auser()->organization->getSecondaryCurrency() }} {{ $secondary ?? "999999" }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div> --}}
{{-- <div id="ba-widgets" class="d-flex justify-content-center row px-5 mb-3">
  <div class="col-sm-6 col-lg-2">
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
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-cyan-lt"><i class="ti ti-coins icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader pe-2">Petty Cash Fund</div>
            <div class="fw-bold fs-2">{{ auser()->organization->getPrimaryCurrency() }} {{ $primary ?? "999999" }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-2">
            <span class="avatar avatar-sm bg-azure-lt"><i class="ti ti-cash icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader pe-2">Revolving Fund</div>
            <div class="fw-bold fs-2">{{ auser()->organization->getSecondaryCurrency() }} {{ $secondary ?? "999999" }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div> --}}

<div class="row" id="ba-widgets">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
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
        setMargin('#ba-widgets', '0em');
      } else {
        setMargin('#ba-widgets', '15em');
      }
    })

    if($(window).width() <= 992) {
      setMargin('#ba-widgets', '0em');
    } else {
      setMargin('#ba-widgets', '15em');
    }
  })
</script>
@endpush

