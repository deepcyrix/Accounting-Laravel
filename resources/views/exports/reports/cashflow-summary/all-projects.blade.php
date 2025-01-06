<table>
  <thead>
    <tr>
      <th>
        Projects
      </th>
      <th>
        Actual Invoice Collections
      </th>
      <th>
        Actual Other Inflows
      </th>
      <th>
        Actual Cash Inflows
      </th>
      <th>
        Actual Disbursements
      </th>
      <th>
        Net Cash Flow
      </th>
    </tr>
  </thead>
  <tbody>
    @foreach($projects as $project)
      <tr>
        {{-- Projects --}}
        <td>
          {{ $project->name }}
        </td>
        {{-- Actual Invoice Collections --}}
        <td>
          {{ numReportCashFlow($actual_invoice_collections[$project->id]) }} &nbsp;
          <div>
            (
            {{ $sumActualInvoiceCollections > 0? decimalToPercent($actual_invoice_collections[$project->id] / $sumActualInvoiceCollections) : decimalToPercent(0) }}
            )
          </div>
        </td>
        {{-- Actual Other Inflows --}}
        <td>
          {{ numReportCashFlow($actual_other_inflows[$project->id]) }}&nbsp;
          <div>
            ({{ $sumActualOtherInflow > 0 ? decimalToPercent($actual_other_inflows[$project->id] / $sumActualOtherInflow) : decimalToPercent(0) }})
          </div>
        </td>
        {{-- Actual Cash Inflows --}}
        <td>
          {{ numReportCashFlow($actual_cash_inflows[$project->id]) }}&nbsp;
          <div>
            ({{ $sumActualCashInflow > 0 ? decimalToPercent($actual_cash_inflows[$project->id] / $sumActualCashInflow) : decimalToPercent(0) }})
          </div>
        </td>
        {{-- Actual Disbursements --}}
        <td>
          @if($actual_disbursements[$project->id] > 0)
            ({{ numReportCashFlow($actual_disbursements[$project->id]) }})
          @else
          0
          @endif
          &nbsp;
          <div>
            ({{ $sumActualDisbursements > 0 ? decimalToPercent($actual_disbursements[$project->id] / $sumActualDisbursements) : decimalToPercent(0) }})
          </div>
        </td>
        {{-- Net Cash Flow --}}
        <td>
          <div>
            @if($net_cash_flow[$project->id] > 0)
              {{ numReportCashFlow($net_cash_flow[$project->id]) }}
            @else
              @if($net_cash_flow[$project->id] == 0)
                0
              @else
                ({{ numReportCashFlow(abs($net_cash_flow[$project->id])) }})
              @endif
            @endif
          </div>
          &nbsp;
          <div>
            ({{ $sumNetCashFlow > 0 ? decimalToPercent($net_cash_flow[$project->id] / $sumNetCashFlow) : decimalToPercent(0) }})
          </div>
        </td>
      </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr>
      {{-- Projects --}}
      <td>
       TOTAL
      </td>
      {{-- Actual Invoice Collections --}}
      <td>
        <div>{{ numReportCashFlow($sumActualInvoiceCollections) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualInvoiceCollections > 0 ? decimalToPercent($sumActualInvoiceCollections / $sumActualInvoiceCollections) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Other Inflows --}}
      <td>
        <div>{{ numReportCashFlow($sumActualOtherInflow) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualOtherInflow > 0 ? decimalToPercent($sumActualOtherInflow / $sumActualOtherInflow) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Cash Inflows --}}
      <td>
        <div>{{ numReportCashFlow($sumActualCashInflow) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualCashInflow > 0 ? decimalToPercent($sumActualCashInflow / $sumActualCashInflow) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Actual Disbursements --}}
      <td>
        <div>{{ numReportCashFlow($sumActualDisbursements) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualDisbursements > 0 ? decimalToPercent($sumActualDisbursements / $sumActualDisbursements) : decimalToPercent(0) }})
        </div>
      </td>
      {{-- Net Cash Flow --}}
      <td>
        <div>
          @if($sumNetCashFlow > 0)
            {{ numReportCashFlow($sumNetCashFlow) }}
          @else
            {{ $sumNetCashFlow == 0? '0': '('. numReportCashFlow(abs($sumNetCashFlow)) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $sumNetCashFlow > 0 ? decimalToPercent($sumNetCashFlow / $sumNetCashFlow) : decimalToPercent(0) }})
        </div>
      </td>
    </tr>
    <tr>
      <td>As of Date</td>
      <td>{{ date('M d, Y', strtotime($endDate)) }}</td>
    </tr>
  </tfoot>
</table>