<table id="main-table month-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
        @if($ba->latest_entry->status == 'running')
        <span class="text-yellow">*</span>
        @endif
      </th>
      @foreach($balancesPerMonth->pluck('year')->unique() as $year)
      @for($month = 1; $month <= 12; $month++)
      <td data-column="bank-ending">
        @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->count() > 0)
          @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->first()->status != 'confirmed')
              <span class="text-yellow">
                  {{ decimy($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->first()->balance) }}
              </span>
          @else
              {{ decimy($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->first()->balance) }}
          @endif
        @endif


        {{-- @if($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->count() > 0)
        {{ decimy($balances->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->first()->balance) }}
        @endif --}}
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
      @foreach($balancesPerMonth->pluck('year')->unique() as $year)
      @for($month = 1; $month <= 12; $month++)
      <td data-column="bank-ending">
        @php
          $totalMonth = decimy($balancesPerMonth->where('year', $year)->where('month_ending_date', date("Y-m-t", strtotime($year . '-' . $month . '-01')))->sum('balance'));
        @endphp
        {{ $totalMonth > 0? $totalMonth : '-' }}
      </td>
      @endfor
      @endforeach
    </tr>
  </tfoot>
</table>
