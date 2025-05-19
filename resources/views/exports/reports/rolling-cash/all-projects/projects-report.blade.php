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
        {{ numReport($project->total_invoice_actuals) }}
        &nbsp;
        <div>
          ({{ $grand_total_invoice_actuals > 0? decimalToPercent($project->total_invoice_actuals / $grand_total_invoice_actuals) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Other Inflows --}}
      <td>
        {{ numReport($project->total_other_inflow_actuals) }}
        &nbsp;
        <div>
          ({{ $grand_total_other_inflow_actuals > 0 ? decimalToPercent($project->total_other_inflow_actuals / $grand_total_other_inflow_actuals) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Cash Inflows --}}
      <td>
        {{ numReport($project->actual_cash_inflows) }}
        &nbsp;
        <div>
          ({{ $grand_actual_cash_inflows > 0 ? decimalToPercent($project->actual_cash_inflows / $grand_actual_cash_inflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Disbursements --}}
      <td>
        @if($project->total_payment_request_actuals > 0)
          ({{ numReport($project->total_payment_request_actuals) }})
        @else
        {{ numReport(0) }}
        @endif
        &nbsp;
        <div>
          ({{ $grand_total_payment_request_actuals > 0 ? decimalToPercent($project->total_payment_request_actuals / $grand_total_payment_request_actuals) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Net Cash Flow --}}
      <td>
        <div>
          @if($project->net_flow > 0)
            {{ numReport($project->net_flow) }}
          @else
            @if($project->net_flow == 0)
              {{ numReport(0) }}
            @else
              ({{ numReport(abs($project->net_flow)) }})
            @endif
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $grand_net_flow > 0 ? decimalToPercent($project->net_flow / $grand_net_flow) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Expected Inflows --}}
      <td>
        {{ numReport($project->expected_inflows) }}
        &nbsp;
        <div>
          ({{ $grand_expected_inflows > 0 ? decimalToPercent($project->expected_inflows / $grand_expected_inflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Expected Outflows --}}
      <td>
        @if($project->expected_outflows > 0)
          ({{ numReport($project->expected_outflows) }})
        @else
          {{ numReport(0) }}
        @endif
        &nbsp;
        <div>
          ({{ $grand_expected_outflows > 0 ? decimalToPercent($project->expected_outflows / $grand_expected_outflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Cash Flow Forecast --}}
      <td>
        <div>
          @if($project->cash_flow_forecast > 0)
            {{ numReport($project->cash_flow_forecast) }}
          @else
            @if($project->cash_flow_forecast == 0)
              {{ numReport(0) }}
            @else
              ({{ numReport(abs($project->cash_flow_forecast)) }})
            @endif
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $grand_cash_flow_forecast > 0 ? decimalToPercent($project->cash_flow_forecast / $grand_cash_flow_forecast) : decimalToPercent(0) }})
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
        <div><b>{{ numReport($grand_total_invoice_actuals) }}</b></div>
        &nbsp;
        <div>
          ({{ $grand_total_invoice_actuals > 0 ? decimalToPercent($grand_total_invoice_actuals / $grand_total_invoice_actuals) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Other Inflows --}}
      <td>
        <div><b>{{ numReport($grand_total_other_inflow_actuals) }}</b></div>
        &nbsp;
        <div>
          ({{ $grand_total_other_inflow_actuals > 0 ? decimalToPercent($grand_total_other_inflow_actuals / $grand_total_other_inflow_actuals) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Cash Inflows --}}
      <td>
        <div><b>{{ numReport($grand_actual_cash_inflows) }}</b></div>
        &nbsp;
        <div>
          ({{ $grand_actual_cash_inflows > 0 ? decimalToPercent($grand_actual_cash_inflows / $grand_actual_cash_inflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Disbursements --}}
      <td>
        <div><b>{{ numReport($grand_total_payment_request_actuals) }}</b></div>
        &nbsp;
        <div>
          ({{ $grand_total_payment_request_actuals > 0 ? decimalToPercent($grand_total_payment_request_actuals / $grand_total_payment_request_actuals) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Net Cash Flow --}}
      <td>
        <div>
          <b>
          @if($grand_net_flow > 0)
            {{ numReport($grand_net_flow) }}
          @else
            {{ $grand_net_flow == 0? '0': '('. numReport(abs($grand_net_flow)) .')' }}
          @endif
          </b>
        </div>
        &nbsp;
        <div>
          ({{ $grand_net_flow > 0 ? decimalToPercent($grand_net_flow / $grand_net_flow) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Expected Inflows --}}
      <td>
        <div>
          <b>
          @if($grand_expected_inflows > 0)
            {{ numReport($grand_expected_inflows) }}
          @else
            {{ $grand_expected_inflows == 0? '0': '('. abs($grand_expected_inflows) .')' }}
          @endif
          </b>
        </div>
        &nbsp;
        <div>
          ({{ $grand_expected_inflows > 0 ? decimalToPercent($grand_expected_inflows / $grand_expected_inflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Expected Outflows --}}
      <td>
        <div>
          <b>
          @if($grand_expected_outflows > 0)
            {{ numReport($grand_expected_outflows) }}
          @else
            {{ $grand_expected_outflows == 0? '0': '('. abs($grand_expected_outflows) .')' }}
          @endif
          </b>
        </div>
        &nbsp;
        <div>
          ({{ $grand_expected_outflows > 0 ? decimalToPercent($grand_expected_outflows / $grand_expected_outflows) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Cash Flow Forecast --}}
      <td>
        <div>
          <b>
          @if($grand_cash_flow_forecast > 0)
            {{ numReport($grand_cash_flow_forecast) }}
          @else
            {{ $grand_cash_flow_forecast == 0? '0': '('. numReport(abs($grand_cash_flow_forecast)) .')' }}
          @endif
          </b>
        </div>
        &nbsp;
        <div>
          ({{ $grand_cash_flow_forecast > 0 ? decimalToPercent($grand_cash_flow_forecast / $grand_cash_flow_forecast) : decimalToPercent(0) }})
        </div>
      </td>
    </tr>
  </tfoot>
</table>