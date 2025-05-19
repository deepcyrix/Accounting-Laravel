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
      <th>Cash Position/Running Balance</th>
      @foreach($rollingCashData as $data)
        <td>{{ $data['previous_balance'] }}</td>
      @endforeach
    </tr>
    <tr>
    </tr>
    <tr>
      <th colspan="12"><span><i>Anticipated Addition to Cash</i></span></th>
    </tr>
    <tr>
      <th>Projected Invoice Collections (Schedule 1)</th>
      @foreach($rollingCashData as $data)
        <td>{{ $data['invoices'] }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Other Inflows (Schedule 2)</th>
      @foreach($rollingCashData as $data)
        <td>{{ $data['other_inflows'] }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Subtotal Expected Available Cash</th>
      @foreach($rollingCashData as $data)
        <td>{{ $data['expected_available_cash'] }}</td>
      @endforeach
    </tr>
    <tr>
      <th colspan="12"><span><i>Anticipated Subtractions from Cash</i></span></th>
    </tr>
    <tr>
      <th><a>Forecasted Disbursements (Schedule 3)</a></th>
      @foreach($rollingCashData as $data)
        <td>{{ -abs($data['payment_requests']) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Budget Allocations (Schedule 4)</th>
      @foreach($rollingCashData as $data)
        <td>{{ -abs($data['budget_allocations']) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Subtotal Expected Disbursements</th>
      @foreach($rollingCashData as $data)
        <td>{{ -abs($data['expected_disbursements']) }}</td>
      @endforeach
    </tr>
  </tbody>
  <tfoot>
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
  </tfoot>
</table>