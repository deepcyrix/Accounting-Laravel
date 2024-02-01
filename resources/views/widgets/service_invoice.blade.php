{{-- <div id="si-widgets" class="d-flex justify-content-center row px-5 mb-3">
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
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-cyan-lt"><i class="ti ti-send icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Sent to Client</div>
            <div class="fw-bold fs-2">{{ $sentCount }}</div>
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
            <span class="avatar avatar-sm bg-yellow-lt"><i class="ti ti-progress-check icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Partially Collected</div>
            <div class="fw-bold fs-2">{{ $partiallyCollectedCount }}</div>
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
            <span class="avatar avatar-sm bg-green-lt"><i class="ti ti-circle-check icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Fully Collected</div>
            <div class="fw-bold fs-2">{{ $fullyCollectedCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  @if(auser()->type == 'deepend')
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-green-lt"><i class="ti ti-file-certificate icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Tax Cert On-hand</div>
            <div class="fw-bold fs-2">{{ $taxCertCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  @endif
</div> --}}

<div>
  <div id="si-widgets" class="row mb-0">
    @foreach ($layouts as $layout)
      @include('widgets.abstract_widget', ['item' => $layout])
    @endforeach
    @if(auser()->type == 'deepend')
      @include('widgets.abstract_widget', ['item' => $taxLayout])
    @endif
  </div>
</div>
