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
    <tr>
      <th data-column="bank-account">*Amounts in PHP</th>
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
          $status = $beginBalances[$formattedDay]['status'];
        @endphp
        <td data-column="bank-ending">
          <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
            {{ numReport($beginBalances[$formattedDay]['balance']) }}
          </span>
        </td>
      @endforeach
    </tr>
    <tr>
      <th data-column="bank-account">Withdrawals</th>
      @foreach ($dateRange as $day)
        @php
          $formattedDay = $day->format('Y-m-d');
          $status = $withdrawalBalances[$formattedDay]['status'];
        @endphp
        <td data-column="bank-ending">
          <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
            {{ numReport($withdrawalBalances[$formattedDay]['balance']) }}
          </span>
        </td>
      @endforeach
    </tr>
    <tr>
      <th data-column="bank-account">Deposits</th>
      @foreach ($dateRange as $day)
        @php
          $formattedDay = $day->format('Y-m-d');
          $status = $depositBalances[$formattedDay]['status'];
        @endphp
        <td data-column="bank-ending">
          <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
            {{ numReport($depositBalances[$formattedDay]['balance']) }}
          </span>
        </td>
      @endforeach
    </tr>
    <tr class="tfooter">
      <th data-column="bank-account" class="text-muted fw-bold">Ending Balance</th>
      @foreach ($dateRange as $day)
        @php
          $formattedDay = $day->format('Y-m-d');
          $status = $dayBalances[$formattedDay]['status'];
        @endphp
        <td class="total" data-column="bank-ending">
          <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
            {{ numReport($dayBalances[$formattedDay]['balance']) }}
          </span>
        </td>
      @endforeach
    </tr>
  </tbody>
</table>
