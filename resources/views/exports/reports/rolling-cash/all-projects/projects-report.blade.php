<table>
  <thead>
    <tr>
      <th>Projects</th>
      <th>Actual Invoice Collections <br><span>a</span></th>
      <th>Actual Other Inflows <br><span>b</span></th>
      <th>Actual Cash Inflows <br><span>c = a + b</span></th>
      <th>Actual Disbursements <br><span>d</span></th>
      <th>Net Cash Flow <span>+</span>/<span>(-)</span><br><span>Net Cash Flow (e) = c - d </span></th>
      <th>Expected Inflows <br><span>f</span></th>
      <th>Expected Outflows <br><span>g</span></th>
      <th>Cash Flow Forecast<span>+</span>/<span>(-)</span><br><span>Cash Flow Forecast (h) = (e + f) - g </span></th>
  </thead>
  <tbody>
    @foreach($projects as $project)
    <tr>
      {{-- Projects --}}
      <td>
        <a>
          {{ $project?->code }}
        </a>
      </td>
      {{-- Actual Invoice Collections --}}
      <td>
        {{ numReport($actual_invoice_collection[$project->id]) }}
        &nbsp;
        <div>
          ({{ $sumActualInvoiceCollection > 0? decimalToPercent($actual_invoice_collection[$project->id] / $sumActualInvoiceCollection) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Other Inflows --}}
      <td>
        {{ numReport($actual_other_inflow[$project->id]) }}
        &nbsp;
        <div>
          ({{ $sumOtherInflow > 0 ? decimalToPercent($actual_other_inflow[$project->id] / $sumOtherInflow) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Cash Inflows --}}
      <td>
        {{ numReport($actual_cash_inflow[$project->id]) }}
        &nbsp;
        <div>
          ({{ $sumCash > 0 ? decimalToPercent($actual_cash_inflow[$project->id] / $sumCash) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Disbursements --}}
      <td>
        @if($disbursements[$project->id] > 0)
          ({{ numReport($disbursements[$project->id]) }})
        @else
        {{ numReport(0) }}
        @endif
        &nbsp;
        <div>
          ({{ $sumDisbursement > 0 ? decimalToPercent($disbursements[$project->id] / $sumDisbursement) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Net Cash Flow --}}
      <td>
        <div>
          @if($net[$project->id] > 0)
            {{ numReport($net[$project->id]) }}
          @else
            @if($net[$project->id] == 0)
              {{ numReport(0) }}
            @else
              ({{ numReport(abs($net[$project->id])) }})
            @endif
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $sumNet > 0 ? decimalToPercent($net[$project->id] / $sumNet) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Expected Inflows --}}
      <td>
        {{ numReport($expectedInflows[$project->id]) }}
        &nbsp;
        <div>
          ({{ $sumExpectedInflows > 0 ? decimalToPercent($expectedInflows[$project->id] / $sumExpectedInflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Expected Outflows --}}
      <td>
        @if($expectedOutflows[$project->id] > 0)
          ({{ numReport($expectedOutflows[$project->id]) }})
        @else
          {{ numReport(0) }}
        @endif
        &nbsp;
        <div>
          ({{ $sumExpectedOutflows > 0 ? decimalToPercent($expectedOutflows[$project->id] / $sumExpectedOutflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Cash Flow Forecast --}}
      <td>
        <div>
          @if($cash_flow_forecast[$project->id] > 0)
            {{ numReport($cash_flow_forecast[$project->id]) }}
          @else
            @if($cash_flow_forecast[$project->id] == 0)
              {{ numReport(0) }}
            @else
              ({{ numReport(abs($cash_flow_forecast[$project->id])) }})
            @endif
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $sum_cash_flow_forecast > 0 ? decimalToPercent($cash_flow_forecast[$project->id] / $sum_cash_flow_forecast) : decimalToPercent(0) }})
        </div>
      </td>
    </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr>
      <th>
       TOTAL <span>Positive </span>/<span> (Negative)</span>
      </th>
      {{-- Actual Invoice Collections --}}
      <td>
        <div>{{ numReport($sumActualInvoiceCollection) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualInvoiceCollection > 0 ? decimalToPercent($sumActualInvoiceCollection / $sumActualInvoiceCollection) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Other Inflows --}}
      <td>
        <div>{{ numReport($sumOtherInflow) }}</div>
        &nbsp;
        <div>
          ({{ $sumOtherInflow > 0 ? decimalToPercent($sumOtherInflow / $sumOtherInflow) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Cash Inflows --}}
      <td>
        <div>{{ numReport($sumCash) }}</div>
        &nbsp;
        <div>
          ({{ $sumCash > 0 ? decimalToPercent($sumCash / $sumCash) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Disbursements --}}
      <td>
        <div>{{ numReport($sumDisbursement) }}</div>
        &nbsp;
        <div>
          ({{ $sumDisbursement > 0 ? decimalToPercent($sumDisbursement / $sumDisbursement) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Net Cash Flow --}}
      <td>
        <div>
          @if($sumNet > 0)
            {{ numReport($sumNet) }}
          @else
            {{ $sumNet == 0? '0': '('. numReport(abs($sumNet)) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $sumNet > 0 ? decimalToPercent($sumNet / $sumNet) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Expected Inflows --}}
      <td>
        <div>
          @if($sumExpectedInflows > 0)
            {{ numReport($sumExpectedInflows) }}
          @else
            {{ $sumExpectedInflows == 0? '0': '('. abs($sumExpectedInflows) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $sumExpectedInflows > 0 ? decimalToPercent($sumExpectedInflows / $sumExpectedInflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Expected Outflows --}}
      <td>
        <div>
          @if($sumExpectedOutflows > 0)
            {{ numReport($sumExpectedOutflows) }}
          @else
            {{ $sumExpectedOutflows == 0? '0': '('. abs($sumExpectedOutflows) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $sumExpectedOutflows > 0 ? decimalToPercent($sumExpectedOutflows / $sumExpectedOutflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Cash Flow Forecast --}}
      <td>
        <div>
          @if($sum_cash_flow_forecast > 0)
            {{ numReport($sum_cash_flow_forecast) }}
          @else
            {{ $sum_cash_flow_forecast == 0? '0': '('. numReport(abs($sum_cash_flow_forecast)) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $sum_cash_flow_forecast > 0 ? decimalToPercent($sum_cash_flow_forecast / $sum_cash_flow_forecast) : decimalToPercent(0) }})
        </div>
      </td>
    </tr>
  </tfoot>
</table>