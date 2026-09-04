<table>
  <thead>
    <tr>
      <th>Project/Client Name</th>
      <th>Customer</th>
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
      <td>{{ $invoice->project?->name }}</td>
      <td>{{ $invoice->customer?->entry }}</td>
      <td>{{ $invoice->code }}</td>
      <td>{{ $invoice->invoiceItems->first()?->description }}</td>
      <td>{{ kebabToWords($invoice->category) }}</td>
      <td>
        <span>{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
      </td>
      <td>
        @if(isPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')))
        <div>
          <a>
            {{ daysPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due
          </a>
        </div>
        @endif
      </td>
      <td>
        {{ $invoice->grand_total }}
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="7">No entries to show</td>
    </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="7" style="text-align: right">Total</td>
      <td><b>{{ $invoices->sum('grand_total') }}</b></td>
    </tr>
  </tfoot>
</table>
