{{-- <table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label">*Amounts in PHP</th>
      @foreach($balancesPerDay->pluck('date')->unique() as $date)
      @if(!$loop->last)
      <th data-column="bank-date">
        {{ date("M d", strtotime($date)) }}
      </th>
      @else
      <th class="latest" data-column="bank-date">{{ date("M d", strtotime($date)) }}
      </th>
      @endif
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach($balancesPerDay->groupBy('bank_account_id') as $bankAccountId => $balances)
    @php
    $ba = App\Models\Banking\BankAccount::find($bankAccountId);
    @endphp
    @if($ba->is_active)
    <tr>
      <th data-column="bank-account">
        <a href="/portal/banking/bank-transactions?bank_account_id={{ vaultin($ba->id) }}">{{ $ba->bank_filter }}</a>
        @if($ba->balances()->latest('date')->orderBy('id','desc')->first()->status != 'confirmed')
        <span class="text-yellow">*</span>
        @endif
      </th>
      @foreach($balancesPerDay->pluck('date')->unique() as $date)
        <td data-column="bank-ending">
        @if($balances->where('date', $date)->count() > 0)
          @php
            $lastBalance = $balances->where('date', $date)->first()->balance;
          @endphp
          @if($ba->balances()->where('date',$date)->latest('date')->orderBy('id','desc')->first()->status != 'confirmed')
            <span class="text-yellow">
              {{ decimy($ba->balances()->where('date',$date)->latest('date')->orderBy('date','desc')->orderBy('id','desc')->first()->balance) }}
            </span>
          @else
            {{ decimy($ba->balances()->where('date',$date)->latest('date')->orderBy('date','desc')->orderBy('id','desc')->first()->balance) }}
          @endif
        @else
            {{ decimy($lastBalance) }}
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
      @foreach($balancesPerDay->pluck('date')->unique() as $date)
        @php
          $balanceSum = 0;
          foreach (App\Models\Banking\BankAccount::organizationWide()->get() as $account){
            $balanceSum += $account->balances()
                              ->where('date','<=', $date)
                              ->latest('date')
                              ->first()
                              ->balance;
          }
        @endphp
      <td data-column="bank-ending">
        {{ decimy($balanceSum) }}
      </td>
      @endforeach
    </tr>
  </tfoot>
</table> --}}


<table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label">*Amounts in PHP</th>
      {{-- <th class="latest" data-column="bank-date">{{ date("M d", strtotime($date)) }}</th> --}}
      <!-- Add headers for each day -->
      @foreach ($dateRange as $day)
        <th class="latest" data-column="bank-date">{{ date("M d", strtotime($day)) }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($bankAccounts as $ba)
      @if ($ba->is_active)
        <tr>
          <th data-column="bank-account">
            <a href="/portal/banking/bank-transactions?bank_account_id={{ vaultin($ba->id) }}">{{ $ba->bank_filter }}</a>
            @if($ba->balances()->latest('date')->orderBy('id','desc')->first()->status != 'confirmed')
              <span class="text-yellow">*</span>
            @endif
          </th>
          
          {{-- <td data-column="bank-ending">1000</td> --}}
          
          <!-- Loop through each day to display balances -->
          {{-- @foreach ($dateRange as $day)
            <td data-column="bank-ending">
              @php
                $formattedDay = $day->format('Y-m-d');
                //dd($ba->balances->where('date', $formattedDay),$day);
              @endphp
              @if ($ba->balances->where('date', $formattedDay)->count() > 0)
                <span class="{{ 
                  $ba->balances->where('date', $formattedDay)
                              ->sortBy('status')
                              ->first(function ($balance) {
                                  return in_array($balance->status, ['confirmed', 'beginning']);
                              }) 
                              ? '' 
                              : 'text-yellow' 
                }}">
                  {{ decimy($ba->balances->where('date', $formattedDay)->sortBy('status')->first()->balance) ?? '-' }}
                </span>
              @else
                {{ decimy(0) }}
              @endif
            </td>
          @endforeach --}}
          @foreach ($dateRange as $day)
            @php
              $formattedDay = $day->format('Y-m-d');
              //dd($dayBalances[$formattedDay][$ba->id],$formattedDay);
              $status = $dayBalances[$formattedDay][$ba->id]['status'];
            @endphp
            <td data-column="bank-ending">
              <span class="{{ ($status === 'confirmed' || $status === 'beginning' || $status === null) ? '' : 'text-yellow'}}">
                {{ decimy($dayBalances[$formattedDay][$ba->id]['balance']) }}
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
      {{-- <td data-column="bank-ending">5000</td> --}}
      <!-- Loop through each day to display total balances -->
      @foreach ($dateRange as $day)
          @php
              $formattedDay = $day->format('Y-m-d');
          @endphp
          <td data-column="bank-ending">
              {{ decimy($totalBalances[$formattedDay]) ?? '-' }}
          </td>
      @endforeach
    </tr>
  </tfoot>
</table>
