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
    <a class="btn btn-outline-primary" href="{{-- route('') --}}">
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

  <div class="card pb-0 mb-0">  
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th class="vheader-label">*Amounts in PHP</th>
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
              <th class="latest" data-column="bank-date">Oct 19</th>
            </tr>
          </thead>
          <tbody>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('bank-tranx-link') }} --}}" target="_blank">AUB USD ***5508 (Disbursing Bank)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
            <tr>            
              <th data-column="bank-account"><a href="{{-- {{ route('bank-tranx-link') }} --}}" target="_blank">BDO PHP ***4404 (Savings Account)</a><span class="text-yellow">*</span></th>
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
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">870,459.33</span></td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="{{-- {{ route('bank-tranx-link') }} --}}" target="_blank">BPI PHP ***8193 (Savings Account)</a></th>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">BPI PHP ***9227 (Checking Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">1,631,200.74</span></td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Metrobank PHP ***1987 (Savings Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">300,907.44</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Metrobank PHP ***3012 (Checking Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">743,098,00</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Security Bank PHP ***6734 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="fw-bold">        
              <th class="vheader-label">Total</th>
              <td data-column="bank-ending">2,055,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">4,086,219.34</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>
</div>

<div class="col-sm-12">
  <div class="my-3">
    <h3>Cash Position Summary</h3>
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
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Day</a></span>
    <span class="h3 badge bg-blue"><a href="#">Week</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Month</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Quarter</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Annual</a></span>
  </div>
  </div>

  <div class="card pb-0 mb-0">  
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table week-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th class="vheader-label">*Amounts in PHP</th>
              <th data-column="bank-date">Oct 03 - Oct 07</th>
              <th data-column="bank-date">Oct 10 - Oct 14</th>
              <th data-column="bank-date">Oct 17 - Oct 21</th>
              <th data-column="bank-date">Oct 24 - Oct 28</th>
              <th data-column="bank-date">Oct 31 - Nov 04</th>
              <th data-column="bank-date">Nov 07 - Nov 11</th>
              <th data-column="bank-date">Nov 14 - Nov 18</th>
              <th data-column="bank-date">Nov 21 - Nov 25</th>
            </tr>
          </thead>
          <tbody>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">AUB USD ***5508 (Disbursing Bank)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
            <tr>            
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">BDO PHP ***4404 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-ending"><span class="text-yellow">870,459.33</span></td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">BPI PHP ***8193 (Savings Account)</a></th>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">BPI PHP ***9227 (Checking Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">1,631,200.74</span></td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Metrobank PHP ***1987 (Savings Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">300,907.44</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Metrobank PHP ***3012 (Checking Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">743,098,00</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Security Bank PHP ***6734 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="fw-bold">        
              <th class="vheader-label">Total</th>
              <td data-column="bank-ending">2,055,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">4,086,219.34</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>
</div>

<div class="col-sm-12">
  <div class="my-3">
    <h3>Cash Position Summary</h3>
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
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Day</a></span>
    <span class="h3 badge bg-blue-lt"><a href="#">Week</a></span>
    <span class="h3 badge badge-btn bg-blue"><a href="">Month</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Quarter</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Annual</a></span>
  </div>
  </div>

  <div class="card pb-0 mb-0">  
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="month-view table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th rowspan="2" class="vheader-label">*Amounts in PHP</th>
              <th class="year-header" data-column="bank-date" colspan="12">2022</th>
              <th class="year-header" data-column="bank-date" colspan="12">2023</th>
            </tr>
            <tr>
              <th data-column="bank-date">Jan</th>
              <th data-column="bank-date">Feb</th>
              <th data-column="bank-date">Mar</th>
              <th data-column="bank-date">Apr</th>
              <th data-column="bank-date">May</th>
              <th data-column="bank-date">Jun</th>
              <th data-column="bank-date">Jul</th>
              <th data-column="bank-date">Aug</th>
              <th data-column="bank-date">Sep</th>
              <th data-column="bank-date">Oct</th>
              <th data-column="bank-date">Nov</th>
              <th data-column="bank-date">Dec</th>
              <th data-column="bank-date">Jan</th>
              <th data-column="bank-date">Feb</th>
              <th data-column="bank-date">Mar</th>
              <th data-column="bank-date">Apr</th>
              <th data-column="bank-date">May</th>
              <th data-column="bank-date">Jun</th>
              <th data-column="bank-date">Jul</th>
              <th data-column="bank-date">Aug</th>
              <th data-column="bank-date">Sep</th>
              <th data-column="bank-date">Oct</th>
              <th data-column="bank-date">Nov</th>
              <th data-column="bank-date">Dec</th>
            </tr>
          </thead>
          <tbody>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">AUB USD ***5508 (Disbursing Bank)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
            <tr>            
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">BDO PHP ***4404 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">89,001,200.09</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-date">42,910.34</td>
              <td data-column="bank-ending"><span class="text-yellow">870,459.33</span></td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">BPI PHP ***8193 (Savings Account)</a></th>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">BPI PHP ***9227 (Checking Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">1,631,200.74</span></td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Metrobank PHP ***1987 (Savings Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">300,907.44</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Metrobank PHP ***3012 (Checking Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">743,098,00</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">Security Bank PHP ***6734 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="fw-bold">        
              <th class="vheader-label">Total</th>
              <td data-column="bank-ending">2,055,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">2,055,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">4,086,219.34</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>
</div>

<div class="col-sm-12">
  <div class="my-3">
    <h3>Cash Position Summary</h3>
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
    <span class="h3 badge bg-blue-lt"><a href="#">Week</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Month</a></span>
    <span class="h3 badge badge-btn bg-blue"><a href="">Quarter</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Annual</a></span>
  </div>
  </div>

  <div class="card pb-0 mb-0">  
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="quarter-view table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>

            <tr>
              <th rowspan="2" class="vheader-label">*Amounts in PHP</th>
              <th class="year-header" data-column="bank-date" colspan="4">2022</th>
              <th class="year-header" data-column="bank-date" colspan="4">2023</th>
            </tr>
            <tr>
              <th data-column="bank-date">Qtr 1</th>
              <th data-column="bank-date">Qtr 2</th>
              <th data-column="bank-date">Qtr 3</th>
              <th data-column="bank-date">Qtr 4</th>
              <th data-column="bank-date">Qtr 1</th>
              <th data-column="bank-date">Qtr 2</th>
              <th data-column="bank-date">Qtr 3</th>
              <th data-column="bank-date">Qtr 4</th>
            </tr>
          </thead>
          <tbody>
            <tr>        
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">AUB USD ***5508 (Disbursing Bank)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
            <tr>            
              <th data-column="bank-account"><a href="{{-- {{ route('portal.bank-trans.index') }} --}}" target="_blank">BDO PHP ***4404 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">420,910.34</td>
              <td data-column="bank-date">123,880.20</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-date">34,205,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">870,459.33</span></td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="" target="_blank">BPI PHP ***8193 (Savings Account)</a></th>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="" target="_blank">BPI PHP ***9227 (Checking Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">1,631,200.74</span></td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="" target="_blank">Metrobank PHP ***1987 (Savings Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">300,907.44</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="" target="_blank">Metrobank PHP ***3012 (Checking Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">743,098,00</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="" target="_blank">Security Bank PHP ***6734 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="fw-bold">        
              <th class="vheader-label">Total</th>
              <td data-column="bank-ending">2,055,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">2,055,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">4,086,219.34</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>
</div>

<div class="col-sm-12">
  <div class="my-3">
    <h3>Cash Position Summary</h3>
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
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Day</a></span>
    <span class="h3 badge bg-blue-lt"><a href="#">Week</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Month</a></span>
    <span class="h3 badge badge-btn bg-blue-lt"><a href="">Quarter</a></span>
    <span class="h3 badge badge-btn bg-blue"><a href="">Annual</a></span>
  </div>
  </div>

  <div class="card pb-0 mb-0">  
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="annual-view table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th class="vheader-label">*Amounts in PHP</th>
              <th data-column="bank-date">2018</th>
              <th data-column="bank-date">2019</th>
              <th data-column="bank-date">2020</th>
              <th data-column="bank-date">2021</th>
              <th data-column="bank-date">2022</th>
            </tr>
          </thead>
          <tbody>
            <tr>        
              <th data-column="bank-account"><a href="" target="_blank">AUB USD ***5508 (Disbursing Bank)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
            <tr>            
              <th data-column="bank-account"><a href="" target="_blank">BDO PHP ***4404 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">420,910.34</td>
              <td data-column="bank-ending">123,880.20</td>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">870,459.33</span></td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="" target="_blank">BPI PHP ***8193 (Savings Account)</a></th>
              <td data-column="bank-ending">34,205,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
            </tr>
            <tr>
              <th data-column="bank-account"><a href="" target="_blank">BPI PHP ***9227 (Checking Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">1,631,200.74</span></td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="" target="_blank">Metrobank PHP ***1987 (Savings Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">300,907.44</td>
              <td data-column="bank-ending">300,907.44</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="" target="_blank">Metrobank PHP ***3012 (Checking Account)</a></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">743,098,00</td>
            </tr>
            <tr>        
              <th data-column="bank-account"><a href="" target="_blank">Security Bank PHP ***6734 (Savings Account)</a><span class="text-yellow">*</span></th>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending"><span class="text-yellow">55,122.07</span></td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="fw-bold">        
              <th class="vheader-label">Total</th>
              <td data-column="bank-ending">2,055,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">55,122.07</td>
              <td data-column="bank-ending">4,086,219.34</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>
</div>