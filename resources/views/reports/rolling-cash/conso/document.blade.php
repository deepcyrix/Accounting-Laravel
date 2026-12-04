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

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }
  .page-break {
    page-break-after: always;
  }

</style>
@include('reports.aging-report.ar-layout')
<!-- Cash Position Report -->
<div class="page-break">
  <h3 class="fw-normal">1. Cash Position Report</h3>
  <div section="cashpos">
    {{-- <h3 class="fw-normal ps-2 pt-1" style="font-size:1.1em">Cash Position Report</h3> --}}
    <!-- CASH POSITION START-->
    <div class="card mb-3 bg-white">
      <div class="table-responsive">
        <table id="tbl-cash-pos" class="table card-table table-vcenter text-nowrap">
          <thead>
            <tr>
              <th class="dtheader"></th>
              <th class="dtheader">Bank Account Purpose</th>
              @php sort($rangeBefore) @endphp
              @foreach($rangeBefore as $date)
                <th class="dtheader text-end">{{ aesDate($date, request()->period) }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @forelse ($bankAccounts as $bankAccount)
              <tr>
                <th class="text-primary fw-normal">
                    {{ $bankAccount->bank_filter }}
                </th>
                <th>
                  {{ $bankAccount->description }}
                </th>
                @foreach($rangeBefore as $date)
                  <td class="text-end">
                    {{ moneyFormat($bankAccount->getPreviousBalanceAttribute($date), true) }}
                  </td>
                @endforeach
              </tr>
            @empty
              <tr>
                <td colspan="7" class="no-entries-print text-muted text-center">No entries to show</td>
              </tr>
            @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr class="">
              <td class="subheader fs-5 text-end" colspan="2">
                  <span class="pe-4">Total</span>
              </td>
              @foreach($rangeBefore as $date)
                @php
                  $balanceSum = 0;
                  foreach ($bankAccounts as $account) {
                    $balanceSum += $account->getPreviousBalanceAttribute($date);
                  }
                  // foreach ($bankAccounts as $account){
                  //   $balanceSum += $account->balances()->where('date','<=', $date)->latest('date')->first()?->balance;
                  // }
                @endphp
                <td class="text-end ar-total">
                  {{ moneyFormat($balanceSum, true) }}
                </td>
              @endforeach
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
      <!-- CASH POSITION END-->
  </div>
</div>

<!-- Rolling Cashflow Forecast -->
<div class="page-break">
  <div section="rolling-cf">
    <!--  Rolling Cash Flow Forecast Surplus/(Deficit) -->
    <h3 class="fw-normal">2. Rolling Cash Flow Forecast Surplus/(Deficit)</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table id="tbl-rolling-cf" class="table table-vcenter text-nowrap">
          <thead style="background-color: white">
            <tr>
              <th class="dtheader"></th>
              @php sort($rangeFromNow) @endphp
              @foreach($rangeFromNow as $date)
                <th class="dtheader text-end">{{ aesDate($date, request()->period) }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            <tr>
              <th class="text-primary text-start">Cash Position/Running Balance</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat($data['previous_balance'], true) }}</td>
              @endforeach
            </tr>
            <tr class="single-rule-bottom">
            </tr>
            <tr class="sublabel">
              <th colspan="1" class="text-start"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
              <th colspan="11"></th>
            </tr>
            <tr>
              <th class="text-primary text-start">Projected Invoice Collections (Schedule 1)</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat($data['invoices'], true) }}</td>
              @endforeach
            </tr>
            <tr>
              <th class="text-primary text-start">Advance Collections (Schedule 2)</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat($data['receipts'], true) }}</td>
              @endforeach
            </tr>
            <tr>
              <th class="text-primary text-start">Other Inflows (Schedule 3)</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat($data['other_inflows'], true) }}</td>
              @endforeach
            </tr>
            <tr class="sub-total-print single-rule">
              <th class="text-primary text-start">Subtotal Expected Available Cash</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat($data['expected_available_cash'], true) }}</td>
              @endforeach
            </tr>
            <tr class="sublabel">
              <th colspan="1" class="text-start"><span class="fw-normal text-muted small pb-0"><i>Anticipated Subtractions from Cash</i></span></th>
              <th colspan="11"></th>
            </tr>
            <tr>
              <th class="text-primary text-start">Forecasted Disbursements (Schedule 4)</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat(-abs($data['payment_requests']), true) }}</td>
              @endforeach
            </tr>
            <tr>
              <th class="text-primary text-start">Budget Allocations (Schedule 5)</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat(-abs($data['budget_allocations']), true) }}</td>
              @endforeach
            </tr>
            <tr class="sub-total-print single-rule">
              <th class="text-primary text-start">Subtotal Expected Disbursements</th>
              @foreach($rollingCashData as $data)
                <td class="text-end">{{ moneyFormat(-abs($data['expected_disbursements']), true) }}</td>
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
                <td class="text-end">
                  <span class="text-{{ $data['working_capital'] > 0 ? 'green' : 'pink' }}">
                    {{ moneyFormat($data['working_capital'], true) }}
                  </span>
                </td>
              @endforeach
            </tr>
            {{-- <tr><td colspan="6" class=" bg-white"></td></tr> --}}


            {{-- @if(request()->perspective == 'excluding_vat_perspective')
              <tr class="sublabel text-start">
                <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Less</i></span></th>
              </tr>
              <tr>
                <th class="text-primary text-start">VAT Collection Reserves</th>
                @foreach($rollingCashData as $data)
                  <td class="text-end">({{ decimy($data['vat_reserves']) }})</td>
                @endforeach
              </tr>

              <tr>
                <th class="subheader fs-5 text-start">Funds Available for Working Capital</th>
                @foreach($rollingCashData as $data)
                  <td class="ar-total">
                    <span class="text-{{ $data['working_capital'] > 0 ? 'green' : 'pink' }}">
                      {{ decimy($data['working_capital']) }}
                    </span>
                  </td>
                @endforeach
              </tr>
            @endif --}}
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

