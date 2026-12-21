<form>
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Bank Balance:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-bank" name="bank_account">
          @foreach($bankAccounts as $bankAccount)
            <option value="{{ obfuscate($bankAccount->id) }}" {{ $bankAccount->id == deobfuscate(request()->bank_account) ? 'selected' : '' }}>
            {{ $bankAccount->bank_filter }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Bank Balance:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-bank" name="bank_options">
          @php
            $perspectives = [
              'includeUnconfirmed' => 'Include Unconfirmed Balance',
              'onlyConfirmed' => 'Confirmed Balance Only'
            ];
            $selected = request()->bank_options;
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>{{ $value }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          @php
            $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
            $selectedPeriod = request()->input('period', 'Annually');
          @endphp
          @foreach($periods as $periodx)
            <option {{ $selectedPeriod == $periodx ? 'selected' : '' }}>{{ $periodx }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range ?? (now()->startOfYear()->format('m/d/Y') . ' - ' . now()->endOfYear()->format('m/d/Y')) }}" />
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>

<h3 class="text-primary">
  <a href="{{ route(userside().'.bank-transactions.index', encrypt($ba->id)) }}">{{ $ba->bank_filter }}</a>
</h3>
<div class="card">
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="main-table table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover table-border" style="width:100%">
        <thead>
          <tr>
            <th data-column="bank-account" class="dtheader">*Amounts in {{ getCurrencyCode() }}</th>
            @foreach ($dateRanges as $day)
              <th class="latest dtheader" data-column="bank-date">{{ date("M d", strtotime($day)) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account" class="vertical-header-column fw-bold">Beginning Balance</th>
            @foreach ($dateRanges as $date)
              @php
                $status = $beginBalances[$date]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'}}">
                  {{ numReport($beginBalances[$date]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column fw-bold">Total Deposits</th>
            @foreach ($dateRanges as $date)
              @php
                $status = $depositBalances[$date]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'}}">
                  {{ numReport($depositBalances[$date]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column fw-bold">Total Withdrawals</th>
            @foreach ($dateRanges as $date)
              @php
                $status = $withdrawalBalances[$date]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'}}">
                  {{ numReport($withdrawalBalances[$date]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr class="tfooter">
            <th data-column="bank-account" class="vertical-header-column fw-bold">Ending Balance</th>
            @foreach ($dateRanges as $date)
              @php
                $status = $dayBalances[$date]['status'];
              @endphp
              <td class="total" data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'}}">
                  {{ numReport($dayBalances[$date]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
        </tbody>
      </table>
      <div class="d-flex justify-content-center">
        <div class="text-center none loader-per" data-bank-account-id="{{ $ba->id }}" style="display:none;">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
    </div>
    <div class="cash-pos-legend text-end my-2">
      <span class="text-yellow">*Pending Bank Update</span>
    </div>
  </div>
</div>
    