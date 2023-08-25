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
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                <th data-column="bank-month">
                                    {{ date('M', strtotime($month)) }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th data-column="bank-account">Beginning Balance</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                @php
                                    $beginningBalance = $data->where('bank_account_id', $bank->bank_account_id)->pluck('running_balance')->max();
                                @endphp
                                <td data-column="bank-month">
                                    {{ decimy($beginningBalance) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                @php
                                    $totalDeposits = $data->where('bank_account_id', $bank->bank_account_id)->pluck('deposits')->max();
                                @endphp
                                <td data-column="bank-month">
                                    {{ decimy($totalDeposits) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                @php
                                    $totalWithdrawals = $data->where('bank_account_id', $bank->bank_account_id)->pluck('withdrawals')->max();
                                @endphp
                                <td data-column="bank-month">
                                    {{ decimy($totalWithdrawals) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                @php
                                    $endingBalance = $data->where('bank_account_id', $bank->bank_account_id)->pluck('ending_balance')->max();
                                @endphp
                                <td data-column="bank-month">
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

{{-- @foreach($balancesPerMonth->groupBy('bank_account_id') as $bank => $balances)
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
              @foreach($balancesPerMonth->pluck('year')->unique() as $year)
              <th class="year-header" data-column="bank-date" colspan="12">{{ $year }}</th>
              @endforeach
            </tr>
            <tr>
              @foreach($balancesPerMonth->pluck('year')->unique() as $year)
              @for($month = 1; $month <= 12; $month++)
              <th data-column="bank-date">{{ date("M", mktime(0, 0, 0, $month, 1)) }}</th>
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
                  @foreach($balancesPerMonth->pluck('year')->unique() as $year)
                    @for($month = 1; $month <= 12; $month++)
                      <td data-column="bank-ending">
                        @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->count() > 0)
                          @php
                            $newDate = date("Y-m-d", strtotime("-1 month",strtotime($year . '-' . $month . '-01')));
                            // Get the last day of the new month
                            $lastDay = date("Y-m-t", strtotime($newDate));
                            $lastBalance = $ba->balances()->where('date','<=', $lastDay)->latest('date')->orderBy('id','desc')->first()?->balance;
                          @endphp
                          {{ decimy($ba->balances()->where('date','<=', $lastDay)->latest('date')->orderBy('id','desc')->first()?->balance) }}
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
                  @foreach($balancesPerMonth->pluck('year')->unique() as $year)
                    @for($month = 1; $month <= 12; $month++)
                      <td data-column="bank-ending">
                        @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->count() > 0)
                          @php
                            $lastBalance = $balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->unique('id')->sum('deposit');
                          @endphp
                          {{ decimy($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->unique('id')->sum('deposit')) }}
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
                  @foreach($balancesPerMonth->pluck('year')->unique() as $year)
                    @for($month = 1; $month <= 12; $month++)
                      <td data-column="bank-ending">
                        @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->count() > 0)
                          @php
                            $lastBalance = $balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->unique('id')->sum('withdrawal');
                          @endphp
                          {{ decimy($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->unique('id')->sum('withdrawal')) }}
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
                  @foreach($balancesPerMonth->pluck('year')->unique() as $year)
                    @for($month = 1; $month <= 12; $month++)
                      <td data-column="bank-ending">
                        @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->count() > 0)
                          @php
                            $newDate = date("Y-m-d", strtotime("-1 month",strtotime($year . '-' . $month . '-01')));
                            // Get the last day of the new month
                            $lastDay = date("Y-m-t", strtotime($newDate));
                            $balanceSum = $ba->balances()->where('date','<=', $lastDay)->latest('date')->orderBy('id','desc')->first()?->balance;
                            $balanceSum -= $balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->unique('id')->sum('withdrawal');
                            $balanceSum += $balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->unique('id')->sum('deposit');
                            $lastBalance = $balanceSum;
                          @endphp
                          {{ decimy($balanceSum) }}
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
@endforeach --}}

@foreach($bankAccounts as $ba)
  <div class="card pb-0 mb-3">
    <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
    <div class="card-body m-0">
      <div id="table-scroll" class="table-scroll">
        <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
          <thead>
            <tr>
              <th class="vheader-label text-bottom" rowspan="2">*Amounts in PHP</th>
              {{-- @foreach($balancesPerMonth->pluck('year')->unique() as $year)
              <th class="year-header" data-column="bank-date" colspan="12">{{ $year }}</th>
              @endforeach --}}
            </tr>
            <tr>
              @foreach ($dateRange as $month)
                <th class="latest" data-column="bank-date">{{ $month->copy()->endOfMonth()->format("M") }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
              <tr>
                  <th data-column="bank-account">Beginning Balance</th>
                  @foreach ($dateRange as $month)
                    @php
                      $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d');
                      $status = $beginBalances[$formattedMonthEnd][$ba->id]['status'];
                    @endphp
                    <td data-column="bank-ending">
                      <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                        {{ decimy($beginBalances[$formattedMonthEnd][$ba->id]['balance']) }}
                      </span>
                    </td>
                  @endforeach
              </tr>
              <tr>
                  <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
                  @foreach ($dateRange as $month)
                    @php
                      $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d');
                      $status = $depositBalances[$formattedMonthEnd][$ba->id]['status'];
                    @endphp
                    <td data-column="bank-ending">
                      <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                        {{ decimy($depositBalances[$formattedMonthEnd][$ba->id]['balance']) }}
                      </span>
                    </td>
                  @endforeach
              </tr>
              <tr>
                  <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
                  @foreach ($dateRange as $month)
                    @php
                      $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d');
                      $status = $withdrawalBalances[$formattedMonthEnd][$ba->id]['status'];
                    @endphp
                    <td data-column="bank-ending">
                      <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                        {{ decimy($withdrawalBalances[$formattedMonthEnd][$ba->id]['balance']) }}
                      </span>
                    </td>
                  @endforeach
              </tr>
              <tr>
                  <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
                  @foreach ($dateRange as $month)
                    @php
                      $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d');
                      $status = $monthBalances[$formattedMonthEnd][$ba->id]['status'];
                    @endphp
                    <td data-column="bank-ending">
                      <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                        {{ decimy($monthBalances[$formattedMonthEnd][$ba->id]['balance']) }}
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

