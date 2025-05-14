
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
  .text-green {
    color: #2fb344 !important;
  }

  .text-yellow {
    color: #f59f00 !important;
  }

  .text-pink {
    color: #d6336c !important;
  }

</style>

<div class="page-break">
  <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-end py-1">
        <th class="dtheader"></th>
        @php sort($rangeFromNow) @endphp
        @foreach($rangeFromNow as $date)
          <th class="dtheader text-end">{{ aesDate($date, request()->period) }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody class="text-end">
      <tr>
        <th class="text-start fw-normal ps-4 text-primary">Cash Position/Running Balance</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">{{ decimy($data['previous_balance']) }}</td>
        @endforeach
      </tr>
      <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
      </tr>
      <tr class="sublabel text-start">
        <th colspan="12" style="text-align: left"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
      </tr>
      <tr>
        <th class="text-start fw-normal ps-4">Invoice Collections (Schedule 1)</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">{{ decimy($data['invoices']) }}</td>
        @endforeach
      </tr>
      <tr>
        <th class="text-start fw-normal ps-4">Other Inflows (Schedule 2)</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">{{ decimy($data['other_inflows']) }}</td>
        @endforeach
      </tr>
      <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
        <th class="text-primary text-start ps-4">Expected Available Cash</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">{{ decimy($data['expected_available_cash']) }}</td>
        @endforeach
      </tr>
      <tr class="sublabel text-start">
        <th colspan="12" class="pb-1 ps-4" style="text-align: left"><span class="fw-normal text-muted small"><i>Anticipated Subtractions from Cash</i></span></th>
      </tr>
      <tr>
        <th class="text-primary text-start ps-4">Disbursements (Schedule 3)</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">({{ decimy($data['payment_requests']) }})</td>
        @endforeach
      </tr>
      <tr>
        <th class="text-primary text-start ps-4">Budget Allocations (Schedule 4)</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">({{ decimy($data['budget_allocations']) }})</td>
        @endforeach
      </tr>
      <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
        <th class="text-primary text-start ps-4">Expected Disbursements</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">({{ decimy($data['expected_disbursements']) }})</td>
        @endforeach
      </tr>
    </tbody>
    <tfoot class="ar-totals-footer text-end">
      <tr>
        <th class="subheader fs-5 text-start ps-4">
          Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
        </th>
        @foreach($rollingCashData as $data)
          <td class="text-end">
            <span class="text-{{ $data['working_capital'] > 0 ? 'green' : 'pink' }}">
              {{ decimy($data['working_capital']) }}
            </span>
          </td>
        @endforeach
      </tr>
    </tfoot>
  </table>
</div>

<div class="page-break">
  <!-- Schedule 1: Expected Invoice Collections -->
  <h3 class="fw-normal" id="sched-1">Schedule 1: Expected Invoice Collections</h3>
  @livewire('reports.rolling-cash-flow.schedule-invoice-collections', [
    'date' => request()->report_date,
    'endRangeFromNow' => end($rangeFromNow),
    'project_id' => $project->id,
    'isPaginated' => false,
  ])
</div>

<div class="page-break">
  <!-- Schedule 2: Expected Other Inflows -->
  <h3 class="fw-normal" id="sched-2">Schedule 2: Expected Other Inflows</h3>
  @livewire('reports.rolling-cash-flow.schedule-other-inflows', [
    'date' => request()->report_date,
    'endRangeFromNow' => end($rangeFromNow),
    'project_id' => $project->id,
    'isPaginated' => false,
  ])
</div>

<div class="page-break">
  <!-- Schedule 3: Anticipated Disbursements -->
  <h3 class="fw-normal" id="sched-3">Schedule 3: Anticipated Disbursements</h3>
  @livewire('reports.rolling-cash-flow.schedule-payment-request', [
    'date' => request()->report_date,
    'endRangeFromNow' => end($rangeFromNow),
    'project_id' => $project->id,
    'isPaginated' => false,
  ])
</div>

<!-- Schedule 4: Anticipated Budget Allocations -->
<h3 class="fw-normal" id="sched-4">Schedule 4: Anticipated Budget Allocations</h3>
@livewire('reports.rolling-cash-flow.schedule-budget-allocations', [
  'date' => request()->report_date,
  'endRangeFromNow' => end($rangeFromNow),
  'project_id' => $project->id,
  'isPaginated' => false,
])
