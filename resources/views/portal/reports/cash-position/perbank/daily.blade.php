{{-- @foreach($perBankBalances->unique('bank_account_id') as $bank)
<div class="card pb-0 mb-3">
  @php
    $ba = App\Models\Banking\BankAccount::find($bank->bank_account_id);
  @endphp
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th data-column="bank-account">*Amounts in PHP</th>
            @foreach ($perBankBalances->groupBy('date') as $date => $data)
              <th data-column="bank-date">
                {{ date('M d', strtotime($date)) }}
              </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @foreach ($perBankBalances->groupBy('date') as $date => $data)
              @if($ba->beginningEntry->date == $date)
                <td data-column="bank-date">
                  {{ decimy($ba->beginningEntry->balance) }}
                </td>
              @else
              <td data-column="bank-date">
                {{ decimy($data->pluck('running_balance')->max()) }}
              </td>
              @endif
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($perBankBalances->groupBy('date') as $date => $data)
              <td data-column="bank-date">
                {{ decimy($data->pluck('deposits')->max()) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($perBankBalances->groupBy('date') as $date => $data)
              <td data-column="bank-date">
                {{ decimy($data->pluck('withdrawals')->max()) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @foreach ($perBankBalances->groupBy('date') as $date => $data)
              <td data-column="bank-date">
                {{ decimy($data->pluck('ending_balance')->max()) }}
              </td>
            @endforeach
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endforeach --}}

{{-- @foreach($bankAccounts as $bank => $datas)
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
@endforeach --}}


@foreach($bankAccounts as $ba)
<div class="card pb-0 mb-3">
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
                $status = $beginBalances[$formattedDay][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ decimy($beginBalances[$formattedDay][$ba->id]['balance']) }}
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
                  {{ decimy($depositBalances[$formattedDay][$ba->id]['balance']) }}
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
                  {{ decimy($withdrawalBalances[$formattedDay][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            
            @foreach ($dateRange as $day)
              @php
                $formattedDay = $day->format('Y-m-d');
                $status = $dayBalances[$formattedDay][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ decimy($dayBalances[$formattedDay][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endforeach
