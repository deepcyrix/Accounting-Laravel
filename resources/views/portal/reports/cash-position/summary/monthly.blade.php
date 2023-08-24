{{-- <table id="main-table month-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
    @foreach($balancesPerMonth->groupBy('bank_account_id') as $bankAccountId => $balances)
    @php
    $ba = App\Models\Banking\BankAccount::find($bankAccountId);
    @endphp
    @if($ba->is_active)
    <tr>
      <th data-column="bank-account"><a href="/portal/banking/bank-transactions?bank_account_id={{ vaultin($ba->id) }}">
        {{ $ba->bank_filter }}</a>
        @if($ba->balances()->latest('date')->orderBy('id','desc')->first()->status != 'confirmed')
        <span class="text-yellow">*</span>
        @endif
      </th>
      @php
        $lastBalance = 0;
        $lastStatus = 'confirmed';
      @endphp
      @foreach($balancesPerMonth->pluck('year')->unique() as $year)
      @for($month = 1; $month <= 12; $month++)
      <td data-column="bank-ending">
        @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->count() > 0)
          @php
            $lastBalance = $balances->where('year', $year)->where('date','<=', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->sortByDesc('date')->first()->balance;
            $lastStatus = $balances->where('year', $year)->where('date','<=', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->sortByDesc('date')->first()->status;
          @endphp
          @if($balances->where('year', $year)->where('date','<=', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->sortByDesc('date')->first()->status != 'confirmed')
              <span class="text-yellow">
                {{ decimy($balances->where('year', $year)->where('date','<=', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->sortByDesc('date')->first()->balance) }}
              </span>
          @else
              {{ decimy($balances->where('year', $year)->where('date','<=', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->sortByDesc('date')->first()->balance) }}
          @endif
        @else
          @if($lastStatus != 'confirmed')
          <span class="text-yellow">
            {{ decimy($lastBalance) }}
          </span>
          @else
          {{ decimy($lastBalance) }}
          @endif
          {{-- {{ decimy(0) }} --}}
        {{-- @endif


        {{-- @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->count() > 0)
        {{ decimy($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->first()->balance) }}
        @endif --}}
      {{-- </td>
      @endfor
      @endforeach
    </tr>
    @endif
    @endforeach
  </tbody>
  <tfoot>
    <tr class="fw-bold">
      <th class="vheader-label">Total</th>
      @foreach($balancesPerMonth->pluck('year')->unique() as $year)
      @for($month = 1; $month <= 12; $month++)
      {{-- @if($balancesPerMonth->where('year', $year)->whereIn('month_ending_date', generateDateRange(date("Y-m-t", strtotime($year . '-' . $month . '-01')),strtotime("+1 month",date("Y-m-t", strtotime($year . '-' . $month . '-01')))))) --}}
      {{-- <td data-column="bank-ending">
        @php
          $balanceSum = 0;
          foreach (App\Models\Banking\BankAccount::organizationWide()->get() as $account){
            $balanceSum += $account->balances()
                          //->whereIn('date', generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-' . $month . '-01')))->startOfMonth()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-' . $month . '-01')))->endOfMonth()->toDateString()))
                          ->where('date', '<=',date('Y-m-t', strtotime($year . '-' . $month . '-01')))
                          ->latest('date')
                          ->first()
                          ?->balance;
            //$balanceSum += $account->balances()->where('date', '<=',date('Y-m-t', strtotime($year . '-' . $month . '-01')))->latest('date')->first()->balance;
          }
          
        @endphp
        {{-- @php
          $totalMonth = decimy($balancesPerMonth->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->sum('balance'));
        @endphp --}}
        {{-- {{ $balanceSum > 0? decimy($balanceSum) : decimy(0) }}
      </td>
      {{-- @endif --}}
      {{-- @endfor
      @endforeach
    </tr>
  </tfoot>
</table> --}}

<table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label" rowspan="2">*Amounts in PHP</th>
      @foreach ($uniqueYears as $year)
        <th colspan="{{ $yearCounts[$year] }}" class="text-center">{{ $year }}</th>
      @endforeach
    </tr>
    <tr>
      @foreach ($dateRange as $month)
        <th class="latest" data-column="bank-date">{{ $month->copy()->endOfMonth()->format("M") }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($bankAccounts as $ba)
      @if ($ba->is_active)
        <tr>
          <th data-column="bank-account">
            <a href="/portal/banking/bank-transactions?bank_account_id={{ vaultin($ba->id) }}">{{ $ba->bank_filter }}</a>
            @if ($ba->balances()->latest('date')->orderBy('id', 'desc')->first()->status != 'confirmed')
              <span class="text-yellow">*</span>
            @endif
          </th>
          
          {{-- @foreach ($dateRange as $month)
            <td data-column="bank-ending">
              @php
                $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d');
                $latestBalance = $ba->balances->where('date', '=', $formattedMonthEnd)->first();
                //$latestBalance = $ba->balances->whereBetween('date', [$formattedMonthStart->format('Y-m-d'),$formattedMonthEnd->format('Y-m-d')])->first();
                
                // if (!isset($previousMonthBalance[$ba->id])) {
                //     $previousMonthBalance[$ba->id] = $latestBalance ? $latestBalance->balance : 0;
                // }
                // $monthlyBalance = $latestBalance ? $latestBalance->balance : $previousMonthBalance[$ba->id];
                $monthlyBalance = $latestBalance ? $latestBalance->balance : 0;
                //$previousMonthBalance[$ba->id] = $monthlyBalance;
              @endphp
              {{ decimy($monthlyBalance) ?? '-' }}
            </td>
          @endforeach --}}

          @foreach ($dateRange as $month)
            @php
              $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d');
              $status = $monthBalances[$formattedMonthEnd][$ba->id]['status'];
              //dd(($status === 'confirmed' || $status === 'beginning'),$monthBalances[$formattedMonthEnd]);
            @endphp
            <td data-column="bank-ending">
              <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                {{ decimy($monthBalances[$formattedMonthEnd][$ba->id]['balance']) }}
              </span>
            </td>
          @endforeach
          
        </tr>
      @endif
    @endforeach
  </tbody>
  <tfoot>
    <tr class="fw-bold">
      <th class="vheader-label">Total</th>
      @foreach ($dateRange as $month)
        <td data-column="bank-ending">
          @php
            $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d');
          @endphp
          {{ decimy($totalBalances[$formattedMonthEnd]) ?? '-' }}
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>
