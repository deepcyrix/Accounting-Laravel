{{-- <table id="main-table month-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
            <th data-column="bank-date">{{ date('M-d', strtotime($year . '-W' . str_pad($week, 2, '0', STR_PAD_LEFT) . '-7')) }}</th>
          @endforeach
        @endif
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach($balancesPerWeek->groupBy('bank_account_id') as $bankAccountId => $balances)
      @php
        $ba = App\Models\Banking\BankAccount::find($bankAccountId);
      @endphp
      @if($ba->is_active)
      <tr>
        <th data-column="bank-account"><a href="/portal/banking/bank-transactions?bank_account_id={{ vaultin($ba->id) }}">{{ $ba->bank_filter }}</a>
          @if($ba->balances()->latest('date')->orderBy('id','desc')->first()->status != 'confirmed')
            <span class="text-yellow">*</span>
          @endif
        </th>
        @php
          $lastBalance = 0;
          $lastStatus = 'confirmed';
        @endphp
        @foreach($balancesPerWeek->pluck('year')->unique() as $year)
          @php
            $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
          @endphp
          @if(count($weeks) > 0)
            @foreach($weeks->sort() as $week)
              @php
                $timestamp = strtotime($year . 'W' . sprintf('%02d', $week));
                $date = date('Y-m-d', $timestamp);
              @endphp
              <td data-column="bank-ending">
                @if($balances->where('year', $year)->where('week', $week)->count() > 0)
                  @php
                    $lastBalance = $balances->where('year', $year)->where('week', $week)->first()->balance;
                  @endphp
                  @if($balances->where('year', $year)->where('week', $week)->first()->status != 'confirmed')
                    <span class="text-yellow">
                      {{ decimy($balances->where('year', $year)->where('week', $week)->first()->balance) }}
                    </span>
                  @else
                    {{ decimy($ba->balances()->where('date','<=', \Carbon\Carbon::parse($date)->endOfWeek()->toDateString())->latest('date')->first()->balance) }}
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
              </td>
            @endforeach
          @endif
        @endforeach
      </tr>
      @endif
    @endforeach
  </tbody>
  <tfoot>
    <tr class="fw-bold">
      <th class="vheader-label">Total</th>
      @foreach($balancesPerWeek->pluck('year')->unique() as $year)
        @php
          $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
          //dd($weeks);
        @endphp
        @if(count($weeks) > 0)
          {{-- @php
            dd($weeks,$weeks->sort());
          @endphp --}}
          {{-- @foreach($weeks->sort() as $week)
            <td data-column="bank-ending">
              @php
                $balanceSum = 0;
                $timestamp = strtotime($year . 'W' . sprintf('%02d', $week));
                $date = date('Y-m-d', $timestamp);
                foreach (App\Models\Banking\BankAccount::organizationWide()->get() as $account){
                  $balanceSum += $account->balances()
                                    //->whereIn('date', generateDateRange(\Carbon\Carbon::parse($date)->startOfWeek()->toDateString(), \Carbon\Carbon::parse($date)->endOfWeek()->toDateString()))
                                    ->where('date','<=',\Carbon\Carbon::parse($date)->endOfWeek()->toDateString())
                                    ->latest('date')
                                    ->first()
                                    ->balance;
                }
                
              @endphp
              {{-- @php
                $totalWeek = decimy($balancesPerWeek->where('year', $year)->where('week', $week)->sum('balance'));
              @endphp --}}
              {{-- {{ $balanceSum > 0? decimy($balanceSum) : decimy(0) }}
            </td>
          @endforeach
        @endif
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
      @foreach ($dateRange as $week)
        <th class="latest" data-column="bank-date">{{ $week->copy()->endOfWeek()->format("M d") }}</th>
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
          
          {{-- @foreach ($dateRange as $week)
            <td data-column="bank-ending">
              @php
                $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d');
                $latestBalance = $ba->balances->where('date', '=', $formattedWeekEnd)->first();
              @endphp
              {{ decimy($latestBalance ? $latestBalance->balance : null) ?? '-' }}
            </td>
          @endforeach --}}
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
      @endif
    @endforeach
  </tbody>
  <tfoot>
    <tr class="fw-bold">
      <th class="vheader-label">Total</th>
      @foreach ($dateRange as $week)
        <td data-column="bank-ending">
          @php
            $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d');
          @endphp
          {{ decimy($totalBalances[$formattedWeekEnd]) ?? '-' }}
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>
