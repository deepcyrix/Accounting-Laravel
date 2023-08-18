{{-- @foreach($perBankBalances->unique('bank_account_id') as $bank)
<div class="card pb-0 mb-3">
  @php
    $ba = App\Models\Banking\BankAccount::find($bank->bank_account_id);
    $quarterlyData = $perBankBalances->where('bank_account_id', $bank->bank_account_id)->groupBy('quarter', 'year');
  @endphp
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th data-column="bank-account">*Amounts in PHP</th>
            @foreach ($quarterlyData as $group)
              <th data-column="bank-quarter">
                {{ 'Q'.$group->first()->quarter.' '.$group->first()->year }}
              </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @foreach ($quarterlyData as $group)
              @php
                $beginningBalance = $group->first()->running_balance;
              @endphp
              <td data-column="bank-quarter">
                {{ decimy($beginningBalance) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($quarterlyData as $group)
              @php
                $totalDeposits = $group->sum('deposits');
              @endphp
              <td data-column="bank-quarter">
                {{ decimy($totalDeposits) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($quarterlyData as $group)
              @php
                $totalWithdrawals = $group->sum('withdrawals');
              @endphp
              <td data-column="bank-quarter">
                {{ decimy($totalWithdrawals) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @foreach ($quarterlyData as $group)
              @php
                $endingBalance = $group->max('ending_balance');
              @endphp
              <td data-column="bank-quarter">
                {{ decimy($endingBalance) }}
              </td>
            @endforeach
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endforeach --}}
@foreach($balancesPerQuarter->groupBy('bank_account_id') as $bank => $balances)
<div class="card pb-0 mb-3">
  @php
    $ba = App\Models\Banking\BankAccount::find($bank);
  @endphp
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th class="vheader-label text-bottom" rowspan="2">*Amounts in PHP</th>
            @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
            <th class="year-header" data-column="bank-date" colspan="4">{{ $year }}</th>
            @endforeach
          </tr>
          <tr>
            @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
            @for($quarter = 1; $quarter <= 4; $quarter++)
            <th data-column="bank-date">{{ "Q".$quarter }}</th>
            @endfor
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @php
              $lastBalance = 0;
            @endphp
            @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
            @for($quarter = 1; $quarter <= 4; $quarter++)
              <td data-column="bank-ending">
                @if($balances->where('year', $year)->where('quarter', $quarter)->count() > 0)
                  @php
                    $month = ($quarter - 1) * 3 + 3;// Calculate the last month of the quarter
                    $balance = $ba->balances()
                            ->whereIn('date', generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-' . $month . '-01')))->subQuarters(1)->startOfQuarter()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-' . $month . '-01')))->subQuarters(1)->endOfQuarter()->toDateString()))
                            //->where('date', '<=' ,date('Y-m-t',strtotime($year . '-' . $month . '-01')))
                            ->latest('date')
                            ->orderBy('id','desc')
                            ->first()?->balance;
                    // if($quarter == 3){
                    //   dd($balance,$month,date('Y-m-t', strtotime("-1 month", strtotime($year . '-' . $month . '-01'))));
                    // }
                    
                    $lastBalance = $balance;
                  @endphp
                  <span class="">
                    {{ decimy($balance) }}
                  </span>
                @else
                  {{ decimy($lastBalance) }}
                @endif
              </td>
            @endfor
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @php
              $lastBalance = 0;
            @endphp
            @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
            @for($quarter = 1; $quarter <= 4; $quarter++)
              <td data-column="bank-ending">
                @if($balances->where('year', $year)->where('quarter', $quarter)->count() > 0)
                  @php
                    $lastBalance = $balances->where('year', $year)->where('quarter', $quarter)->unique('id')->sum('deposit');
                  @endphp
                  <span class="">
                    {{ decimy($balances->where('year', $year)->where('quarter', $quarter)->unique('id')->sum('deposit')) }}
                  </span>
                @else
                  {{ decimy($lastBalance) }}
                @endif
              </td>
            @endfor
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @php
              $lastBalance = 0;
            @endphp
            @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
            @for($quarter = 1; $quarter <= 4; $quarter++)
              <td data-column="bank-ending">
                @if($balances->where('year', $year)->where('quarter', $quarter)->count() > 0)
                  @php
                    $lastBalance = $balances->where('year', $year)->where('quarter', $quarter)->unique('id')->sum('withdrawal');
                  @endphp
                  <span class="">
                    {{ decimy($balances->where('year', $year)->where('quarter', $quarter)->unique('id')->sum('withdrawal')) }}
                  </span>
                @else
                  {{ decimy($lastBalance) }}
                @endif
              </td>
            @endfor
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @php
              $lastBalance = 0;
            @endphp
            @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
            @for($quarter = 1; $quarter <= 4; $quarter++)
              <td data-column="bank-ending">
                @if($balances->where('year', $year)->where('quarter', $quarter)->count() > 0)
                  @php
                  $month = ($quarter - 1) * 3 + 3;// Calculate the last month of the quarter
                  $balance = $ba->balances()
                          ->whereIn('date', generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-' . $month . '-01')))->subQuarters(1)->startOfQuarter()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-' . $month . '-01')))->subQuarters(1)->endOfQuarter()->toDateString()))
                          //->where('date', '<=' ,date('Y-m-t',strtotime($year . '-' . $month . '-01')))
                          ->latest('date')
                          ->orderBy('id','asc')
                          ->first()?->balance;
                    $balanceSum = $balance;
                    $balanceSum -= $balances->where('year', $year)->where('quarter', $quarter)->unique('id')->sum('withdrawal');
                    $balanceSum += $balances->where('year', $year)->where('quarter', $quarter)->unique('id')->sum('deposit');
                    $lastBalance = $balanceSum;
                  @endphp
                  <span class="">
                    {{ decimy($balanceSum) }}
                  </span>
                @else
                  {{ decimy($lastBalance) }}
                @endif
              </td>
            @endfor
            @endforeach
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endforeach
