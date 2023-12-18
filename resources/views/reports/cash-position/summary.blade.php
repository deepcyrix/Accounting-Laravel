<div class="col-sm-12 mb-3">
  <div class="my-3">
    <h3>Cash Position Summary</h3>
  </div>

  <div class="col-12 mb-3" id="filter-zone" style="display:none">
    <div class="card">
      <form action="" method="GET">
      @csrf
        <div class="card-body px-3">
          <div class="row">
            <div class="col">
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
            <div class="col">
              <div class="form-floating">
                <select class="form-select filter-select" name="filter_bank_account" id="floatingSelect" aria-label="Select Bank Account">
                  <option>--</option>
                  <option>AUB</option>
                  <option>BDO</option>
                  <option>BPI</option>
                </select>
                <label for="floating-input">Bank</label>
              </div>
            </div>
            <div class="col">
              <div class="form-floating mb-3">
                <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                  <option>--</option>
                  <option>EUR</option>
                  <option>PHP</option>
                  <option>USD</option>
                  <option>YEN</option>
                </select>
                <label for="floating-input">Bank Account Currency</label>
              </div>
            </div>
            <div class="col">
              <div class="form-floating mb-3">
                <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                  <option>--</option>
                  <option>Australia</option>
                  <option>Philippines</option>
                  <option>Japan</option>
                  <option>USA</option>
                </select>
                <label for="floating-input">Bank Country</label>
              </div>
            </div>
            <div class="col">
              <div class="form-floating mb-3">
                <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                  <option>--</option>
                  <option>2022</option>
                  <option>2021</option>
                </select>
                <label for="floating-input">Year</label>
              </div>
            </div>
            <div class="col-2">
              <div class="form-floating mb-3">
                <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
                <label for="floating-input">Bank Date</label>
              </div>
            </div>
            <div class="col">
              <div class="my-2">
                <label class="form-check form-switch">
                  <input class="form-check-input" type="checkbox">
                  <span class="form-check-label">Unconfirmed Ending Balance</span>
                </label>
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
      <a class="btn btn-outline-primary" href="{{-- route('') --}}">
        <i class="ti ti-database-export me-1"></i> Export
      </a>
      @endcan
    </div>
    <div class="ms-auto">
      <span class="h3 badge badge-btn bg-blue" id="daily-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('daily','summary')">Day</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="weekly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('weekly','summary')">Week</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="monthly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('monthly','summary')">Month</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="quarterly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('quarterly','summary')">Quarter</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="yearly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('yearly','summary')">Annual</a>
      </span>
    </div>
  </div>

  <div class="card pb-0 mb-0">
    <div class="card-body m-0">
      <div id="main-table-report" class="table-scroll">
        <div class="text-center none" id="loader">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>
</div>
