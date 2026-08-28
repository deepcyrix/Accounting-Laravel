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
    @php
      $consoRowLabels = [
        'invoice_collection' => 'Actual Invoice Collections',
        'advance_collection' => 'Actual Advance Collections',
        'other_inflow' => 'Actual Other Inflows',
        'cash_inflow' => 'Actual Cash Inflows',
        'disbursement' => 'Actual Disbursements',
        'vat' => 'VAT Collections',
      ];
    @endphp
    @php
      $lessRendered = false;
    @endphp
    @foreach($rowOrder as $rowKey)
      @php
        $isDisbursementLike = in_array($rowKey, ['disbursement', 'vat']);
      @endphp
      @if($isDisbursementLike && ! $lessRendered)
        <tr>
          <td><span><i>Less</i></span></td>
        </tr>
        @php $lessRendered = true; @endphp
      @endif
      <tr>
        <td>{{ $consoRowLabels[$rowKey] }}</td>
        @foreach($dateRanges as $date)
          @php $value = $consoRowValues[$rowKey][$date] ?? 0; @endphp
          @if($isDisbursementLike)
            <td>@if($value > 0){{ $value }}@endif</td>
          @else
            <td>{{ $value }}</td>
          @endif
        @endforeach
      </tr>
    @endforeach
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