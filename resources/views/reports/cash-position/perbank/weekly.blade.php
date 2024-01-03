@foreach($bankAccounts as $ba)
  <div class="card pb-0 mb-3 bank-card" data-bank-account-id="{{ $ba->id }}">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="main-table table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th class="vheader-label text-bottom" rowspan="2">*Amounts in PHP</th>
              {{-- <th class="year-header" data-column="bank-date" colspan="{{ count($weeks) }}">{{ $year }}</th> --}}
            </tr>
            <tr>
              @foreach ($dateRange as $week)
                <th class="latest" data-column="bank-date">{{ $week->copy()->endOfWeek()->format("M d") }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            <tr>
              <th data-column="bank-account">Beginning Balance</th>
              @foreach ($dateRange as $week)
                @php
                  $formattedWeek = $week->copy()->format('Y-m-d');
                  $formattedWeekEnd = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
                  $status = $beginBalances[$formattedWeek][$ba->id]['status'];
                @endphp
                <td data-column="bank-ending">
                  <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                    {{ numReport($beginBalances[$formattedWeek][$ba->id]['balance']) }}
                  </span>
                </td>
              @endforeach
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              @foreach ($dateRange as $week)
                @php
                  $formattedWeek = $week->copy()->format('Y-m-d');
                  $formattedWeekEnd = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
                  $status = $depositBalances[$formattedWeek][$ba->id]['status'];
                @endphp
                <td data-column="bank-ending">
                  <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                    {{ numReport($depositBalances[$formattedWeek][$ba->id]['balance']) }}
                  </span>
                </td>
              @endforeach
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              @foreach ($dateRange as $week)
                @php
                  $formattedWeek = $week->copy()->format('Y-m-d');
                  $formattedWeekEnd = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
                  $status = $withdrawalBalances[$formattedWeek][$ba->id]['status'];
                @endphp
                <td data-column="bank-ending">
                  <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                    {{ numReport($withdrawalBalances[$formattedWeek][$ba->id]['balance']) }}
                  </span>
                </td>
              @endforeach
            </tr>
            <tr>
              <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
              @foreach ($dateRange as $week)
                @php
                  $formattedWeek = $week->copy()->format('Y-m-d');
                  $formattedWeekEnd = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
                  $status = $weekBalances[$formattedWeek][$ba->id]['status'];
                @endphp
                <td data-column="bank-ending">
                  <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                    {{ numReport($weekBalances[$formattedWeek][$ba->id]['balance']) }}
                  </span>
                </td>
              @endforeach
            </tr>
          </tbody>
        </table>
        <div class="text-center none loader" data-bank-account-id="{{ $ba->id }}" style="display:none;">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
    </div>
  </div>
@endforeach
