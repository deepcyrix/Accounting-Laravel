<table>
  <thead>
    <tr>
      <th>INVID</th>
      <th>Collection Date</th>
      <th>Invoice Date</th>
      <th>Customer</th>
      <th>Project</th>
      <th>Collected Amount</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($invoices as $invoice)
      <tr>
        <!-- INVID -->
        <td>
          {{ $invoice['invoice']->code }}
        </td>
        <!-- Collection Date -->
        <td>{{ date('M d Y', strtotime($invoice['collection']->date)) }}</td>
        <!-- Invoice Date -->
        <td>{{ date('M d Y', strtotime($invoice['invoice']->inv_date)) }}</td>
        <!-- Customer -->
        <td>{{ $invoice['customer'] }}</td>
        <!-- Project -->
        <td>{{ $invoice['invoice']->project?->name }}</td>
        <!-- Total -->
        <td>
          <div>
            {{ $invoice['collection_amount'] }}
          </div>
          {{-- <div class="text-primary fs-6">
            {{ $invoice['collection_amount'] > 0 ? round(($invoice['collection_amount'] / $allInvoices->sum('collection_amount')) * 100, 2) : 0 }}%
          </div> --}}
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="10">
          No Data Found
        </td>
      </tr>
    @endforelse

  </tbody>
  <tfoot>
    <tr>
      <td colspan="5">
        Total Collected
      </td>
      <td>
        {{-- <strong class="ar-total-amt last fw-bold"> --}}
          {{ $allInvoices->sum('collection_amount') }}
        {{-- </stro> --}}
        {{-- <div class="text-primary last fs-6">
          {{ $allInvoices->sum('collection_amount') > 0 ? round(($allInvoices->sum('collection_amount') / $allInvoices->sum('collection_amount')) * 100, 2) : 0 }}%
        </div> --}}
      </td>
    </tr>
  </tfoot>
</table>