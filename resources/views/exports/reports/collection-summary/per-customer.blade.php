<table>
  <thead>
    <tr>
      <th>INVID</th>
      <th>Invoice Date</th>
      <th>Customer</th>
      <th>Project</th>
      <th>Due Date</th>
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
    @php
      $customerTotal = 0;
      $totalCollection = $invoices->sum('grand_total') ?? 0;
    @endphp
    @foreach ($invoices as $invoice)
      @php
        foreach($dateRanges as $date){
          $customerTotal += $invoice_collections[$invoice['code']][$date] ?? 0;
        }
      @endphp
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
          {{-- Due Date --}}
          <td>{{ date('M d, Y', strtotime($invoice->due_date)) }}</td>
          {{-- Blank --}}
          <td></td>
          {{-- Date Range --}}
          @foreach($dateRanges as $date)
            <td>{{ $invoice_collections[$invoice->code][$date] ?? '' }}</td>
          @endforeach
          {{-- Grand Total --}}
          <td>
            {{ $invoice->grand_total }}
          </td>
          <!-- Percentage -->
          <td>
            {{ $invoice->grand_total > 0 ? round(($invoice->grand_total / $invoices->pluck('grand_total')->sum()) * 100, 2) : 0 }}%
          </td>
      </tr>
    @endforeach

  </tbody>
  <tfoot>
    <tr>
      <th colspan="6" style="text-align: right">
        Total Collected
      </th>
      @foreach($dateRanges as $index => $date)
        <td>
          {{ $totalCollections[$date] }}
        </td>
      @endforeach
      <td>
        {{ array_sum($totalCollections) }}
      </td>
      <td>
        {{ round(($customerTotal / $invoices->pluck('grand_total')->sum()) * 100, 2) }}%
      </td>
    </tr>
  </tfoot>
</table>