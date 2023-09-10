@foreach($bankAccounts as $bank => $datas)
@php
  $ba = App\Models\Banking\BankAccount::find($bank);
@endphp
<div class="card pb-0 mb-3">
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th data-column="bank-account">*Amounts in PHP</th>
            @foreach ($datas->pluck('date')->unique() as $date)
              <th data-column="bank-date">
                {{ date('M d', strtotime($date)) }}
              </th>
            @endforeach

          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @foreach ($datas->pluck('balance','date') as $date => $balance)
              @if($ba->balances()->where('date','<',$date)->latest('date')->orderBy('id','desc')->count() > 0)
                <td data-column="bank-date">
                  {{  decimy($ba->balances()->where('date','<',$date)->latest('date')->orderBy('id','desc')->first()->balance) }}
                </td>
              @else
                {{ decimy(0) }}
              @endif
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($datas->groupBy('date') as $date => $deposit)
              <td data-column="bank-date">
                @php
                  $balanceSum = 0;
                  foreach ($datas->where('date',$date)->unique('id') as $account){
                    $balanceSum += $account->deposit;
                  }
                @endphp
                {{ decimy($balanceSum) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($datas->groupBy('date') as $date => $withdrawal)
              <td data-column="bank-date">
                @php
                  $balanceSum = 0;
                  foreach ($datas->where('date',$date)->unique('id') as $account){
                    $balanceSum += $account->withdrawal;
                  }
                @endphp
                {{ decimy($balanceSum) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @foreach ($datas->groupBy('date') as $date => $data)
              <td data-column="bank-date">
                {{ decimy($ba->balances()->where('date','<=',$date)->latest('date')->first()->balance) }}
              </td>
            @endforeach
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endforeach
