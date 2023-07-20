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
            <div class="subheader">Drafts</div>
            <div class="fw-bold fs-2"><i class="ti ti-vocabulary me-1"></i>{{ $draftCount }}</div>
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
            <div class="subheader">Sent to Client</div>
            <div class="fw-bold fs-2"><i class="ti ti-printer me-1"></i>{{ $sentCount }}</div>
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
            <div class="subheader">Approved by Client</div>
            <div class="fw-bold fs-2"><i class="ti ti-file-check me-1"></i>{{ $approveCount }}</div>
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
            <div class="subheader">With Sales Invoice</div>
            <div class="fw-bold fs-2"><i class="ti ti-file-check me-1"></i>{{ $withInvoiceCount }}</div>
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
            <div class="subheader">Fulfilled</div>
            <div class="fw-bold fs-2"><i class="ti ti-file-like me-1"></i>{{ $fulfilledCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>
