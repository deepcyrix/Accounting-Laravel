<div class="text-center loader-per none" id="loader-per" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-allbank" class="main-table-allbank table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th data-column="bank-account">*Amounts in {{ $currency ?? 'PHP' }}</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <th data-column="bank-date">{{ date('M d', strtotime($date)) }}</th>
        @empty
        <td colspan="13" style="text-align: center; width: 700px"> 
           No Data
        </td>
      @endforelse
    </tr>
  </thead>
  <tbody>
    <tr>
      <th data-column="bank-account">Beginning Balance</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('beginning_balance')->sum()) }}
        </td>
         @empty
         <td colspan="13" style="text-align: center;"> 
           No Data
        </td>
      @endforelse
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('deposits')->sum()) }}
        </td>
         @empty
         <td colspan="13" style="text-align: center;"> 
           No Data
        </td>
      @endforelse
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('withdrawals')->sum()) }}
        </td>
        @empty
        <td colspan="13" style="text-align: center;"> 
           No Data
        </td>
      @endforelse
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('ending_balance')->sum()) }}
        </td>
        @empty
        <td colspan="13" style="text-align: center;"> 
           No Data
        </td>
      @endforelse
    </tr>
  </tbody>
</table>
