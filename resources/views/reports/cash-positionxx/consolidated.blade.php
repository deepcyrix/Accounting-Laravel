<div class="col-sm-12 mb-3">
  <div class="my-3">
    <h3>Cash Position (Consolidated)</h3>
  </div>

  {{-- @include('_partials.cashpo-filter') --}}

  <div class="d-flex d-inline">
    <div class="mb-3">
      {{-- <button type="button" class="btn btn-outline-primary" id="filter-btn">
        <i class="ti ti-filter icon me-0"></i>
      </button> --}}
      @can('export cashpositions')
      <a class="btn btn-outline-primary" href="{{-- route('portal.reports.calf-xlsx') --}}">
        <i class="ti ti-database-export me-1"></i> Export
      </a>
      @endcan
    </div>
    <div class="ms-auto">
      <span class="h3 badge badge-btn bg-blue" id="consolidated-daily-btn"><a href="javascript:void(0);" onclick="tablerswitch('daily', 'consolidated')">Day</a></span>
      <span class="h3 badge badge-btn bg-blue-lt" id="consolidated-weekly-btn"><a href="javascript:void(0);" onclick="tablerswitch('weekly', 'consolidated')">Week</a></span>
      <span class="h3 badge badge-btn bg-blue-lt" id="consolidated-monthly-btn"><a href="javascript:void(0);" onclick="tablerswitch('monthly', 'consolidated')">Month</a></span>
      <span class="h3 badge badge-btn bg-blue-lt" id="consolidated-quarterly-btn"><a href="javascript:void(0);" onclick="tablerswitch('quarterly', 'consolidated')">Quarter</a></span>
      <span class="h3 badge badge-btn bg-blue-lt" id="consolidated-yearly-btn"><a href="javascript:void(0);" onclick="tablerswitch('yearly', 'consolidated')">Annual</a></span>
    </div>
  </div>

  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">All Bank Accounts</div>
    <div class="card-body m-0">
      <div id="main-table-allbank-report" class="table-scroll">
        <div class="text-center none" id="loader-allbank">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>

  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ auser()->organization->getPrimaryCurrency() }} Bank Accounts</div>
    <div class="card-body m-0">
      <div id="main-table-phpbank-report" class="table-scroll">
        <div class="text-center none" id="loader-phpbank">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>

  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ auser()->organization->getSecondaryCurrency() }} Bank Accounts</div>
    <div class="card-body m-0">
      <div id="main-table-usdbank-report" class="table-scroll">
        <div class="text-center none" id="loader-usdbank">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>
</div>
