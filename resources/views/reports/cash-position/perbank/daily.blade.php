
@foreach($bankAccounts as $ba)
<div class="card pb-0 mb-3 bank-card" id="bank-acc" data-bank-account-id="{{ $ba->id }}">
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold"><a href="{{ route(userside().'.bank-transactions.index', encrypt($ba->id)) }}">{{ $ba->bank_filter }}</a></div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="main-table table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th data-column="bank-account">*Amounts in {{ getCurrencyCode() }}</th>
            @foreach ($dateRange as $day)
              <th class="latest" data-column="bank-date">{{ date("M d", strtotime($day)) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @foreach ($dateRange as $day)
              @php
                $formattedDay = $day->format('Y-m-d');
                $status = $beginBalances[$formattedDay][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($beginBalances[$formattedDay][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($dateRange as $day)
              @php
                $formattedDay = $day->format('Y-m-d');
                $status = $depositBalances[$formattedDay][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($depositBalances[$formattedDay][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($dateRange as $day)
              @php
                $formattedDay = $day->format('Y-m-d');
                $status = $withdrawalBalances[$formattedDay][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($withdrawalBalances[$formattedDay][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr class="tfooter">
            <th data-column="bank-account" class="vertical-header-column fw-bold text-muted">Ending Balance</th>
            @foreach ($dateRange as $day)
              @php
                $formattedDay = $day->format('Y-m-d');
                $status = $dayBalances[$formattedDay][$ba->id]['status'];
              @endphp
              <td class="total" data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ numReport($dayBalances[$formattedDay][$ba->id]['balance']) }}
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
