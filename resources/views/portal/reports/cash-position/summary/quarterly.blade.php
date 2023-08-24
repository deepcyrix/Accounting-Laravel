{{-- <table id="main-table quarter-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
    @foreach($balancesPerQuarter->groupBy('bank_account_id') as $bankAccountId => $balances)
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
      @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
      @for($quarter = 1; $quarter <= 4; $quarter++)
      <td data-column="bank-ending">
        @if($balances->where('year', $year)->where('quarter', $quarter)->count() > 0)
          @php
            $lastBalance = $balances->where('year', $year)->where('quarter', $quarter)->first()->balance;
            $lastStatus = $balances->where('year',$year)->where('quarter', $quarter)->first()->status;
          @endphp
          @if($balances->where('year',$year)->where('quarter', $quarter)->first()->status != 'confirmed')
            <span class="text-yellow">
              {{ decimy($balances->where('year', $year)->where('quarter', $quarter)->first()->balance) }}
            </span>
          @else
            {{ decimy($balances->where('year', $year)->where('quarter', $quarter)->first()->balance) }}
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
      @endfor
      @endforeach
    </tr>
    @endif
    @endforeach
  </tbody>
  <tfoot>
    <tr class="fw-bold">
      <th class="vheader-label">Total</th>
      @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
      {{-- {{ $balancesPerQuarter}} --}}
      {{-- @for($quarter = 1; $quarter <= 4; $quarter++)
        @php
          $balanceSum = 0;
          foreach (App\Models\Banking\BankAccount::organizationWide()->get() as $account){
            //$account->balances()->where('date','<=', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->latest('date')
            $month = ($quarter - 1) * 3 + 3;// Calculate the last month of the quarter
            $balanceSum += $account->balances()
                                  ->where('date','<=', date("Y-m-t", strtotime($year . '-' . $month . '-01')))
                                  //->whereIn('date', generateDateRange(\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-' . $month . '-01')))->startOfQuarter()->toDateString(),\Carbon\Carbon::parse(date('Y-m-t',strtotime($year . '-' . $month . '-01')))->endOfQuarter()->toDateString()))
                                  ->latest('date')
                                  ->first()
                                  ?->balance;
          }
        @endphp
      <td data-column="bank-ending">
        {{-- {{ decimy($balancesPerQuarter->where('year', $year)->where('quarter', $quarter)->sum('balance')) }} --}}
        {{-- {{ decimy($balanceSum) }}
      </td>
      @endfor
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
      @foreach ($dateRange as $quarter)
        @php
          $q = $quarter->copy()->endOfQuarter()->quarter;
        @endphp
        <th class="latest" data-column="bank-date">{{ 'Q'.$q }}</th>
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
          
          {{-- @foreach ($dateRange as $quarter)
            <td data-column="bank-ending">
              @php
                $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d');
                $latestBalance = $ba->balances->where('date', '=', $formattedQuarterEnd)->first();
                $quarterlyBalance = $latestBalance ? $latestBalance->balance : 0;
              @endphp
              {{ decimy($quarterlyBalance) ?? '-' }}
            </td>
          @endforeach --}}

          @foreach ($dateRange as $quarter)
            @php
              $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d');
              $status = $quarterBalances[$formattedQuarterEnd][$ba->id]['status'];
            @endphp
            <td data-column="bank-ending">
              <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                {{ decimy($quarterBalances[$formattedQuarterEnd][$ba->id]['balance']) }}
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
      @foreach ($dateRange as $quarter)
        <td data-column="bank-ending">
          @php
            $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d');
          @endphp
          {{ decimy($totalBalances[$formattedQuarterEnd]) ?? '-' }}
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>

