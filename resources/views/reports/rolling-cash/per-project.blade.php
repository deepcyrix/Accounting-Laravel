<form>
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-project" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Project:</span>
        </span>
        <select class="sel-project tblr-input-round" name="project">
          @foreach($projects as $projectx)
            <option
              value="{{ $projectx->code }}"
              {{ request()->project == $projectx->code ? 'selected' : '' }}
            >
              {{ $projectx->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
    {{-- <div class="col-auto ps-2">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round" name="select-view">
          <option value="p1">Inflow & Outflow</option>
          <option value="p2">Excluding VAT</option>
        </select>
      </div>
    </div> --}}
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          @php
            $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
            $selectedPeriod = request()->period;
          @endphp

          @foreach($periods as $periodx)
            <option {{ $selectedPeriod == $periodx ? 'selected' : '' }}>{{ $periodx }}</option>
          @endforeach
        </select>
      </div>
    </div>
    {{-- <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range }}" />
      </div>
    </div> --}}
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="report_date" class="form-control" value="{{ request()->report_date ?? date('m/d/Y') }}"/>
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>
{{-- <h3 class="fw-normal mb-3">Rolling Cash Flow Forecast (Per Project)</h3> --}}
<div id="rcff-report-table">
  <h3 class="project-label">{{ $project->name }}</h3>
  <div class="card mb-4 ps-0">
    <div class="table-responsive">
      <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead style="background-color: white">
          <tr class="text-end py-1">
            <th class="dtheader text-start"><span class="text-muted">*Amounts in PHP</span></th>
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
          <tr class="sub-total-print single-rule-bottom">
          </tr>
          <tr class="sublabel text-start">
            <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
          </tr>
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-1">Projected Invoice Collections (Schedule 1)</a></th>
            @foreach($rollingCashData as $data)
              <td class="text-end">{{ decimy($data['invoices']) }}</td>
            @endforeach
          </tr>
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-2">Other Inflows (Schedule 2)</a></th>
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
          <tr class="sublabel text-start">
            <th colspan="12" class="pb-1 ps-4"><span class="fw-normal text-muted small"><i>Anticipated Subtractions from Cash</i></span></th>
          </tr>
          <tr>
            <th class="text-primary text-start ps-4"><a href="#sched-3">Forecasted Disbursements (Schedule 3)</a></th>
            @foreach($rollingCashData as $data)
              <td class="text-end">({{ decimy($data['payment_requests']) }})</td>
            @endforeach
          </tr>
          <tr>
            <th class="text-primary text-start ps-4"><a href="#sched-4">Budget Allocations (Schedule 4)</a></th>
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
            <th class="subheader fs-5 text-start ps-4">
              Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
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
</div>

<div>
  <!-- Schedule 1: Expected Invoice Collections -->
  <h3 class="fw-normal" id="sched-1">Schedule 1: Expected Invoice Collections</h3>
  @livewire('reports.rolling-cash-flow.schedule-invoice-collections', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'project_id' => $project->id
  ])
  <!-- Schedule 2: Expected Other Inflows -->
  <h3 class="fw-normal" id="sched-2">Schedule 2: Expected Other Inflows</h3>
  @livewire('reports.rolling-cash-flow.schedule-other-inflows', [
    'date' => request()->report_date,
    'endRangeFromNow' => end($rangeFromNow),
    'project_id' => $project->id
  ])

  <!-- Schedule 3: Anticipated Disbursements -->
  <h3 class="fw-normal" id="sched-3">Schedule 3: Anticipated Disbursements</h3>
  @livewire('reports.rolling-cash-flow.schedule-payment-request', [
    'date' => request()->report_date,
    'endRangeFromNow' => end($rangeFromNow),
    'project_id' => $project->id
  ])

  <!-- Schedule 4: Anticipated Budget Allocations -->
  <h3 class="fw-normal" id="sched-4">Schedule 4: Anticipated Budget Allocations</h3>
  @livewire('reports.rolling-cash-flow.schedule-budget-allocations', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'project_id' => $project->id
    ])
</div>
