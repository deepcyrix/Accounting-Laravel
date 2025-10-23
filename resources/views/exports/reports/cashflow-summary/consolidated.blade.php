<table>
  <thead>
    <tr>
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
    </tr>
  </thead>
  <tbody>
    {{-- Beginning Cash Balance Start --}}
    @if ($perspective == 'with_cash_balance_perspective')
      <tr>
        <th><i>Cash Balance Beginning</i></th>
        @foreach($dateRanges as $date)
          <td>{{ $beginnings[$date] }}</td>
        @endforeach
      </tr>
      <tr>
        <th><span><i>Additions to Cash</i></span></th>
        @foreach($dateRanges as $date)
          <td></td>
        @endforeach
      </tr>
    @endif
    {{-- Beginning Cash Balance End --}}
    <tr>
      <td> Actual Invoice Collections</td>
      @foreach($dateRanges as $date)
        <td>{{ $actual_invoice_collection[$date] }}</td>
      @endforeach
    </tr>
    <tr>
      <td>Actual Advance Collections</td>
      @foreach ($dateRanges as $date)
        <td>{{ $actual_receipts[$date] }}</td>
      @endforeach
    </tr>
    <tr>
      <td>Actual Other Inflows</td>
      @foreach($dateRanges as $date)
        <td>{{ $actual_other_inflows[$date] }}</td>
      @endforeach
    </tr>
    <tr>
      <td>Actual Cash Inflows</td>
      @foreach($dateRanges as $date)
        <td>{{ $sumActualInflows[$date] }}</td>
      @endforeach
    </tr>
      <tr>
        <td><span><i>Less</i></span></td>
      </tr>
      <tr>
        <td>Actual Disbursements</td>
        @foreach($dateRanges as $date)
          @if($disbursements[$date] > 0)
            <td>{{ $disbursements[$date] }}</td>
          @else
            <td></td>
          @endif
        @endforeach
      </tr>
      @if($perspective == 'excluding_vat_perspective')
        <tr>
          <th>VAT Collections</th>
          @foreach($dateRanges as $date)
            @if($vat_collections[$date] > 0)
              <td>{{ $vat_collections[$date] }}</td>
            @else
              <td></td>
            @endif
          @endforeach
        </tr>
      @endif
  </tbody>
  <tfoot>
    <tr>
      <th>
        Net Cash Flow <span>Increase </span>/<span> Decrease</span>
      </th>
      @foreach($dateRanges as $index => $date)
        @php
          $currentNet = $net_cash_flow[$date];
          $previousNet = $index > 0 ? $net_cash_flow[$dateRanges[$index - 1]] : null;
          $isPositive = $currentNet > 0;
          $isIncrease = $previousNet === null || $currentNet >= $previousNet;
        @endphp

        <td>
          <span>
            @if($isPositive)
              {{ $isPositive ? $currentNet : $currentNet }}
            @else
              {{ $currentNet }}
            @endif
          </span>
        </td>
      @endforeach
    </tr>
    {{-- Ending Balance Start --}}
    @if ($perspective == 'with_cash_balance_perspective')
      <tr>
        <th><i>Cash Balance Ending</i></th>
        @foreach($dateRanges as $date)
          <td>{{ $endings[$date] }}</td>
        @endforeach
      </tr>
    @endif
    {{-- Ending Balance End --}}
  </tfoot>
</table>