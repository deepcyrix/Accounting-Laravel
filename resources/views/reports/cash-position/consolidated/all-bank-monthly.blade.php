<table id="main-table-allbank-report" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th data-column="bank-account">*Amounts in PHP</th>
      @foreach ($allBankBalances->groupBy(function($item) { return date('M Y', strtotime($item->date)); }) as $date => $data)
        <th data-column="bank-date">{{ $date }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    <tr>
      <th data-column="bank-account">Beginning Balance</th>
      @foreach ($allBankBalances->groupBy(function($item) { return date('M Y', strtotime($item->date)); }) as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('beginning_balance')->sum()) }}
        </td>
      @endforeach
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
      @foreach ($allBankBalances->groupBy(function($item) { return date('M Y', strtotime($item->date)); }) as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('deposits')->sum()) }}
        </td>
      @endforeach
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
      @foreach ($allBankBalances->groupBy(function($item) { return date('M Y', strtotime($item->date)); }) as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('withdrawals')->sum()) }}
        </td>
      @endforeach
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
      @foreach ($allBankBalances->groupBy(function($item) { return date('M Y', strtotime($item->date)); }) as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('ending_balance')->sum()) }}
        </td>
      @endforeach
    </tr>
  </tbody>
</table>
