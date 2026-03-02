<table>
  <thead>
    <tr>
      <th>INVID</th>
      <th>Collection Date</th>
      <th>Invoice Date</th>
      <th>Customer</th>
      <th>Project</th>
      <th>Collected Amount</th>
      <th>
        Percentage
      </th>
    </tr>
  </thead>
  <tbody>
    @foreach ($invoices as $invoice)
      <tr>
          {{-- INVID --}}
          <td>
            {{ $invoice['invoice']->code }}
          </td>
          <!-- Collection Date -->
          <td>{{ date('M d Y', strtotime($invoice['collection']->date)) }}</td>
          {{-- Invoice Date --}}
          <td>{{ date('M d, Y', strtotime($invoice['invoice']->inv_date)) }}</td>
          {{-- Customer --}}
          <td>{{ $invoice['invoice']->customer?->entry }}</td>
          {{-- Project --}}
          <td>{{ $invoice['invoice']->project?->name }}</td>
          {{-- Collected Amount --}}
          <td>
            <div>
              {{ $invoice['collection_amount'] }}
            </div>
          </td>
          <!-- Percentage -->
          <td>
            {{ round(($invoice['collection_amount'] / $allInvoices->sum('collection_amount')) * 100, 2) }}%
          </td>
      </tr>
    @endforeach

  </tbody>
  <tfoot>
    <tr>
      <th colspan="5" style="text-align: end">
        Total Collected
      </th>
      <td>
        {{ $allInvoices->sum('collection_amount') }}
      </td>
    </tr>
  </tfoot>
</table>