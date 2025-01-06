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
        <th>{{ date($headerFormats[$period], strtotime($date)) }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    <tr>
      <th>Actual Invoice Collections (Schedule 1)</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($actual_invoice_collections[$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Actual Other Inflows (Schedule 2)</th>
      @foreach($dateRanges as $date)
        <td>
          {{ numReport($actual_other_inflows[$date]) }}
        </td>
      @endforeach
    </tr>
    <tr>
      <th>Actual Cash Inflows</th>
      @foreach($dateRanges as $date)
        <td>
          {{ numReport($sumActualInflows[$date]) }}
        </td>
      @endforeach
    </tr>
    <tr>
      <th colspan="12"><span><i>Less</i></span></th>
    </tr>
    <tr>
      <th>Actual Disbursements (Schedule 3)</th>
      @foreach($dateRanges as $date)
        @if($disbursements[$date] > 0)
          <td>
            ({{ numReport($disbursements[$date]) }})
          </td>
        @else
          <td></td>
        @endif
      @endforeach
    </tr>
  </tbody>
  <tfoot>
    <tr>
      <th>
        Net Cash Flow
      </th>
      @foreach($dateRanges as $index => $date)
        @php
          $currentNet = $net_cash_flow[$date];
          $previousNet = $index > 0 ? $net_cash_flow[$dateRanges[$index - 1]] : null;
          $isPositive = $currentNet > 0;
          $isIncrease = $index == 0 || ($index > 0 && $currentNet > $previousNet);
        @endphp

        <td>
          <span>
            @if($isPositive)
              {{ $isPositive ? numReport($currentNet) : '(' . numReport($currentNet) . ')' }}
            @else
              {{ numReport($currentNet) }}
            @endif
          </span>
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>