<div section="scheds">
  <div class="page-break">
    <!-- Schedule 1: Projected Invoice Collections -->
    <h3 class="fw-normal" id="sched-1">Schedule 1: Projected Invoice Collections</h3>
    @livewire('reports.rolling-cash-flow.schedule-invoice-collections', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'isPaginated' => false,
      'categories' => request()->categories
    ])
  </div>

  <div class="page-break">
    <!-- Schedule 2: Advance Collections -->
    <h3 class="fw-normal" id="sched-2">Schedule 2: Advance Collections</h3>
    @livewire('reports.rolling-cash-flow.schedule-acknowledgement-receipt', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'isPaginated' => false,
      'categories' => request()->categories
    ])
  </div>

  <div class="page-break">
    <!-- Schedule 3: Other Inflows -->
    <h3 class="fw-normal" id="sched-2">Schedule 3: Other Inflows</h3>
    @livewire('reports.rolling-cash-flow.schedule-other-inflows', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'isPaginated' => false,
      'categories' => request()->categories
    ])
  </div>

  <div class="page-break">
    <!-- Schedule 4: Forecasted Disbursements -->
    <h3 class="fw-normal" id="sched-3">Schedule 4: Forecasted Disbursements</h3>
    @livewire('reports.rolling-cash-flow.schedule-payment-request', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'isPaginated' => false,
      'categories' => request()->categories
    ])
  </div>

  <!-- Schedule 5: Budget Allocations -->
  <h3 class="fw-normal" id="sched-4">Schedule 5: Budget Allocations</h3>
  @livewire('reports.rolling-cash-flow.schedule-budget-allocations', [
    'date' => request()->report_date,
    'endRangeFromNow' => end($rangeFromNow),
    'isPaginated' => false,
    'categories' => request()->categories
  ])
</div>
