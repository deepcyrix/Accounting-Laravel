<table id="main-table quarter-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
        @if($ba->latest_entry->status != 'confirmed')
        <span class="text-yellow">*</span>
        @endif
      </th>
      @foreach($balancesPerQuarter->pluck('year')->unique() as $year)
      @for($quarter = 1; $quarter <= 4; $quarter++)
      <td data-column="bank-ending">
        @if($balances->where('year', $year)->where('quarter', $quarter)->count() > 0)
        {{ decimy($balances->where('year', $year)->where('quarter', $quarter)->first()->balance) }}
        @endif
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
      @for($quarter = 1; $quarter <= 4; $quarter++)
      <td data-column="bank-ending">
        {{ decimy($balancesPerQuarter->where('year', $year)->where('quarter', $quarter)->sum('balance')) }}
      </td>
      @endfor
      @endforeach
    </tr>
  </tfoot>
</table>
