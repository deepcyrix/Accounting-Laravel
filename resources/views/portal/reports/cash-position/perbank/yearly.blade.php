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
                            @foreach ($perBankBalances->unique('year') as $balance)
                                <th data-column="bank-date">
                                    {{ $balance->year }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th data-column="bank-account">Beginning Balance</th>
                            @foreach ($perBankBalances->unique('year') as $balance)
                                @if ($ba->beginningEntry->year == $balance->year)
                                    <td data-column="bank-date">
                                        {{ decimy($ba->beginningEntry->balance) }}
                                    </td>
                                @else
                                    <td data-column="bank-date">
                                        {{ decimy($balance->running_balance) }}
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
                            @foreach ($perBankBalances->unique('year') as $balance)
                                <td data-column="bank-date">
                                    {{ decimy($balance->deposits) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
                            @foreach ($perBankBalances->unique('year') as $balance)
                                <td data-column="bank-date">
                                    {{ decimy($balance->withdrawals) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
                            @foreach ($perBankBalances->unique('year') as $balance)
                                <td data-column="bank-date">
                                    {{ decimy($balance->ending_balance) }}
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endforeach --}}

@foreach($balancesPerYear->groupBy('bank_account_id') as $bank => $balances)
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
                        @foreach($balancesPerYear->pluck('year')->unique() as $year)
                        <th class="year-header" data-column="bank-date">{{ $year }}</th>
                        @endforeach
                      </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th data-column="bank-account">Beginning Balance</th>
                            @php
                              $lastBalance = 0;
                            @endphp
                            @foreach($balancesPerYear->pluck('year')->unique() as $year)
                            <td data-column="bank-ending">
                              @php
                                $balance = $ba->balances()
                                            ->whereIn('date',generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->subYear(1)->startOfYear()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->subYear(1)->endOfYear()->toDateString()))
                                            ->latest('date')
                                            ->orderBy('id','desc')
                                            ->first()
                                            ?->balance;
                              @endphp
                              @if($balance)
                                <span class="">
                                  {{ decimy($balance) }}
                                </span>
                              @else
                                <span class="">
                                  {{ decimy(0) }}
                                </span>
                              @endif
                            </td>
                            @endforeach
                            {{-- @foreach ($perBankBalances->unique('year') as $balance)
                                @if ($ba->beginningEntry->year == $balance->year)
                                    <td data-column="bank-date">
                                        {{ decimy($ba->beginningEntry->balance) }}
                                    </td>
                                @else
                                    <td data-column="bank-date">
                                        {{ decimy($balance->running_balance) }}
                                    </td>
                                @endif
                            @endforeach --}}
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
                            @php
                              $lastBalance = 0;
                            @endphp
                            @foreach($balancesPerYear->pluck('year')->unique() as $year)
                            <td data-column="bank-ending">
                              @php
                                $balance = $balances
                                            ->whereIn('date',generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->startOfYear()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->endOfYear()->toDateString()))
                                            // ->latest('date')
                                            // ->orderBy('id','desc')
                                            ->unique('id')
                                            ->sum('deposit');
                                $lastBalance = $balance;
                              @endphp
                              @if($balance)
                                <span class="">
                                  {{ decimy($balance) }}
                                </span>
                              @else
                                <span class="">
                                  {{ decimy(0) }}
                                </span>
                              @endif
                            </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
                            @php
                              $lastBalance = 0;
                            @endphp
                            @foreach($balancesPerYear->pluck('year')->unique() as $year)
                            <td data-column="bank-ending">
                              @php
                                $balance = $balances
                                            ->whereIn('date',generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->startOfYear()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->endOfYear()->toDateString()))
                                            // ->latest('date')
                                            // ->orderBy('id','desc')
                                            ->unique('id')
                                            ->sum('withdrawal');
                                $lastBalance = $balance;
                              @endphp
                              @if($balance)
                                <span class="">
                                  {{ decimy($balance) }}
                                </span>
                              @else
                                <span class="">
                                  {{ decimy(0) }}
                                </span>
                              @endif
                            </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
                            @php
                              $lastBalance = 0;
                            @endphp
                            @foreach($balancesPerYear->pluck('year')->unique() as $year)
                            <td data-column="bank-ending">
                              @php
                                $balance = $ba->balances()
                                            ->whereIn('date',generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->startOfYear()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->endOfYear()->toDateString()))
                                            ->latest('date')
                                            ->orderBy('id','asc')
                                            ->first()
                                            ?->balance;
                              @endphp
                              @if($balance)
                                <span class="">
                                  {{ decimy($balance) }}
                                </span>
                              @else
                                <span class="">
                                  {{ decimy(0) }}
                                </span>
                              @endif
                            </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endforeach

