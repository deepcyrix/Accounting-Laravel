<table>
  <thead>
    <tr>
      <th>INVID</th>
      <th>Invoice Date</th>
      <th>Customer</th>
      <th>Project</th>
      <th></th>
      @php
        $headerFormats = [
          'daily' => 'M d',
          'weekly' => 'M d',
          'monthly' => 'M Y',
          'quarterly' => 'M Y',
          'annually' => 'Y'
      ];
      @endphp
      @foreach($dateRanges as $date)
        <th>
          {{ date($headerFormats[$period], strtotime($date)) }}
        </th>
      @endforeach
      <th>
        Grand Total
      </th>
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
            {{ $invoice->code }}
          </td>
          {{-- Invoice Date --}}
          <td>{{ date('M d, Y', strtotime($invoice->inv_date)) }}</td>
          {{-- Customer --}}
          <td class="text-center">{{ $invoice->customer?->entry }}</td>
          {{-- Project --}}
          <td class="text-center">{{ $invoice->project?->name }}</td>
          {{-- Blank --}}
          <td></td>
          {{-- Date Range --}}
          @foreach($dateRanges as $date)
              <td>{{ $invoice_collections[$invoice->code][$date] ?? 0 }}</td>
          @endforeach
          {{-- Grand Total --}}
          <td>
            <div>
              {{ $invoice->grand_total }}
            </div>
          </td>
          <!-- Percentage -->
          <td>
            {{ round(($invoice->grand_total / $invoices->pluck('grand_total')->sum()) * 100, 2) }}%
          </td>
      </tr>
    @endforeach

  </tbody>
  <tfoot>
    <tr>
      <th colspan="5" style="text-align: end">
        Total Collected
      </th>
      @foreach($dateRanges as $index => $date)
        <td>
          {{ $totalCollections[$date] }}
        </td>
      @endforeach
      <td>
        {{ $invoices->pluck('grand_total')->sum() }}
      </td>
    </tr>
  </tfoot>
</table>