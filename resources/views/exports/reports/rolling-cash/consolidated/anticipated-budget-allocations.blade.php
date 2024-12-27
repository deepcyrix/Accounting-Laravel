<table>
  <thead>
    <tr>
      <th>Project/Client Name</th>
      <th>Payee</th>
      {{-- <th>Particulars</th> --}}
      <th>Desc/Purpose</th>
      <th>Approximate Date</th>
      <th>Outstanding Days</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
  @forelse($budgetAllocations as $ba)
  <tr>
    <td>{{ $ba->project?->name }}</td>
    <td>{{ $ba->payee?->entry }}</td>
    {{-- <td>
      <ul style="list-style-type: circle;">
      @foreach($ba->allocationItems as $ai)
        <li>{{ $ai->allocation_item }}</li>
      @endforeach
      </ul>
    </td> --}}
    <td>{{ $ba->purpose }}</td>
    <td>
      <span class="date">{{ date('M d, Y', strtotime($ba->approx_date)) }}</span>
    </td>
    <td>
      @if(isPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d')))
        <div>
          {{ daysPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due
        </div>
      @endif
    </td>
    <td>{{ $ba->total_amt }}</td>
  </tr>
  @empty
  <tr>
    <td colspan="6">No entries to show</td>
  </tr>
  @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5" style="text-align: right"><span>Total</span></td>
      <td colspan="2" class="ar-total ms-auto">{{ $budgetAllocations->sum('total_amt') }}</td>
    </tr>
  </tfoot>
</table>