{{-- <div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-3">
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
            <span class="avatar avatar-sm fs-3"><i class="ti ti-edit icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Drafts</div>
            <div class="fw-bold fs-2">{{ $drafts }}</div>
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
            <span class="avatar avatar-sm bg-cyan-lt"><i class="ti ti-printer icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Ready For Printing</div>
            <div class="fw-bold fs-2">{{ $submitted }}</div>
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
            <span class="avatar avatar-sm bg-azure-lt">
              <i class="ti ti-file-type-pdf icon"></i>
            </span>
          </div>
          <div class="col">
            <div class="subheader">With Uploaded PDF</div>
            <div class="fw-bold fs-2">{{ $uploaded }}</div>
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
            <span class="avatar avatar-sm bg-lime-lt"><i class="ti ti-file-check icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">With Liquidations</div>
            <div class="fw-bold fs-2">{{ $liquidated }}</div>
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
            <span class="avatar avatar-sm bg-teal-lt"><i class="ti ti-file-like icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Approved/Closed</div>
            <div class="fw-bold fs-2">{{ $approved }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div> --}}
<div id="ca-widgets" class="row">
  {{-- <div class="col-sm-6 col-lg-2 mb-2">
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
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm fs-3"><i class="ti ti-edit icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Draft</div>
            <div class="fw-bold fs-2">{{ $drafts }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-yellow-lt"><i class="ti ti-file-alert icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">For Approval</div>
            <div class="fw-bold fs-2">{{ $submitted }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-orange-lt"><i class="ti ti-file-dots icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Pending Liquidation</div>
            <div class="fw-bold fs-2">{{ $liquidated }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-lime-lt"><i class="ti ti-file-like icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Liquidated</div>
            <div class="fw-bold fs-2">{{ $liquidated }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-teal-lt"><i class="ti ti-file-check icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Closed</div>
            <div class="fw-bold fs-2">{{ $approved }}</div>
          </div>
        </div>
      </div>
    </a>
  </div> --}}
  {{-- <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-blue-lt"><i class="ti ti-arrow-autofit-left icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Cash Return</div>
            <div class="fw-bold fs-2">{{ $liquidated }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-cyan-lt"><i class="ti ti-arrow-autofit-right icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Cash Reimbursement</div>
            <div class="fw-bold fs-2">{{ $liquidated }}</div>
          </div>
        </div>
      </div>
    </a>
  </div> --}}
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
</div>
