<div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-3">
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm fs-3"><i class="ti ti-files me-1 icon"></i></span>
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
            <span class="avatar avatar-sm fs-3"><i class="ti ti-activity me-1 icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Active</div>
            <div class="fw-bold fs-2">{{ $activeCount }}</div>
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
            <span class="avatar avatar-sm fs-3"><i class="ti ti-device-imac-cog me-1 icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Processed</div>
            <div class="fw-bold fs-2">{{ $processedCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>
