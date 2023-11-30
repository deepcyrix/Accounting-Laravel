<div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-2">
<div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm fs-3"><i class="ti ti-files me-1"></i></span>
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
            <span class="avatar avatar-sm fs-3"><i class="ti ti-vocabulary me-1"></i></span>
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
            <span class="avatar avatar-sm fs-3"><i class="ti ti-printer me-1"></i></span>
          </div>
          <div class="col">
            <div class="subheader">For Printing</div>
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
            <span class="avatar avatar-sm fs-3"><i class="ti ti-file-check me-1"></i></span>
          </div>
          <div class="col-auto">
            <div class="subheader">Approved/Uploaded PDF</div>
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
            <span class="avatar avatar-sm fs-3"><i class="ti ti-file-like me-1"></i></span>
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
            <div class="fw-bold fs-2"><i class="ti ti-file-check me-1"></i>{{ $reviewedCount }}</div>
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
            <div class="fw-bold fs-2"><i class="ti ti-file-check me-1"></i>{{ $withEwtCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  @endif
</div>
