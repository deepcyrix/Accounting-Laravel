<table>
  <thead>
    <tr>
      {{-- <th>Payee</th> --}}
      <th>Particulars</th>
      <th>Desc/Purpose</th>
      <th>Approximate Date</th>
      <th>Outstanding Days</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
  @forelse($budgetAllocations as $ba)
  <tr>
    {{-- <td>{{ $ba->payee?->entry }}</td> --}}
    <td>
      <ul>
      @foreach($ba->allocationItems as $ai)
        <li>{{ $ai->allocation_item }}</li>
      @endforeach
      </ul>
    </td>
    <td>{{ $ba->purpose }}</td>
    <td>
      <span>{{ date('M d, Y', strtotime($ba->approx_date)) }}</span>
    </td>
    <td>
      @if(isPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d')))
        <div>{{ daysPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</div>
      @endif
    </td>
    <td>{{ $ba->total_amt }}</td>
  </tr>
  @empty
  <tr>
    <td colspan="4">No entries to show</td>
  </tr>
  @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="3" style="text-align: right"><span>Total</span></td>
      <td colspan="2" >{{ $budgetAllocations->sum('total_amt') }}</td>
    </tr>
  </tfoot>
</table>