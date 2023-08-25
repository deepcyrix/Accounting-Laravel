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
            @foreach ($perBankBalances->groupBy('end_of_week') as $week => $data)
              <th data-column="bank-date">
                {{ date('M d', strtotime($week)) }}
              </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @foreach ($perBankBalances->groupBy('end_of_week') as $week => $data)
              @php
                $firstBalance = $data->where('end_of_week', $week)->sortBy('date')->first();
              @endphp
              <td data-column="bank-date">
                {{ decimy($firstBalance->running_balance) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($perBankBalances->groupBy('end_of_week') as $week => $data)
              <td data-column="bank-date">
                {{ decimy($data->pluck('deposits')->sum()) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($perBankBalances->groupBy('end_of_week') as $week => $data)
              <td data-column="bank-date">
                {{ decimy($data->pluck('withdrawals')->sum()) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @foreach ($perBankBalances->groupBy('end_of_week') as $week => $data)
              @php
                $lastBalance = $data->where('end_of_week', $week)->sortBy('date')->last();
              @endphp
              <td data-column="bank-date">
                {{ decimy($lastBalance->ending_balance) }}
              </td>
            @endforeach
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endforeach --}}

{{-- @foreach($balancesPerWeek->groupBy('bank_account_id') as $bank => $balances)
<div class="card pb-0 mb-3">
  @php
    // dd($bank->balances);
    $ba = App\Models\Banking\BankAccount::find($bank);
  @endphp
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th class="vheader-label text-bottom" rowspan="2">*Amounts in PHP</th>
            @foreach($balancesPerWeek->pluck('year')->unique() as $year)
              @php
                $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
              @endphp
              @if(count($weeks) > 0)
                <th class="year-header" data-column="bank-date" colspan="{{ count($weeks) }}">{{ $year }}</th>
              @endif
            @endforeach
          </tr>
          <tr>
            @foreach($balancesPerWeek->pluck('year')->unique() as $year)
              @php
                $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
              @endphp
              @if(count($weeks) > 0)
                @foreach($weeks->sort() as $week)
                  <th data-column="bank-date">{{ date('M-d', strtotime($year . '-W' . str_pad($week, 2, '0', STR_PAD_LEFT) . '-5')) }}</th>
                @endforeach
              @endif
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @php
              $lastBalance = 0;
            @endphp
            @foreach($balancesPerWeek->pluck('year')->unique() as $year)
              @php
                $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
              @endphp
              @if(count($weeks) > 0)
                @foreach($weeks->sort() as $week)
                  <td data-column="bank-ending">
                    @if($balances->where('year', $year)->where('week', $week)->count() > 0)
                      @php
                        $timestamp = strtotime($year . 'W' . sprintf('%02d', $week));
                        $date = date('Y-m-d', $timestamp);
                        $lastBalance = $ba->balances()->where('date','<', $date)->latest('date')->orderBy('id','desc')->first()?->balance;
                      @endphp
                      {{ decimy($ba->balances()->where('date','<', $date)->latest('date')->orderBy('id','desc')->first()?->balance) }}
                    @else
                      {{ decimy($lastBalance) }}
                    @endif
                  </td>
                @endforeach
              @else
                {{ decimy(0) }}
              @endif
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
              @php
                $lastBalance = 0;
              @endphp
              @foreach($balancesPerWeek->pluck('year')->unique() as $year)
                @php
                  $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
                @endphp
                @if(count($weeks) > 0)
                  @foreach($weeks->sort() as $week)
                    <td data-column="bank-ending">
                      @if($balances->where('year', $year)->where('week', $week)->count() > 0)
                        @php
                          $lastBalance = $balances->where('year', $year)->where('week', $week)->unique()->sum('deposit');        
                        @endphp
                        {{ decimy($balances->where('year', $year)->where('week', $week)->unique()->sum('deposit')) }}
                      @else
                        {{ decimy($lastBalance) }}
                      @endif
                    </td>
                  @endforeach
                @else
                  {{ $decimy(0) }}
                @endif
              @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
              @php
                $lastBalance = 0;
              @endphp
              @foreach($balancesPerWeek->pluck('year')->unique() as $year)
                @php
                  $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
                @endphp
                @if(count($weeks) > 0)
                  @foreach($weeks->sort() as $week)
                    <td data-column="bank-ending">
                      @if($balances->where('year', $year)->where('week', $week)->count() > 0)
                        @php
                          $lastBalance = $balances->where('year', $year)->where('week', $week)->unique()->sum('withdrawal');
                        @endphp
                        {{ decimy($balances->where('year', $year)->where('week', $week)->unique()->sum('withdrawal')) }}
                      @else
                        {{ decimy($lastBalance) }}
                      @endif
                    </td>
                  @endforeach
                @else
                  {{ $decimy(0) }}
                @endif
              @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @php
              $lastBalance = 0;
            @endphp
            @foreach($balancesPerWeek->pluck('year')->unique() as $year)
              @php
                $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
              @endphp
              @if(count($weeks) > 0)
                @foreach($weeks->sort() as $week)
                  <td data-column="bank-ending">
                    @if($balances->where('year', $year)->where('week', $week)->count() > 0)
                      @php
                        $lastBalance = $balances->where('year', $year)->where('week', $week)->first()?->balance;
                      @endphp
                      {{ decimy($balances->where('year', $year)->where('week', $week)->first()?->balance) }}
                    @else
                      {{ decimy($lastBalance) }}
                    @endif
                  </td>
                @endforeach
              @else
                {{ $decimy(0) }}
              @endif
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
            {{-- <th class="year-header" data-column="bank-date" colspan="{{ count($weeks) }}">{{ $year }}</th> --}}
          </tr>
          <tr>
            @foreach ($dateRange as $week)
              <th class="latest" data-column="bank-date">{{ $week->copy()->endOfWeek()->format("M d") }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @foreach ($dateRange as $week)
              @php
                $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d');
                $status = $beginBalances[$formattedWeekEnd][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ decimy($beginBalances[$formattedWeekEnd][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($dateRange as $week)
              @php
                $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d');
                $status = $depositBalances[$formattedWeekEnd][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ decimy($depositBalances[$formattedWeekEnd][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($dateRange as $week)
              @php
                $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d');
                $status = $withdrawalBalances[$formattedWeekEnd][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ decimy($withdrawalBalances[$formattedWeekEnd][$ba->id]['balance']) }}
                </span>
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @foreach ($dateRange as $week)
              @php
                $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d');
                $status = $weekBalances[$formattedWeekEnd][$ba->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                  {{ decimy($weekBalances[$formattedWeekEnd][$ba->id]['balance']) }}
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
