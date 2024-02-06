<div class="col-sm-12">
  <div class="my-3">
    <h3>Cash Position (Per Bank)</h3>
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
      <span class="h3 badge badge-btn bg-blue" id="perbank-daily-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('daily', 'perbank')">Day</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="perbank-weekly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('weekly', 'perbank')">Week</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="perbank-monthly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('monthly', 'perbank')">Month</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="perbank-quarterly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('quarterly', 'perbank')">Quarter</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="perbank-yearly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('yearly', 'perbank')">Annual</a>
      </span>
    </div>
  </div>

  <div id="main-table-perbank-report">
    <div class="text-center none" id="loader">
      <div class="spinner-grow text-blue" role="status"></div><br>
      Loading..
    </div>
  </div>
</div>
