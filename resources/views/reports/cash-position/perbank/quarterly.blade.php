
@foreach($bankAccounts as $ba)
<div class="card pb-0 mb-3 bank-card" data-bank-account-id="{{ $ba->id }}">
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="main-table table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th class="vheader-label" rowspan="2">*Amounts in PHP</th>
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
                $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
                $status = $beginBalances[$formattedQuarterEnd][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($beginBalances[$formattedQuarterEnd][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($dateRange as $quarter)
              @php
                $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
                $status = $depositBalances[$formattedQuarterEnd][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($depositBalances[$formattedQuarterEnd][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($dateRange as $quarter)
              @php
                $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
                $status = $withdrawalBalances[$formattedQuarterEnd][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($withdrawalBalances[$formattedQuarterEnd][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @foreach ($dateRange as $quarter)
              @php
                $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
                $status = $quarterBalances[$formattedQuarterEnd][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($quarterBalances[$formattedQuarterEnd][$ba->id]['balance']) }}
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
  </div>
</div>
@endforeach
