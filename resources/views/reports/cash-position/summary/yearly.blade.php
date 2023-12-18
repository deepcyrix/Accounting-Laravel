{{-- <table id="main-table year-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label text-bottom" rowspan="2">*Amounts in PHP</th>
      @foreach($balancesPerYear->pluck('year')->unique() as $year)
      <th class="year-header" data-column="bank-date">{{ $year }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach($balancesPerYear->groupBy('bank_account_id') as $bankAccountId => $balances)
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
      @foreach($balancesPerYear->pluck('year')->unique() as $year)
      <td data-column="bank-ending">
        @if($balances->where('year', $year)->count() > 0)

          @if ($balances->where('year',$year)->first()->status != 'confirmed')
            <span class="text-yellow">
              {{ numReport($balances->where('year', $year)->first()->balance) }}
            </span>
          @else
            {{ numReport($balances->where('year', $year)->first()->balance) }}
          @endif

        @endif
      </td>
      @endforeach
    </tr>
    @endif
    @endforeach
  </tbody>
  <tfoot>
    <tr class="fw-bold">
      <th class="vheader-label">Total</th>
      @foreach($balancesPerYear->pluck('year')->unique() as $year)
      <td data-column="bank-ending">
        @php
          $balanceSum = 0;
          foreach (App\Models\Banking\BankAccount::organizationWide()->get() as $account){
            $balanceSum += $account->balances()
                                  ->whereIn('date',generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->startOfYear()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-01-01')))->endOfYear()->toDateString()))
                                  ->latest('date')
                                  ->first()
                                  ?->balance;
          }
        @endphp
        {{-- {{ numReport($balancesPerYear->where('year', $year)->sum('balance')) }} --}}
        {{-- {{ numReport($balanceSum) }}
      </td>
      @endforeach
    </tr>
  </tfoot>
</table> --}}
<div class="text-center none" id="loader" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label">*Amounts in PHP</th>
      @foreach ($dateRange as $year)
        <th class="latest" data-column="bank-date">{{ $year->copy()->endOfYear()->format("Y") }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($bankAccounts as $ba)
      @if ($ba->is_active)
        <tr>
          <th data-column="bank-account">
            <a href="/portal/banking/bank-transactions?bank_account_id={{ vaultin($ba->id) }}">{{ $ba->bank_filter }}</a>
            @if($ba->latestEntry->status != 'confirmed')
              <span class="text-yellow">*</span>
            @endif
          </th>

          {{-- @foreach ($dateRange as $year)
            <td data-column="bank-ending">
              @php
                $formattedYearEnd = $year->copy()->endOfYear()->format('Y-m-d');
                $latestBalance = $ba->balances->where('date', '<=', $formattedYearEnd)->first();
                $yearlyBalance = $latestBalance ? $latestBalance->balance : 0;
              @endphp
              {{ numReport($yearlyBalance) ?? '-' }}
            </td>
          @endforeach --}}

          @foreach ($dateRange as $year)
            @php
              $formattedYearEnd = $year->copy()->endOfYear()->format('Y-m-d');
              $status = $yearBalances[$formattedYearEnd][$ba->id]['status'];
            @endphp
            <td data-column="bank-ending">
              <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                {{ numReport($yearBalances[$formattedYearEnd][$ba->id]['balance']) }}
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
      @foreach ($dateRange as $year)
        <td data-column="bank-ending">
          @php
            $formattedYearEnd = $year->copy()->endOfYear()->format('Y-m-d');
          @endphp
          {{ numReport($totalBalances[$formattedYearEnd]) ?? '-' }}
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>
