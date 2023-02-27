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
      <a class="btn btn-outline-primary" href="{{-- route('portal.reports.calf-xlsx') --}}">
        <i class="ti ti-database-export me-1"></i> Export
      </a>
    </div>
    <div class="ms-auto">
      <span class="h3 badge badge-btn bg-blue"><a href="#">Day</a></span>
      <span class="h3 badge badge-btn bg-blue-lt"><a href="#">Week</a></span>
      <span class="h3 badge badge-btn bg-blue-lt"><a href="">Month</a></span>
      <span class="h3 badge badge-btn bg-blue-lt"><a href="">Quarter</a></span>
      <span class="h3 badge badge-btn bg-blue-lt"><a href="">Annual</a></span>
    </div>
  </div>
  {{-- "bank_account_id" => 1
    "date" => "2023-01-28"
    "beginning_balance" => "960011.00"
    "ending_balance" => "960011.00"
    "withdrawals" => 743903.0
    "deposits" => 446209.0 --}}

  <table>
    <thead>
        <tr>
            <th></th>
            @foreach ($results->groupBy('date') as $date => $data)
                <th>{{ $date }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Beginning Balance</td>
            @foreach ($results->groupBy('date') as $date => $data)
                <td>{{ $data->pluck('beginning_balance')->sum() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Withdrawals</td>
            @foreach ($results->groupBy('date') as $date => $data)
                <td>{{ $data->pluck('withdrawals')->sum() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Deposits</td>
            @foreach ($results->groupBy('date') as $date => $data)
                <td>{{ $data->pluck('deposits')->sum() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Ending Balance</td>
            @foreach ($results->groupBy('date') as $date => $data)
                <td>{{ $data->pluck('ending_balance')->sum() }}</td>
            @endforeach
        </tr>
    </tbody>
</table>



  @foreach($results as $cbank)
  <div class="card pb-0 mb-3">
    {{-- {{ $cbank }} --}}
    {{-- @php
      $btxn = App\Models\Banking\BankAccount::find($cbank->bank_account_id);
    @endphp --}}
    {{-- <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $btxn->bank_filter }}</div> --}}
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th data-column="bank-account">*Amounts in PHP</th>
              <th data-column="bank-date">Oct 01</th>
              <th data-column="bank-date">Oct 02</th>
              <th data-column="bank-date">Oct 03</th>
              <th data-column="bank-date">Oct 04</th>
              <th data-column="bank-date">Oct 05</th>
              <th data-column="bank-date">Oct 06</th>
              <th data-column="bank-date">Oct 07</th>
              <th data-column="bank-date">Oct 08</th>
              <th data-column="bank-date">Oct 09</th>
              <th data-column="bank-date">Oct 10</th>
              <th data-column="bank-date">Oct 11</th>
              <th data-column="bank-date">Oct 12</th>
              <th data-column="bank-date">Oct 13</th>
              <th data-column="bank-date">Oct 14</th>
              <th data-column="bank-date">Oct 15</th>
              <th data-column="bank-date">Oct 16</th>
              <th data-column="bank-date">Oct 17</th>
              <th data-column="bank-date">Oct 18</th>
              <th data-column="bank-date">Oct 19</th>
            </tr>
          </thead>
          <tbody>
            <tr>            
              <th data-column="bank-account">Beginning Balance</th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              <td data-column="Balakumar">34,205,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  @endforeach

  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">AUB USD ***5508 (Disbursing Account)</div>
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th data-column="bank-account">*Amounts in PHP</th>
              <th data-column="bank-date">Oct 01</th>
              <th data-column="bank-date">Oct 02</th>
              <th data-column="bank-date">Oct 03</th>
              <th data-column="bank-date">Oct 04</th>
              <th data-column="bank-date">Oct 05</th>
              <th data-column="bank-date">Oct 06</th>
              <th data-column="bank-date">Oct 07</th>
              <th data-column="bank-date">Oct 08</th>
              <th data-column="bank-date">Oct 09</th>
              <th data-column="bank-date">Oct 10</th>
              <th data-column="bank-date">Oct 11</th>
              <th data-column="bank-date">Oct 12</th>
              <th data-column="bank-date">Oct 13</th>
              <th data-column="bank-date">Oct 14</th>
              <th data-column="bank-date">Oct 15</th>
              <th data-column="bank-date">Oct 16</th>
              <th data-column="bank-date">Oct 17</th>
              <th data-column="bank-date">Oct 18</th>
              <th data-column="bank-date">Oct 19</th>
            </tr>
          </thead>
          <tbody>
            <tr>            
              <th data-column="bank-account">Beginning Balance</th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              <td data-column="Balakumar">34,205,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">BDO PHP ***4404 (Savings Account)</div>
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th data-column="bank-account">*Amounts in PHP</th>
              <th data-column="bank-date">Oct 01</th>
              <th data-column="bank-date">Oct 02</th>
              <th data-column="bank-date">Oct 03</th>
              <th data-column="bank-date">Oct 04</th>
              <th data-column="bank-date">Oct 05</th>
              <th data-column="bank-date">Oct 06</th>
              <th data-column="bank-date">Oct 07</th>
              <th data-column="bank-date">Oct 08</th>
              <th data-column="bank-date">Oct 09</th>
              <th data-column="bank-date">Oct 10</th>
              <th data-column="bank-date">Oct 11</th>
              <th data-column="bank-date">Oct 12</th>
              <th data-column="bank-date">Oct 13</th>
              <th data-column="bank-date">Oct 14</th>
              <th data-column="bank-date">Oct 15</th>
              <th data-column="bank-date">Oct 16</th>
              <th data-column="bank-date">Oct 17</th>
              <th data-column="bank-date">Oct 18</th>
              <th data-column="bank-date">Oct 19</th>
            </tr>
          </thead>
          <tbody>
            <tr>            
              <th data-column="bank-account">Beginning Balance</th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              <td data-column="Balakumar">34,205,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">BPI PHP ***8193 (Checking Account)</div>
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th data-column="bank-account">*Amounts in PHP</th>
              <th data-column="bank-date">Oct 01</th>
              <th data-column="bank-date">Oct 02</th>
              <th data-column="bank-date">Oct 03</th>
              <th data-column="bank-date">Oct 04</th>
              <th data-column="bank-date">Oct 05</th>
              <th data-column="bank-date">Oct 06</th>
              <th data-column="bank-date">Oct 07</th>
              <th data-column="bank-date">Oct 08</th>
              <th data-column="bank-date">Oct 09</th>
              <th data-column="bank-date">Oct 10</th>
              <th data-column="bank-date">Oct 11</th>
              <th data-column="bank-date">Oct 12</th>
              <th data-column="bank-date">Oct 13</th>
              <th data-column="bank-date">Oct 14</th>
              <th data-column="bank-date">Oct 15</th>
              <th data-column="bank-date">Oct 16</th>
              <th data-column="bank-date">Oct 17</th>
              <th data-column="bank-date">Oct 18</th>
              <th data-column="bank-date">Oct 19</th>
            </tr>
          </thead>
          <tbody>
            <tr>            
              <th data-column="bank-account">Beginning Balance</th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              <td data-column="Balakumar">34,205,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">BPI PHP ***9227 (Checking Account)</div>
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th data-column="bank-account">*Amounts in PHP</th>
              <th data-column="bank-date">Oct 01</th>
              <th data-column="bank-date">Oct 02</th>
              <th data-column="bank-date">Oct 03</th>
              <th data-column="bank-date">Oct 04</th>
              <th data-column="bank-date">Oct 05</th>
              <th data-column="bank-date">Oct 06</th>
              <th data-column="bank-date">Oct 07</th>
              <th data-column="bank-date">Oct 08</th>
              <th data-column="bank-date">Oct 09</th>
              <th data-column="bank-date">Oct 10</th>
              <th data-column="bank-date">Oct 11</th>
              <th data-column="bank-date">Oct 12</th>
              <th data-column="bank-date">Oct 13</th>
              <th data-column="bank-date">Oct 14</th>
              <th data-column="bank-date">Oct 15</th>
              <th data-column="bank-date">Oct 16</th>
              <th data-column="bank-date">Oct 17</th>
              <th data-column="bank-date">Oct 18</th>
              <th data-column="bank-date">Oct 19</th>
            </tr>
          </thead>
          <tbody>
            <tr>            
              <th data-column="bank-account">Beginning Balance</th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              <td data-column="Balakumar">34,205,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">Metrobank PHP ***1987 (Savings Account)</div>
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th data-column="bank-account">*Amounts in PHP</th>
              <th data-column="bank-date">Oct 01</th>
              <th data-column="bank-date">Oct 02</th>
              <th data-column="bank-date">Oct 03</th>
              <th data-column="bank-date">Oct 04</th>
              <th data-column="bank-date">Oct 05</th>
              <th data-column="bank-date">Oct 06</th>
              <th data-column="bank-date">Oct 07</th>
              <th data-column="bank-date">Oct 08</th>
              <th data-column="bank-date">Oct 09</th>
              <th data-column="bank-date">Oct 10</th>
              <th data-column="bank-date">Oct 11</th>
              <th data-column="bank-date">Oct 12</th>
              <th data-column="bank-date">Oct 13</th>
              <th data-column="bank-date">Oct 14</th>
              <th data-column="bank-date">Oct 15</th>
              <th data-column="bank-date">Oct 16</th>
              <th data-column="bank-date">Oct 17</th>
              <th data-column="bank-date">Oct 18</th>
              <th data-column="bank-date">Oct 19</th>
            </tr>
          </thead>
          <tbody>
            <tr>            
              <th data-column="bank-account">Beginning Balance</th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              <td data-column="Balakumar">34,205,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
              <td data-column="Balakumar">55,122.07</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>