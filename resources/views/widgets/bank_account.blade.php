<div id="ba-widgets" class="d-flex justify-content-center row px-5 mb-2">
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
            <div class="subheader">Total Active</div>
            <div class="fw-bold fs-2"><i class="ti ti-activity me-1"></i>{{ $active }}</div>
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
            <div class="subheader">Balance Primary Currency</div>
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
          <div class="col text-center">
            <div class="subheader">Balance Secondary Currency</div>
            <div class="fw-bold fs-2">{{ auser()->organization->getSecondaryCurrency() }} {{ $secondary ?? "999999" }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>
