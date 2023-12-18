<div id="si-widgets" class="d-flex justify-content-center row px-5 mb-3">
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-blue-lt fs-3"><i class="ti ti-file-text icon"></i></span>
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
            <div class="subheader">Pending</div>
            <div class="fw-bold fs-2">{{ $pendingCount }}</div>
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
            <span class="avatar avatar-sm bg-cyan-lt"><i class="ti ti-transfer-in icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Recieved</div>
            <div class="fw-bold fs-2">{{ $recievedCount }}</div>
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
            <span class="avatar avatar-sm bg-green-lt"><i class="ti ti-file-check icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">With Uploaded files</div>
            <div class="fw-bold fs-2">{{ $withFileCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>
