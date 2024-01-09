<style>
  .thead th{
    background-color:#f4f7fb !important;
    color:#206bc4;
    text-align: center;
    width:100px;
  }
  </style>
  <div class="text-center loader-per none" id="loader-per" style="display:none;">
    <div class="spinner-grow text-blue" role="status"></div><br>
    Loading..
  </div>
  <table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
    <thead>
      <tr class="">
        <th data-column="bank-account">*Amounts in PHP</th>
        @forelse ($dateRange as $year)
          <th class="latest" data-column="year-header">{{ $year->copy()->format("Y") }}</th>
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
        @foreach ($dateRange as $year)
          @php
            $formattedYear = $year->copy()->format('Y-m-d');
            $status = $beginBalances[$formattedYear]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($beginBalances[$formattedYear]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
        @foreach ($dateRange as $year)
          @php
            $formattedYear = $year->copy()->format('Y-m-d');
            $status = $depositBalances[$formattedYear]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($depositBalances[$formattedYear]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
        @foreach ($dateRange as $year)
          @php
            $formattedYear = $year->copy()->format('Y-m-d');
            $status = $withdrawalBalances[$formattedYear]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
            {{ numReport($withdrawalBalances[$formattedYear]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr class="tfooter">
        <th data-column="bank-account" class="vertical-header-column text-muted fw-bold">Ending Balance</th>
        @foreach ($dateRange as $year)
          @php
            $formattedYear = $year->copy()->format('Y-m-d');
            $status = $yearBalances[$formattedYear]['status'];
          @endphp
          <td class="total"data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($yearBalances[$formattedYear]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
    </tbody>
  </table>
