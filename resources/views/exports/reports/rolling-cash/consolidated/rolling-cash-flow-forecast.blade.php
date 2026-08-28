<table>
  <thead>
    <tr>
      <th></th>
      @php sort($rangeFromNow) @endphp
      @foreach($rangeFromNow as $date)
        <th>{{ aesDate($date, request()->period) }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    <tr>
      <th>Cash Position/<i>Running Balance</i></th>
      @foreach($rollingCashData as $data)
        <td>{{ $data['previous_balance'] }}</td>
      @endforeach
    </tr>
    <tr>
      <th colspan="2"><span><i>Anticipated Addition to Cash</i></span></th>
    </tr>
    @php
      $rollingForecastRowLabels = [
        'invoices' => 'Projected Invoice Collections (Schedule 1)',
        'receipts' => 'Other Inflows (Schedule 2)',
        'other_inflows' => 'Other Inflows (Schedule 3)',
        'payment_requests' => 'Forecasted Disbursements (Schedule 4)',
        'budget_allocations' => 'Budget Allocations (Schedule 5)',
      ];
    @endphp
    @foreach($rowOrderAddition as $rowKey)
      <tr>
        <th>{{ $rollingForecastRowLabels[$rowKey] }}</th>
        @foreach($rollingCashData as $data)
          <td>{{ $data[$rowKey] }}</td>
        @endforeach
      </tr>
    @endforeach
    <tr>
      <th>Subtotal Expected Available Cash</th>
      @foreach($rollingCashData as $data)
        <td>{{ $data['expected_available_cash'] }}</td>
      @endforeach
    </tr>
    <tr>
      <th colspan="2"><span><i>Anticipated Subtractions from Cash</i></span></th>
    </tr>
    @foreach($rowOrderSubtraction as $rowKey)
      <tr>
        <th>{{ $rollingForecastRowLabels[$rowKey] }}</th>
        @foreach($rollingCashData as $data)
          <td>{{ -abs($data[$rowKey]) }}</td>
        @endforeach
      </tr>
    @endforeach
    <tr>
      <th>Subtotal Expected Disbursements</th>
      @foreach($rollingCashData as $data)
        <td>{{ -abs($data['expected_disbursements']) }}</td>
      @endforeach
    </tr>
  </tbody>
  <tbody>
    <tr>
      <th>
        Rolling Cash Flow Forecast <span>Surplus </span>/<span> (Deficit)</span>
      </th>
      @foreach($rollingCashData as $data)
        <td>
          <span>
            <b>{{ $data['working_capital'] }}</b>
          </span>
        </td>
      @endforeach
    </tr>
  </tbody>
  {{-- <tbody>
    <tr>
      <th colspan="2"><span><i>Less</i></span></th>
    </tr>
    <tr>
      <th>VAT Collection Reserves</th>
      @foreach($rollingCashData as $data)
        <td>{{ -abs($data['vat_reserves']) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Funds Available for Working Capital</th>
      @foreach($rollingCashData as $data)
        <td>
          <span>
            <b>{{ $data['working_capital'] }}</b>
          </span>
        </td>
      @endforeach
    </tr>
  </tbody> --}}
</table>