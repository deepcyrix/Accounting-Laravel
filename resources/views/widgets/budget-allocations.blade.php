<div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-2">
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">Total Entries</div>
            <div class="fw-bold fs-2"><i class="ti ti-files me-1"></i>{{ $total }}</div>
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
            <div class="subheader">Active</div>
            <div class="fw-bold fs-2"><i class="ti ti-activity me-1"></i>{{ $activeCount }}</div>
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
            <div class="subheader">Processed</div>
            <div class="fw-bold fs-2"><i class="ti ti-device-imac-cog me-1"></i>{{ $processedCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>
