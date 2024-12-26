<table>
  <thead>
    <tr>
      {{-- <th>Customer</th> --}}
      <th>INV#</th>
      <th>Desc/Purpose</th>
      <th>Category</th>
      <th>Collection Due Date</th>
      <th>Outstanding Days</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
  @forelse($invoices as $invoice)
    <tr>
      {{-- <td>{{ $invoice->customer?->entry }}</td> --}}
      <td>
        {{ $invoice->code }}
      </td>
      <td>{{ $invoice->invoiceItems->first()?->description }}</td>
      <td>{{ ucfirst($invoice->category) }}</td>
      <td>
        <span>{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
      </td>
      <td>
        @if(isPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')))
          <div>{{ daysPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</div>
        @endif
      </td>
      <td>{{ $invoice->total - $invoice->ptd - $invoice->ewt }}</td>
    </tr>
    @empty
    <tr>
      <td colspan="6">No entries to show</td>
    </tr>
  @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="4"><span>Total </span></td>
      @php
        $actual_collected = $invoices->flatMap(function ($invoice){
          return $invoice->histories->pluck('amount');
        })->sum();
        $ewt = $invoices->sum('ewt');
        $totalInvoice = $invoices->sum('total') - ($actual_collected + $ewt)
      @endphp
      <td colspan="2" >{{ $totalInvoice }}</td>
    </tr>
  </tfoot>
</table>