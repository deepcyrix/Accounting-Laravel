{{-- <div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-3">
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">Total Entries</div>
            <div class="fw-bold fs-2"><i class="ti ti-files icon"></i>{{ $total }}</div>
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
            <div class="fw-bold fs-2"><i class="ti ti-vocabulary icon"></i>{{ $drafts }}</div>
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
            <div class="fw-bold fs-2"><i class="ti ti-printer icon"></i>{{ $submitted }}</div>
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
            <div class="fw-bold fs-2"><i class="ti ti-file-type-pdf icon"></i>{{ $uploaded }}</div>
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
            <div class="fw-bold fs-2"><i class="ti ti-file-like icon"></i>{{ $approved }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div> --}}
<div id="ca-widgets" class="row">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
</div>
