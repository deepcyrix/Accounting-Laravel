{{-- <div id="ca-widgets" class="d-flex justify-content-center row mb-3">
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
            <span class="avatar avatar-sm"><i class="ti ti-edit icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Drafts</div>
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
            <span class="avatar avatar-sm bg-yellow-lt"><i class="ti ti-file-alert icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">For Approval</div>
            <div class="fw-bold fs-2">{{ $printingCount }}</div>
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
            <span class="avatar avatar-sm bg-lime-lt"><i class="ti ti-file-like icon"></i></span>
          </div>
          <div class="col-auto">
            <div class="subheader">Approved</div>
            <div class="fw-bold fs-2">{{ $approveCount }}</div>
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
            <span class="avatar avatar-sm bg-teal-lt"><i class="ti ti-file-check icon"></i></span>
          </div>
          <div class="col-auto">
            <div class="subheader">Closed</div>
            <div class="fw-bold fs-2">{{ $closedCount }}</div>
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
          <div class="col text-center">
            <div class="subheader">Doc Reviewed</div>
            <div class="fw-bold fs-2"><i class="ti ti-file-check icon"></i>{{ $reviewedCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">With EWT File</div>
            <div class="fw-bold fs-2"><i class="ti ti-file-check icon"></i>{{ $withEwtCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  @endif
</div> --}}

<div id="ca-widgets" class="d-flex justify-content-center row mb-3">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
  @if(auser()->type == 'deepend')
  @foreach ($deepLayouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
  @endif
</div>
