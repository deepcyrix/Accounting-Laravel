<!-- <style>
.thead th{
  background-color:#f4f7fb !important;
  color:#206bc4;
  text-align: center;
  width:100px;
}
</style> -->
<div class="text-center loader-per none" id="loader-per" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th data-column="bank-account text-center">*Amounts in PHP</th>
      @forelse ($dateRange as $month)
        <th class="latest" data-column="month-header">{{ $month->copy()->format("M") }}</th>
      @empty
        <th rowspan="5" colspan="5"style="text-align: center;">
          @include('_partials.empty-state')
        </th>
      @endforelse
    </tr>
  </thead>  
  <tbody>
      <tr>
        <th data-column="bank-account">Beginning Balance</th>
        @foreach ($dateRange as $month)
          @php
            $formattedMonth = $month->copy()->format('Y-m-d');
            $status = $beginBalances[$formattedMonth]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($beginBalances[$formattedMonth]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
        @foreach ($dateRange as $month)
          @php
            $formattedMonth = $month->copy()->format('Y-m-d');
            $status = $depositBalances[$formattedMonth]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($depositBalances[$formattedMonth]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr>
        <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
        @foreach ($dateRange as $month)
          @php
            $formattedMonth = $month->copy()->format('Y-m-d');
            $status = $withdrawalBalances[$formattedMonth]['status'];
          @endphp
          <td data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
            {{ numReport($withdrawalBalances[$formattedMonth]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
      <tr class="tfooter">
        <th data-column="bank-account" class="vertical-header-column text-muted fw-bold">Ending Balance</th>
        @foreach ($dateRange as $month)
          @php
            $formattedMonth = $month->copy()->format('Y-m-d');
            $status = $monthBalances[$formattedMonth]['status'];
          @endphp
          <td class="total" data-column="bank-date">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
              {{ numReport($monthBalances[$formattedMonth]['balance']) }}
            </span>
          </td>
        @endforeach
      </tr>
  </tbody>
</table>
