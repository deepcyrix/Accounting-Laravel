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
            <div class="fw-bold fs-2"><i class="ti ti-vocabulary me-1"></i>{{ $drafts }}</div>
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
            <div class="subheader">Ready For Printing</div>
            <div class="fw-bold fs-2"><i class="ti ti-printer me-1"></i>{{ $submitted }}</div>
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
            <div class="subheader">With Uploaded PDF</div>
            <div class="fw-bold fs-2"><i class="ti ti-file-check me-1"></i>{{ $uploaded }}</div>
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
            <div class="subheader">With Liquidations</div>
            <div class="fw-bold fs-2"><i class="ti ti-file-check me-1"></i>{{ $liquidated }}</div>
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
            <div class="subheader">Approved/Closed</div>
            <div class="fw-bold fs-2"><i class="ti ti-file-like me-1"></i>{{ $approved }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>