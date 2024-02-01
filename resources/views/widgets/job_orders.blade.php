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
            <span class="avatar avatar-sm bg-lime-lt"><i class="ti ti-user-check icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Approved By Client</div>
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
            <span class="avatar avatar-sm bg-azure-lt"><i class="ti ti-files icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">With Service Invoice</div>
            <div class="fw-bold fs-2">{{ $withInvoiceCount }}</div>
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
            <span class="avatar avatar-sm bg-teal-lt"><i class="ti ti-checkbox icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Served</div>
            <div class="fw-bold fs-2">{{ $fulfilledCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div> --}}
<div>
  <div id="sales-invoice-widgets" class="row mb-0">
    @foreach ($layouts as $layout)
      @include('widgets.abstract_widget', ['item' => $layout])
    @endforeach
  </div>
</div>

