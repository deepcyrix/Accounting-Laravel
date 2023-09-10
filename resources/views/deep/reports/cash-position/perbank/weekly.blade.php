@foreach($balancesPerWeek->groupBy('bank_account_id') as $bank => $balances)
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
                        $timestamp = strtotime($year . 'W' . $week);
                        $date = date('Y-m-d', $timestamp);
                        $lastBalance = $ba->balances()->where('date','<', $date)->latest('date')->orderBy('id','desc')->first()->balance;
                      @endphp
                      {{ decimy($ba->balances()->where('date','<', $date)->latest('date')->orderBy('id','desc')->first()->balance) }}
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
                        $lastBalance = $balances->where('year', $year)->where('week', $week)->first()->balance;
                      @endphp
                      {{ decimy($balances->where('year', $year)->where('week', $week)->first()->balance) }}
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
@endforeach
