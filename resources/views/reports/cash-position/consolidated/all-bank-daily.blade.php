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
  <tbody>
    <tr class="thead"> 
      <th data-column="bank-account">*Amounts in {{ $currency ?? 'PHP' }}</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <th data-column="bank-date">{{ date('M d', strtotime($date)) }}</th>
        @empty
        <td rowspan="5" colspan="5"style="text-align: center;"> 
          @include('_partials.small-empty-table')
        </td>
      @endforelse
    </tr>
    <tr>
      <th data-column="bank-account">Beginning Balance</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('beginning_balance')->sum()) }}
        </td>
         @empty
        
      @endforelse
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('deposits')->sum()) }}
        </td>
         @empty
        
      @endforelse
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('withdrawals')->sum()) }}
        </td>
        @empty
       
      @endforelse
    </tr>
    <tr>
      <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
      @forelse ($allBankBalances->groupBy('date') as $date => $data)
        <td data-column="bank-date">
          {{ numReport($data->pluck('ending_balance')->sum()) }}
        </td>
      @empty
      @endforelse
    </tr>
  </tbody>
</table>
