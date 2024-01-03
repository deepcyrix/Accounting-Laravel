<div class="col-sm-12">
  <div class="my-3">
    <h3>Cash Position (Per Bank)</h3>
  </div>

  <div class="col-12 mb-3" id="filter-zone" style="display:none">
    <div class="card">
      <form action="{{-- {{ route('portal.bank-trans') }} --}}" method="GET">
      @csrf
        <div class="card-body px-3">
          <div class="row">
            <div class="col-4">
              <div class="form-floating">
                <select class="form-select filter-select" name="filter_bank_account" id="floatingSelect" aria-label="Select Bank Account">
                  <option>--</option>
                  <option>AUB USD ***5508 (Dollar Account)</option>
                  <option>BDO PHP ***4404 (Savings Account)</option>
                  <option>BPI PHP ***8193 (Checking Account)</option>
                  <option>BPI PHP ***9227 (Checking Account)</option>
                  <option>Metrobank PHP ***1987 (Savings Account)</option>
                  <option>Metrobank PHP ***3012 (Checking Account)</option>
                  <option>Security Bank PHP ***6734 (Savings Account)</option>
                </select>
                <label for="floating-input">Bank Account</label>
              </div>
            </div>
            <div class="col-4">
              <div class="form-floating mb-3">
                <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                  <option>--</option>
                  <option>2022</option>
                  <option>2021</option>
                </select>
                <label for="floating-input">Year</label>
              </div>
            </div>
            <div class="col-4">
              <div class="form-floating mb-3">
                <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
                <label for="floating-input">Bank Date</label>
              </div>
            </div>
          </div>
          <div class="row align-items-center">
            <div class="col">
              <h3><i class="ti ti-filter"></i> Cash Position Filter</h3>
            </div>
            <div class="col-auto">
              <button type="reset" class="btn btn-secondary">
                Reset
              </button>
              <button type="submit" class="btn btn-primary">
                Generate
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="d-flex d-inline">
    <div class="mb-3">
      <button type="button" class="btn btn-outline-primary" id="filter-btn">
        <i class="ti ti-filter icon me-0"></i>
      </button>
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
