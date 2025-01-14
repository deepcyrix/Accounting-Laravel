<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 8px;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .ar-total-amt {
      font-weight: bold;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }
  .page-break {
    page-break-after: always;
  }
  .text-start {
    text-align: left;
  }

</style>

<h3 class="fw-normal mt-3 mb-3">Rolling Cash Flow Forecast (All Projects - As of {{ date('F d, Y', strtotime($endDate)) }})</h3>
<table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered">
  <thead style="background-color: white">
    <tr class="text-end">
      <th class="dtheader text-start">Projects</th>
      <th class="dtheader">
        Actual Invoice Collections
        <span class="text-muted fw-normal fw-4 text-lowercase">a</span>
      </th>
      <th class="dtheader">
        Actual Other Inflows
        <span class="text-muted fw-normal fw-4 text-lowercase">b</span>
      </th>
      <th class="dtheader">
        Actual Cash Inflows
        <span class="text-muted fw-normal fw-4 text-lowercase">c = a + b</span></th>
      <th class="dtheader">
        Actual Disbursements
        <span class="text-muted fw-normal fw-4 text-lowercase">d</span>
      </th>
      <th id="grand-total" class="dtheader cursor-pointer">
        Net Cash Flow
        <span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><br><span class="text-muted fw-normal fw-4 text-lowercase">Net Cash Flow (e) = c - d </span>
      </th>
      <th class="dtheader">
        Expected Inflows
        <span class="text-muted fw-normal fw-4 text-lowercase">f</span>
      </th>
      <th class="dtheader">
        Expected Outflows
        <span class="text-muted fw-normal fw-4 text-lowercase">g</span></th>
      <th id="grand-total" class="dtheader sorter-1">
        Cash Flow Forecast
        <span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><br><span class="text-muted fw-normal fw-4 text-lowercase">Cash Flow Forecast (h) = (e + f) - g </span></th>
  </thead>
  <tbody class="text-end">
    @foreach($projects as $project)
    <tr>
      {{-- Projects --}}
      <td class="text-primary text-start fw-normal">
        {{ $project?->code }}
      </td>
      {{-- Actual Invoice Collections --}}
      <td>
        {{ numReport($actual_invoice_collection[$project->id]) }}
        <div class="text-primary fs-6">
          {{ $sumActualInvoiceCollection > 0? decimalToPercent($actual_invoice_collection[$project->id] / $sumActualInvoiceCollection) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Actual Other Inflows --}}
      <td>
        {{ numReport($actual_other_inflow[$project->id]) }}
        <div class="text-primary fs-6">
          {{ $sumOtherInflow > 0 ? decimalToPercent($actual_other_inflow[$project->id] / $sumOtherInflow) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Actual Cash Inflows --}}
      <td>
        {{ numReport($actual_cash_inflow[$project->id]) }}
        <div class="text-primary fs-6">
          {{ $sumCash > 0 ? decimalToPercent($actual_cash_inflow[$project->id] / $sumCash) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Actual Disbursements --}}
      <td>
        @if($disbursements[$project->id] > 0)
          ({{ numReport($disbursements[$project->id]) }})
        @else
        0
        @endif
        <div class="text-primary fs-6">
          {{ $sumDisbursement > 0 ? decimalToPercent($disbursements[$project->id] / $sumDisbursement) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Net Cash Flow --}}
      <td id="grand-total" data-value="{{ $net[$project->id] }}">
        <div class="ar-total-amt text-{{ repColor($net[$project->id]) }}">
          @if($net[$project->id] > 0)
            {{ numReport($net[$project->id]) }}
          @else
            @if($net[$project->id] == 0)
              0
            @else
              ({{ numReport(abs($net[$project->id])) }})
            @endif
          @endif
        </div>
        <div class="text-primary fs-6 fw-bold">
          {{ $sumNet > 0 ? decimalToPercent($net[$project->id] / $sumNet) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Expected Inflows --}}
      <td data-value="{{ $expectedInflows[$project->id] }}">
        {{ numReport($expectedInflows[$project->id]) }}
        <div class="text-primary fs-6">
          {{ $sumExpectedInflows > 0 ? decimalToPercent($expectedInflows[$project->id] / $sumExpectedInflows) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Expected Outflows --}}
      <td data-value="{{ $expectedOutflows[$project->id] }}">
        @if($expectedOutflows[$project->id] > 0)
          ({{ numReport($expectedOutflows[$project->id]) }})
        @else
        0
        @endif
        <div class="text-primary fs-6">
          {{ $sumExpectedOutflows > 0 ? decimalToPercent($expectedOutflows[$project->id] / $sumExpectedOutflows) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Cash Flow Forecast --}}
      <td id="grand-total" class="text-end" data-value="{{ $cash_flow_forecast[$project->id] }}">
        <div class="ar-total-amt text-{{ repColor($cash_flow_forecast[$project->id]) }}">
          @if($cash_flow_forecast[$project->id] > 0)
            {{ numReport($cash_flow_forecast[$project->id]) }}
          @else
            @if($cash_flow_forecast[$project->id] == 0)
              0
            @else
              ({{ numReport(abs($cash_flow_forecast[$project->id])) }})
            @endif
          @endif
        </div>
        <div class="text-primary fs-6 fw-bold">
          {{ $sum_cash_flow_forecast > 0 ? decimalToPercent($cash_flow_forecast[$project->id] / $sum_cash_flow_forecast) : decimalToPercent(0) }}
        </div>
      </td>
    </tr>
    @endforeach
  </tbody>
  <tfoot class="ar-totals-footer text-end">
    <tr>
      <th class="subheader fs-5">
       TOTAL <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
      </th>
      {{-- Actual Invoice Collections --}}
      <td class="ar-total fw-bold">
        <div class="ar-total-amt text-{{ repColor($sumActualInvoiceCollection) }}">{{ numReport($sumActualInvoiceCollection) }}</div>
        <div class="text-primary fs-6">
          {{ $sumActualInvoiceCollection > 0 ? decimalToPercent($sumActualInvoiceCollection / $sumActualInvoiceCollection) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Actual Other Inflows --}}
      <td class="ar-total fw-bold">
        <div class="ar-total-amt text-{{ repColor($sumOtherInflow) }}">{{ numReport($sumOtherInflow) }}</div>
        <div class="text-primary fs-6">
          {{ $sumOtherInflow > 0 ? decimalToPercent($sumOtherInflow / $sumOtherInflow) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Actual Cash Inflows --}}
      <td class="ar-total fw-bold">
        <div class="ar-total-amt text-{{ repColor($sumCash) }}">{{ numReport($sumCash) }}</div>
        <div class="text-primary fs-6">
          {{ $sumCash > 0 ? decimalToPercent($sumCash / $sumCash) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Actual Disbursements --}}
      <td class="ar-total fw-bold">
        <div class="ar-total-amt text-{{ repColor($sumDisbursement) }}">{{ numReport($sumDisbursement) }}</div>
        <div class="text-primary fs-6">
          {{ $sumDisbursement > 0 ? decimalToPercent($sumDisbursement / $sumDisbursement) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Net Cash Flow --}}
      <td id="grand-total" class="ar-total fw-bold">
        <div class="ar-total-amt text-{{ repColor($sumNet) }}">
          @if($sumNet > 0)
            {{ numReport($sumNet) }}
          @else
            {{ $sumNet == 0? '0': '('. numReport(abs($sumNet)) .')' }}
          @endif
        </div>
        <div class="text-primary fs-6">
          {{ $sumNet > 0 ? decimalToPercent($sumNet / $sumNet) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Expected Inflows --}}
      <td id="grand-total" class="ar-total fw-bold">
        <div class="ar-total-amt text-{{ repColor($sumExpectedInflows) }}">
          @if($sumExpectedInflows > 0)
            {{ numReport($sumExpectedInflows) }}
          @else
            {{ $sumExpectedInflows == 0? '0': '('. numReport(abs($sumExpectedInflows)) .')' }}
          @endif
        </div>
        <div class="text-primary fs-6">
          {{ $sumExpectedInflows > 0 ? decimalToPercent($sumExpectedInflows / $sumExpectedInflows) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Expected Outflows --}}
      <td id="grand-total" class="ar-total fw-bold">
        <div class="ar-total-amt text-{{ repColor($sumExpectedOutflows) }}">
          @if($sumExpectedOutflows > 0)
            {{ numReport($sumExpectedOutflows) }}
          @else
            {{ $sumExpectedOutflows == 0? '0': '('. numReport(abs($sumExpectedOutflows)) .')' }}
          @endif
        </div>
        <div class="text-primary fs-6">
          {{ $sumExpectedOutflows > 0 ? decimalToPercent($sumExpectedOutflows / $sumExpectedOutflows) : decimalToPercent(0) }}
        </div>
      </td>
      {{-- Cash Flow Forecast --}}
      <td id="grand-total" class="ar-total fw-bold">
        <div class="ar-total-amt text-{{ repColor($sum_cash_flow_forecast) }}">
          @if($sum_cash_flow_forecast > 0)
            {{ numReport($sum_cash_flow_forecast) }}
          @else
            {{ $sum_cash_flow_forecast == 0? '0': '('. numReport(abs($sum_cash_flow_forecast)) .')' }}
          @endif
        </div>
        <div class="text-primary fs-6">
          {{ $sum_cash_flow_forecast > 0 ? decimalToPercent($sum_cash_flow_forecast / $sum_cash_flow_forecast) : decimalToPercent(0) }}
        </div>
      </td>
    </tr>
  </tfoot>
</table>