<table id="main-table month-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
          @foreach($weeks as $week)
            <th data-column="bank-date">{{ date('M-d', strtotime($year . '-W' . str_pad($week, 2, '0', STR_PAD_LEFT) . '-5')) }}</th>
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
          @if($ba->latest_entry->status != 'confirmed')
            <span class="text-yellow">*</span>
          @endif
        </th>
        @foreach($balancesPerWeek->pluck('year')->unique() as $year)
          @php
            $weeks = $balancesPerWeek->where('year', $year)->pluck('week')->unique();
          @endphp
          @if(count($weeks) > 0)
            @foreach($weeks as $week)
              <td data-column="bank-ending">
                @if($balances->where('year', $year)->where('week', $week)->count() > 0)
                  {{ decimy($balances->where('year', $year)->where('week', $week)->first()->balance) }}
                @endif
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
        @endphp
        @if(count($weeks) > 0)
          @foreach($weeks as $week)
            <td data-column="bank-ending">
              @php
                $totalWeek = decimy($balancesPerWeek->where('year', $year)->where('week', $week)->sum('balance'));
              @endphp
              {{ $totalWeek > 0? $totalWeek : '-' }}
            </td>
          @endforeach
        @endif
      @endforeach
    </tr>
  </tfoot>
</table>
