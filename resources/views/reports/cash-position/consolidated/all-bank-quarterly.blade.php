<style>
  /* .thead th{
    background-color:#f4f7fb !important;
    color:#206bc4;
    text-align: center;
    width:100px;
  } */
  </style>
  <div class="text-center loader-per none" id="loader-per" style="display:none;">
    <div class="spinner-grow text-blue" role="status"></div><br>
    Loading..
  </div>
  <table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
   <thead>
    <tr class="">
      <th class="vheader-label text-center pb-sm-3" rowspan="2">*Amounts in PHP</th>
      @foreach ($uniqueYears as $year)
        <th colspan="{{ $yearCounts[$year] }}" class="text-center vheader-label">{{ $year }}</th>
      @endforeach
    </tr>
    <tr>
        @forelse ($dateRange as $quarter)
          @php
            $q = $quarter->copy()->endOfQuarter()->quarter;
          @endphp
          <th class="latest" data-column="bank-date">{{ 'Q'.$q }}</th>
        @empty
          <td rowspan="5" colspan="5"style="text-align: center;">
            @include('_partials.empty-state')
          </td>
        @endforelse
      </tr>
   </thead>
    <tbody>
      
      <tr>
        <th data-column="bank-account">Beginning Balance</th>
        @foreach ($dateRange as $quarter)
          @php
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $status = $beginBalances[$formattedQuarter]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($beginBalances[$formattedQuarter]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
        @foreach ($dateRange as $quarter)
          @php
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $status = $depositBalances[$formattedQuarter]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($depositBalances[$formattedQuarter]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
        @foreach ($dateRange as $quarter)
          @php
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $status = $withdrawalBalances[$formattedQuarter]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
            {{ numReport($withdrawalBalances[$formattedQuarter]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr class="tfooter">
        <th data-column="bank-account" class="vertical-header-column text-muted fw-bold">Ending Balance</th>
        @foreach ($dateRange as $quarter)
          @php
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $status = $quarterBalances[$formattedQuarter]['status'];
          @endphp
          <td class="total" data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($quarterBalances[$formattedQuarter]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
    </tbody>
  </table>
