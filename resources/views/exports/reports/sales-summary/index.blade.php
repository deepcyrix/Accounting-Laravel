
<table>
  <thead>
    <tr>
      <th>INVID</th>
      <th>Status</th>
      <th>Customer</th>
      <th>Invoice Date</th>
      <th>Due Date</th>
      <th>CWT Receivable(2307)</th>
      <th>VAT</th>
      <th>Balance</th>
      <th>Invoice Ex. of VAT</th>
      <th>Paid</th>
      <th>
        Total
      </th>
    </tr>
  </thead>
  <tbody>
    @forelse ($invoices as $item)
    <tr>
      <!-- INVID -->
      <td>
        {{ $item->code }}
      </td>
      <!-- Status -->
      <td>
        @switch($item->currentStatus()->name)
          @case('Draft')
            <span>Draft</span>
            @break
          @case('Sent to client')
            <span>Sent to client</span>
            @break
          @case('Partially collected')
            <span>Partially collected</span>
            @break
          @case('Fully collected')
          @if ($item->tax_code_id)
            <span>Tax certificate receivable</span>
          @else
            <span>Fully collected</span>
          @endif
          @break
          @case('Tax certificate on-hand')
            <span>Tax cert on-hand</span>
            @break
          @default
            <span>Draft</span>
        @endswitch
      </td>
      <!-- Customer -->
      <td>{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
      <!-- Invoice Date -->
      <td>{{ date('M d, Y', strtotime($item->inv_date)) }}</td>
      <!-- Due Date -->
      <td>{{ date('M d, Y', strtotime($item->due_date)) }}</td>
      <!-- CWT Receivable(2307) -->
      <td>{{ $item->ewt }}</td>
      <!-- Paid -->
      <td>{{ $item->ptd }}</td>
      <!-- Outstanding Amount -->
      <td>{{ $item->balance }}</td>
      <!-- Invoice Ex. of VAT -->
      <td>{{ $item->subtotal_sales }}</td>
      <!-- Invoice VAT -->
      <td>{{ $item->vat }}</td>
      <!-- Total -->
      <td>
        <div>{{ $item->total }}</div>
        {{-- <div class="text-primary fs-6">{{ $amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%</div> --}}
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="13">
        No Entry Found
      </td>
    </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5">
        <span>Total</span>
      </td>
      
      <!-- CWT Receivable(2307) -->
      <td>
        <div>{{ $totalCwt }}</div>
      </td>
      <!-- Paid -->
      <td>
        <div>{{ $totalPaid }}</div>
      </td>
      <!-- Outstanding Amount -->
      <td>
        <div>{{ $totalBalance }}</div>
      </td>
      <!-- Invoice Ex. of VAT -->
      <td>
        <div>{{ $totalInvoiceExVat }}</div>
      </td>
      <!-- Invoice VAT -->
      <td>
        <div>{{ $totalVat }}</div>
      </td>
      <!-- Total -->
      <td>
        <div>{{ $grandTotal }}</div>
      </td>
    </tr>
  </tfoot>
</table>
