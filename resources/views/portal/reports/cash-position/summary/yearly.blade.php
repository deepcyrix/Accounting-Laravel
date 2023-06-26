<table id="main-table year-view" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
        @if($ba->latest_entry->status != 'confirmed')
        <span class="text-yellow">*</span>
        @endif
      </th>
      @foreach($balancesPerYear->pluck('year')->unique() as $year)
      <td data-column="bank-ending">
        @if($balances->where('year', $year)->count() > 0)
        {{ decimy($balances->where('year', $year)->first()->balance) }}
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
        {{ decimy($balancesPerYear->where('year', $year)->sum('balance')) }}
      </td>
      @endforeach
    </tr>
  </tfoot>
</table>
