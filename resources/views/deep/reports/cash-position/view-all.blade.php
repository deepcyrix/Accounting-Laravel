<div class="col-sm-12 mb-3">
  <div class="my-3">
    <h3>Cash Position Summary</h3>
  </div>

  <div class="col-12 mb-3" id="filter-zone">
    <div class="card">
      <form action="{{-- {{ route('portal.bank-trans') }} --}}" method="GET">
      @csrf
        <div class="card-body px-3">
          <div class="row">
            <div class="col">
              <div class="form-floating">
                <select class="form-select filter-select" name="filter_bank_account" id="floatingSelect" aria-label="Select Bank Account">
                  <option>--</option>
                  <option>BDO - ending with 4404 (Savings Account)</option>
                  <option>BPI - ending with 8193 (Checking Account)</option>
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
                  <option>2022</option>
                  <option>2021</option>
                </select>
                <label for="floating-input">Bank Account Currency</label>
              </div>
            </div>
            <div class="col">
              <div class="form-floating mb-3">
                <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                  <option>--</option>
                  <option>2022</option>
                  <option>2021</option>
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
                <label for="floating-input">Unconfirmed</label>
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

  <div class="card pb-0 mb-0">
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th data-column="bank-account"></th>
              <th data-column="bank-date">10/01/22</th>
              <th data-column="bank-date">10/02/22</th>
              <th data-column="bank-date">10/03/22</th>
              <th data-column="bank-date">10/04/22</th>
              <th data-column="bank-date">10/05/22</th>
              <th data-column="bank-date">10/06/22</th>
              <th data-column="bank-date">10/07/22</th>
              <th data-column="bank-date">10/08/22</th>
              <th data-column="bank-date">10/09/22</th>
              <th data-column="bank-date">10/10/22</th>
              <th data-column="bank-date">10/11/22</th>
              <th data-column="bank-date">10/12/22</th>
              <th data-column="bank-date">10/13/22</th>
              <th data-column="bank-date">10/14/22</th>
              <th data-column="bank-date">10/15/22</th>
              <th data-column="bank-date">10/16/22</th>
              <th data-column="bank-date">10/17/22</th>
              <th data-column="bank-date">10/18/22</th>
              <th data-column="bank-date">10/19/22</th>
            </tr>
          </thead>
          <tbody>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">AUB - ending with 5508 (Dollar Account)</th>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
            <tr>            
              <th data-column="bank-account">BDO - ending with 4404 (Savings Account)</th>
              <td data-column="bank-date">₱420,910.34</td>
              <td data-column="bank-date">₱123,880.20</td>
              <td data-column="bank-date">₱34,205,122.07</td>
              <td data-column="bank-date">₱89,001,200.09</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">BPI - ending with 8193 (Savings Account)</th>
              <td data-column="Balakumar">₱34,205,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">BPI - ending with 9227 (Checking Account)</th>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Metrobank - ending with 1987 (Savings Account)</th>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Metrobank - ending with 3012 (Checking Account)</th>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Security Bank - ending with 6734 (Savings Account)</th>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="fw-bold">        
              <th data-column="bank-account" class="vertical-header-column">Total</th>
              <td data-column="Balakumar">₱2,055,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>


    <div class="col-sm-12 mb-3">
      <div class="my-3">
        <h3>Cash Position (Per Bank)</h3>
      </div>

      <div class="col-12 mb-3" id="filter-zone">
        <div class="card">
          <form action="{{-- {{ route('portal.bank-trans') }} --}}" method="GET">
          @csrf
            <div class="card-body px-3">
              <div class="row">
                <div class="col-4">
                  <div class="form-floating">
                    <select class="form-select filter-select" name="filter_bank_account" id="floatingSelect" aria-label="Select Bank Account">
                      <option>--</option>
                      <option>BDO - ending with 4404 (Savings Account)</option>
                      <option>BPI - ending with 8193 (Checking Account)</option>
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
      <div class="card pb-0 mb-0">
        <div class="card-body m-0">
          <div id="table-scroll" class="table-scroll">
            <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
              <thead>
                <tr>
                  <th data-column="bank-account"></th>
                  <th data-column="bank-date">10/01/22</th>
                  <th data-column="bank-date">10/02/22</th>
                  <th data-column="bank-date">10/03/22</th>
                  <th data-column="bank-date">10/04/22</th>
                  <th data-column="bank-date">10/05/22</th>
                  <th data-column="bank-date">10/06/22</th>
                  <th data-column="bank-date">10/07/22</th>
                  <th data-column="bank-date">10/08/22</th>
                  <th data-column="bank-date">10/09/22</th>
                  <th data-column="bank-date">10/10/22</th>
                  <th data-column="bank-date">10/11/22</th>
                  <th data-column="bank-date">10/12/22</th>
                  <th data-column="bank-date">10/13/22</th>
                  <th data-column="bank-date">10/14/22</th>
                  <th data-column="bank-date">10/15/22</th>
                  <th data-column="bank-date">10/16/22</th>
                  <th data-column="bank-date">10/17/22</th>
                  <th data-column="bank-date">10/18/22</th>
                  <th data-column="bank-date">10/19/22</th>
                </tr>
              </thead>
              <tbody>
                <tr>            
                  <th data-column="bank-account">Beginning Balance</th>
                  <td data-column="bank-date">₱420,910.34</td>
                  <td data-column="bank-date">₱123,880.20</td>
                  <td data-column="bank-date">₱34,205,122.07</td>
                  <td data-column="bank-date">₱89,001,200.09</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                  <td data-column="bank-date">₱42,910.34</td>
                </tr>
                <tr>
                  <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
                  <td data-column="Balakumar">₱34,205,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                </tr>
                <tr>
                  <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                </tr>
                <tr>        
                  <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                  <td data-column="Balakumar">₱55,122.07</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-sm-12 mb-3">
  <div class="my-3">
    <h3>Cash Position (Consolidated)</h3>
  </div>
  <div class="card pb-0 mb-0">
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th data-column="bank-account"></th>
              <th data-column="bank-date">10/01/22</th>
              <th data-column="bank-date">10/02/22</th>
              <th data-column="bank-date">10/03/22</th>
              <th data-column="bank-date">10/04/22</th>
              <th data-column="bank-date">10/05/22</th>
              <th data-column="bank-date">10/06/22</th>
              <th data-column="bank-date">10/07/22</th>
              <th data-column="bank-date">10/08/22</th>
              <th data-column="bank-date">10/09/22</th>
              <th data-column="bank-date">10/10/22</th>
              <th data-column="bank-date">10/11/22</th>
              <th data-column="bank-date">10/12/22</th>
              <th data-column="bank-date">10/13/22</th>
              <th data-column="bank-date">10/14/22</th>
              <th data-column="bank-date">10/15/22</th>
              <th data-column="bank-date">10/16/22</th>
              <th data-column="bank-date">10/17/22</th>
              <th data-column="bank-date">10/18/22</th>
              <th data-column="bank-date">10/19/22</th>
            </tr>
          </thead>
          <tbody>
            <tr>            
              <th data-column="bank-account">Beginning Balance</th>
              <td data-column="bank-date">₱420,910.34</td>
              <td data-column="bank-date">₱123,880.20</td>
              <td data-column="bank-date">₱34,205,122.07</td>
              <td data-column="bank-date">₱89,001,200.09</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
              <td data-column="bank-date">₱42,910.34</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              <td data-column="Balakumar">₱34,205,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
            <tr>        
              <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
              <td data-column="Balakumar">₱55,122.07</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>