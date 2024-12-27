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
      <td>{{ $rollingCash1[0] }}</td>
      <td>{{ $rollingCash2[0] }}</td>
      <td>{{ $rollingCash3[0] }}</td>
      <td>{{ $rollingCash4[0] }}</td>
      <td>{{ $rollingCash5[0] }}</td>
    </tr>
    <tr>
      <th colspan="2"><span><i>Expected Additions to Cash</i></span></th>
    </tr>
    <tr>
      <th>Collections (Schedule 1)</th>
      @foreach($invoiceTotals as $invoiceTotal)
        <td>{{ $invoiceTotal }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Other Inflows (Schedule 2)</th>
      @foreach($otherInflowTotals as $otherInflowTotal)
        <td>{{ $otherInflowTotal }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Expected Available Cash</th>
      <td>{{ $rollingCash1[1] }}</td>
      <td>{{ $rollingCash2[1] }}</td>
      <td>{{ $rollingCash3[1] }}</td>
      <td>{{ $rollingCash4[1] }}</td>
      <td>{{ $rollingCash5[1] }}</td>
    </tr>
    <tr>
      <th colspan="2"><span><i>Anticipated Subtractions from Cash</i></span></th>
    </tr>
    <tr>
    <th>Disbursements (Schedule 3)</th>
      @foreach($paymentRequestTotals as $paymentRequestTotal)
        <td>{{ -abs($paymentRequestTotal) }}</td>
      @endforeach
    <tr>
      <th>Budget Allocations (Schedule 4)</th>
      @foreach($budgetAllocationTotals as $budgetAllocationTotal)
      <td>{{ -abs($budgetAllocationTotal) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Expected Disbursements</th>
      <td>{{ -abs($rollingCash1[3]) }}</td>
      <td>{{ -abs($rollingCash2[3]) }}</td>
      <td>{{ -abs($rollingCash3[3]) }}</td>
      <td>{{ -abs($rollingCash4[3]) }}</td>
      <td>{{ -abs($rollingCash5[3]) }}</td>
    </tr>
  </tbody>
  <tbody>
    <tr>
      <th>
        Rolling Cash Flow Forecast <span>Surplus </span>/<span> (Deficit)</span>
      </th>
      <td>
        <span>
          {{ $rollingCash1[2] }}
        </span>
      </td>
      <td>
        <span>
          {{ $rollingCash2[2] }}
        </span>
      </td>
      <td>
        <span>
          {{ $rollingCash1[2] }}
        </span>
      </td>
      <td>
        <span>
          {{ $rollingCash1[2] }}
        </span>
      </td>
      <td>
        <span>
          {{ $rollingCash1[2] }}
        </span>
      </td>
    </tr>
  </tbody>
  <tbody>
    <tr>
      <th colspan="2"><span><i>Less</i></span></th>
    </tr>
    <tr>
      <th>VAT Collection Reserves</th>
      <td>{{ -abs($rollingCash1[4]) }}</td>
      <td>{{ -abs($rollingCash2[4]) }}</td>
      <td>{{ -abs($rollingCash3[4]) }}</td>
      <td>{{ -abs($rollingCash4[4]) }}</td>
      <td>{{ -abs($rollingCash5[4]) }}</td>
    </tr>
    <tr>
      <th>Funds Available for Working Capital</th>
      <td>
        <span>
          {{ $rollingCash1[5] }}
        </span>
      </td>
      <td>
        <span>
          {{ $rollingCash2[5] }}
        </span>
      </td>
      <td>
        <span>
          {{ $rollingCash3[5] }}
        </span>
      </td>
      <td>
        <span>
          {{ $rollingCash4[5] }}
        </span>
      </td>
      <td>
        <span>
          {{ $rollingCash5[5] }}
        </span>
      </td>
    </tr>
  </tbody>
</table>