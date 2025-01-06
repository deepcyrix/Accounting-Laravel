<table>
  <thead>
    <tr>
      {{-- <th>Project/Client Name</th> --}}
      <th>Customer</th>
      <th>INV#</th>
      <th>Desc/Purpose</th>
      <th>Category</th>
      <th>Collection Date</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
    @forelse($invoices as $invoice)
      @forelse($invoice['transactions'] as $collection)
        <tr>
          <td>{{ $invoice['customer'] }}</td>
          <td>
            {{ $invoice['code'] }}
          </td>
          <td>{{ $invoice['description'] }}</td>
          <td>{{ kebabToWords($invoice['category']) }}</td>
          <td>{{ date('M d, Y', strtotime($collection['date'])) }}</td>
          <td>{{ $collection['amount'] }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="6">No entries to show</td>
        </tr>
      @endforelse
    @empty
      <tr>
        <td colspan="6">No entries to show</td>
      </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5"><span>Total </span></td>
      <td>
        {{ array_sum($actual_invoice_collections) }}
      </td>
    </tr>
  </tfoot>
</table>