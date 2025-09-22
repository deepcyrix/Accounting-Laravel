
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
@include('reports.aging-report.ar-layout')
<div class="page-break">
  <div class="card">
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
          <td class="text-end">{{ moneyFormat($data['previous_balance']) }}</td>
        @endforeach
      </tr>
      <tr class="single-rule-bottom">
      </tr>
      <tr class="sublabel">
        <th colspan="1" class="text-start"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
        <th colspan="11"></th>
      </tr>
      <tr>
        <th class="text-start fw-normal ps-4">Projected Invoice Collections (Schedule 1)</th>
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
      <tr class="sub-total-print single-rule">
        <th class="text-primary text-start ps-4">Subtotal Expected Available Cash</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">
            <b>{{ moneyFormat($data['expected_available_cash']) }}</b>
          </td>
        @endforeach
      </tr>
      <tr class="sublabel">
        <th colspan="1" class="text-start"><span class="fw-normal text-muted small pb-0"><i>Anticipated Subtractions from Cash</i></span></th>
        <th colspan="11"></th>
      </tr>
      <tr>
        <th class="text-primary text-start ps-4">Forecasted Disbursements (Schedule 3)</th>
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
      <tr class="sub-total-print single-rule">
        <th class="text-primary text-start ps-4">Subtotal Expected Disbursements</th>
        @foreach($rollingCashData as $data)
          <td class="text-end">
            <b>({{ decimy($data['expected_disbursements']) }})</b>
          </td>
        @endforeach
      </tr>
    </tbody>
    <tfoot class="ar-totals-footer text-end">
      <tr>
        <th class="subheader fs-3 text-start">
          <b>
            Rolling Cash Flow Forecast <br><span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
          </b>
        </th>
        @foreach($rollingCashData as $data)
          <td class="ar-total text-end">
            <span class="text-{{ $data['working_capital'] > 0 ? 'green' : 'pink' }}">
              <b>{{ moneyFormat($data['working_capital']) }}</b>
            </span>
          </td>
        @endforeach
      </tr>
    </tfoot>
  </table>
  </div>
  
</div>

<div class="page-break">
  <!-- Schedule 1: Expected Invoice Collections -->
  <h3 class="fw-normal" id="sched-1">Schedule 1: Expected Invoice Collections</h3>
  @livewire('reports.rolling-cash-flow.schedule-invoice-collections', [
    'date' => request()->report_date,
    'endRangeFromNow' => end($rangeFromNow),
    'project_id' => $project->id,
    'isPaginated' => false,
    'categories' => request()->categories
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
    'categories' => request()->categories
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
    'categories' => request()->categories
  ])
</div>

<!-- Schedule 4: Anticipated Budget Allocations -->
<h3 class="fw-normal" id="sched-4">Schedule 4: Anticipated Budget Allocations</h3>
@livewire('reports.rolling-cash-flow.schedule-budget-allocations', [
  'date' => request()->report_date,
  'endRangeFromNow' => end($rangeFromNow),
  'project_id' => $project->id,
  'isPaginated' => false,
  'categories' => request()->categories
])
