
@foreach($bankAccounts as $ba)
<div class="card pb-0 mb-3 bank-card" data-bank-account-id="{{ $ba->id }}">
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="main-table table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th class="vheader-label text-center pb-sm-3" rowspan="2">*Amounts in {{ getCurrencyCode() }}</th>
            @foreach ($uniqueYears as $year)
              <th colspan="{{ $yearCounts[$year] }}" class="text-center">{{ $year }}</th>
            @endforeach
          </tr>
          <tr>
            @foreach ($dateRange as $quarter)
              @php
                $q = $quarter->copy()->endOfQuarter()->quarter;
              @endphp
              <th class="latest" data-column="bank-date">{{ 'Q'.$q }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @foreach ($dateRange as $quarter)
              @php
                $formattedQuarter = $quarter->copy()->format('Y-m-d');
                $status = $beginBalances[$formattedQuarter][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($beginBalances[$formattedQuarter][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($dateRange as $quarter)
              @php
                $formattedQuarter = $quarter->copy()->format('Y-m-d');
                $status = $depositBalances[$formattedQuarter][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($depositBalances[$formattedQuarter][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($dateRange as $quarter)
              @php
                $formattedQuarter = $quarter->copy()->format('Y-m-d');
                $status = $withdrawalBalances[$formattedQuarter][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($withdrawalBalances[$formattedQuarter][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr class="tfooter">
            <th data-column="bank-account" class="vertical-header-column text-muted fw-bold">Ending Balance</th>
            @foreach ($dateRange as $quarter)
              @php
                $formattedQuarter = $quarter->copy()->format('Y-m-d');
                $status = $quarterBalances[$formattedQuarter][$ba->id]['status'];
              @endphp
              <td class="total" data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($quarterBalances[$formattedQuarter][$ba->id]['balance']) }}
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
@endforeach
