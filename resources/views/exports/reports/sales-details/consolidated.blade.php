<table>
  <thead>
    <tr>
      <th>
        INVID
      </th>
      <th>
        Status
      </th>
      <th>
        Customer
        <br>
      </th>
      <th>
        Project
        <br>
      </th>
      <th>
        Invoice Date
        <br>
      </th>
      <th>
        Billed Amount
      </th>
      <th>
        Non VAT
      </th>
      <th>
        VAT Exempt
      </th>
      <th>
        VAT Zero Rated
      </th>
      <th>
        Ex of VAT
      </th>
      <th>
        VAT
        <br>
      </th>
      <th>
        Total Sales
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
        @switch($item->userFacingStatus()?->name)
          @case('Draft')
            <span>Draft</span>
            @break
          @case('For Review')
            <span>For Review</span>
            @break
          @case('For Approval')
            <span>For Approval</span>
            @break
          @case('Approved')
            <span>Approved</span>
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
            <span>None</span>
        @endswitch
      </td>
      <!-- Customer -->
      <td>{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
      <!-- Project -->
      <td>{{ $item->project ? ucwords($item->project?->name) : '' }}</td>
      <!-- Invoice Date -->
      <td>{{ date('M d, Y', strtotime($item->inv_date)) }}</td>
      
      <!-- Billed Amount -->
      <td>
        {{ $item->subtotal }}
      </td>

      <!-- Non VAT -->
      <td>
        {{ $item->total_non_vat }}
      </td>

      <!-- VAT Exempt -->
      <td>{{ $item->vatx }}</td>
      
      <!-- VAT Zero Rated -->
      <td>{{ $item->vatz }}</td>
      
      <!-- Ex of VAT -->
      <td>{{ $item->vatable }}</td>
      
      <!-- Invoice VAT -->
      <td>{{ $item->vat }}</td>

      <!-- Total Sales -->
      <td>{{ $item->subtotal_sales }}</td>
      
    </tr>
    @empty
    <tr>
      <td colspan="13">
        NO ENTRY FOUND
      </td>
    </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5">
        <span>Total</span>
      </td>
      
      <!-- Billed Amount -->
      <td>
        <div>{{ $totalSubtotal }}</div>
      </td>

      <!-- Non VAT -->
      <td>
        <div>{{ $totalNonVat }}</div>
      </td>

      <!-- VAT Exempt -->
      <td>
        <div>{{ $totalVatExempt }}</div>
      </td>

      <!-- VAT Zero Rated -->
      <td>
        <div>{{ $totalVatZeroRated }}</div>
      </td>

      <!-- Ex of VAT -->
      <td>
        <div>{{ $totalVatSales }}</div>
      </td>

      <!-- Invoice VAT -->
      <td>
        <div>{{ $totalVat }}</div>
      </td>
      
      <!-- Total Sales -->
      <td>
        <div>{{ $totalSubtotalSales }}</div>
      </td>
      
    </tr>
  </tfoot>
</table>