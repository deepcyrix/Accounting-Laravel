<table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
  <thead style="background-color: white">
    <tr class="text-end">
      <th class="dtheader text-start">Tax Type</th>
      @php
        $headerFormats = [
          'annually' => 'Y'
      ];
      @endphp
      @foreach($dateRanges as $date)
        <th class="dtheader">
          {{ date($headerFormats['annually'], strtotime($date)) }}
        </th>
      @endforeach
    </tr>
  </thead>
  <tbody class="text-end">
    <tr>
      <th class="text-primary text-start fw-normal">Non VAT</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoiceVats[$date]['non-vat']) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">VAT</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoiceVats[$date]['vatable']) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">VAT Exempt</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoiceVats[$date]['vatx']) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">Zero-Rated</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoiceVats[$date]['vatz']) }}</td>
      @endforeach
    </tr>
  </tbody>
  <tfoot class="ar-totals-footer text-end">
    <tr>
      <th class="subheader fs-5 text-start">
        Grand Total
      </th>
      @foreach($dateRanges as $date)
        @php
          $grandTotal[$date] = array_sum($invoiceVats[$date]);
        @endphp
        <td>{{ numReport(array_sum($invoiceVats[$date])) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="subheader fs-5 text-start">
        <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span> in Sales
      </th>
      @foreach($dateRanges as $index => $date)
        @php
          $previousVat = $index > 0 ? array_sum($invoiceVats[$dateRanges[$index - 1]]) : 0;
          $currentVat = array_sum($invoiceVats[$date]) - $previousVat;
          $isPositive = $currentVat > 0;
          $isIncrease = $currentVat >= $previousVat;
          
          // Determine text class
          $textClass = $isPositive ? 'text-green' : 'text-pink';
          $increaseDecrease[$date] = $currentVat; // Store for later use
        @endphp
        <td>
          @if($currentVat !== null && $currentVat != 0)
            <span class="{{ $textClass }}">
              {{ $currentVat > 0 ? numReport($currentVat) : '(' . numReport(abs($currentVat)) . ')' }}
            </span>
          @endif
        </td>
      @endforeach

    </tr>
    <tr>
      <th class="subheader fs-5 text-start">
        Annual Sales Growth
      </th>
      @foreach($dateRanges as $index => $date)
        @php
          $previousGrandTotal = $index > 0 ? $grandTotal[$dateRanges[$index - 1]] : 0;
          $growth = ($previousGrandTotal != 0) ? ($increaseDecrease[$date] / $previousGrandTotal) * 100 : null;
          $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-pink' : '');
        @endphp
        <td>
          @if($growth !== null && $growth != 0)
            <span class="{{ $growthClass }}">
              {{ numReport($growth) }}%
            </span>
          @endif
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>
{{-- <div class="px-3">{!! $invoices->appends(request()->input())->render() !!}</div> --}}