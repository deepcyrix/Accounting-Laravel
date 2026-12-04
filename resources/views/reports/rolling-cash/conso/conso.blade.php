<div id="rcff-report-table" class="row mt-3">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>

  <!-- Cash Position Start -->
  <div section="rolling-cf">

    <!-- Cash Position Report -->
    @if(
      // request()->perspective == 'excluding_vat_perspective' || 
      request()->perspective == 'rolling_cashflow_forecast_perspective' || 
      !request()->perspective)
      <h3 class="fw-normal">1. Cash Position Report</h3>
      <div section="cashpos">
        {{-- <h3 class="fw-normal ps-2 pt-1" style="font-size:1.1em">Cash Position Report</h3> --}}
        <!-- CASH POSITION START-->
        <div class="card mb-3 bg-white">
          <div class="table-responsive">
            <table id="tbl-cash-pos" class="table card-table table-vcenter text-nowrap">
              <thead>
                <tr>
                  <th class="dtheader"><x-sortable-header column="bank_account" label="*Amounts in PHP" /></th>
                  <th class="dtheader"><x-sortable-header column="purpose" label="Bank Account Purpose" /></th>
                  @php sort($rangeBefore) @endphp
                  @foreach($rangeBefore as $date)
                    <th class="dtheader text-end"><x-sortable-header :column="$date" :label="aesDate($date, request()->period)" /></th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                @forelse ($bankAccounts as $bankAccount)
                  <tr>
                    <th class="text-primary fw-normal">
                      <a target="_blank" href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">
                        {{ $bankAccount->bank_filter }}
                        {{-- Sample Bank Account --}}
                      </a>
                    </th>
                    <!-- Bank Account Purpose -->
                    <th class="text-primary fw-normal">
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
                      <b>{{ moneyFormat($balanceSum, true) }}</b>
                    </td>
                  @endforeach
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
          <!-- CASH POSITION END-->
      </div>
    @endif

    <!-- Rolling Cashflow Forecast -->
    @if(
      request()->perspective == 'excluding_vat_perspective' || 
      request()->perspective == 'rolling_cashflow_forecast_perspective' || 
      request()->perspective == 'inflows_and_outflows_perspective' ||
      !request()->perspective
    )
      <div section="rolling-cf">
        <!--  Rolling Cash Flow Forecast Surplus/(Deficit) -->
        <h3 class="fw-normal">
          @if(
            request()->perspective == 'excluding_vat_perspective' || 
            request()->perspective == 'rolling_cashflow_forecast_perspective'
          )
          2. 
          @endif
          Rolling Cash Flow Forecast Surplus/(Deficit)
        </h3>
        <div class="card mb-3">
          <div class="table-responsive">
            <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
              <thead style="background-color: white">
                <tr>
                  <th class="dtheader"></th>
                  @php sort($rangeFromNow) @endphp
                  @foreach($rangeFromNow as $date)
                    <th class="dtheader text-end"><x-sortable-header :column="$date" :label="aesDate($date, request()->period)" /></th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                @php
                  $rollingForecastRowLabels = [
                    'invoices' => 'Projected Invoice Collections (Schedule 1)',
                    'receipts' => 'Advance Collections (Schedule 2)',
                    'other_inflows' => 'Other Inflows (Schedule 3)',
                    'payment_requests' => 'Forecasted Disbursements (Schedule 4)',
                    'budget_allocations' => 'Budget Allocations (Schedule 5)',
                  ];
                @endphp
                <tr>
                  <th class="text-primary">Cash Position/Running Balance</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">{{ moneyFormat($data['previous_balance'], true) }} </td>
                  @endforeach
                </tr>
                <tr class="sub-total-print single-rule">
                </tr>
                <tr class="sublabel">
                  <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
                </tr>
                @foreach($rowOrderAddition as $rowKey)
                  <tr>
                    <th class="text-primary">{{ $rollingForecastRowLabels[$rowKey] }}</th>
                    @foreach($rollingCashData as $data)
                      <td class="text-end">{{ moneyFormat($data[$rowKey], true) }}</td>
                    @endforeach
                  </tr>
                @endforeach
                <tr class="sub-total-print single-rule">
                  <th class="text-primary">Subtotal Expected Available Cash</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">
                      <b>{{ moneyFormat($data['expected_available_cash'], true) }}</b>
                    </td>
                  @endforeach
                </tr>
                <tr class="sublabel">
                  <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Subtractions from Cash</i></span></th>
                </tr>
                @foreach($rowOrderSubtraction as $rowKey)
                  <tr>
                    <th class="text-primary">{{ $rollingForecastRowLabels[$rowKey] }}</th>
                    @foreach($rollingCashData as $data)
                      <td class="text-end">{{ moneyFormat(-abs($data[$rowKey]), true) }}</td>
                    @endforeach
                  </tr>
                @endforeach
                <tr class="sub-total-print single-rule">
                  <th class="text-primary">Subtotal Expected Disbursements</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">
                      <b>{{ moneyFormat(-abs($data['expected_disbursements']), true) }}</b>
                    </td>
                  @endforeach
                </tr>
              </tbody>
              <tfoot class="ar-totals-footer text-end">
                <tr>
                  <th class="subheader fs-5 text-start">
                    Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
                  </th>
                  @foreach($rollingCashData as $data)
                    <td class="ar-total text-end">
                      <span class="text-{{ $data['working_capital'] > 0 ? 'green' : 'pink' }}">
                        <b>{{ moneyFormat($data['working_capital'], true) }}</b>
                      </span>
                    </td>
                  @endforeach
                </tr>
                {{-- <tr><td colspan="6" class=" bg-white"></td></tr> --}}

                <!-- VAT Reserves currently disabled -->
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
                      <td class="text-end">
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
    @endif

  </div>
  <!-- Cash Position End -->

  {{-- Expected Inflows/Outflows Start --}}
  <div section="scheds">
    <!-- Schedule 1: Expected Invoice Collections Start-->
    <h3 class="fw-normal" id="sched-1">Schedule 1: Expected Invoice Collections</h3>
    @livewire('reports.rolling-cash-flow.schedule-invoice-collections', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'categories' => request()->categories
    ])
    <!-- Schedule 1: Expected Invoice Collections End -->

    <!-- Schedule 2: Expected Advance Collections -->
    <h3 class="fw-normal" id="sched-2">Schedule 2: Expected Advance Collections</h3>
    @livewire('reports.rolling-cash-flow.schedule-acknowledgement-receipt', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'categories' => request()->categories
    ])
    <!-- Schedule 2: Expected Other Inflows End -->

    <!-- Schedule 3: Expected Other Inflows -->
    <h3 class="fw-normal" id="sched-2">Schedule 3: Expected Other Inflows</h3>
    @livewire('reports.rolling-cash-flow.schedule-other-inflows', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'categories' => request()->categories
    ])
    <!-- Schedule 3: Expected Other Inflows End -->

    <!-- Schedule 4: Anticipated Disbursements -->
    <h3 class="fw-normal" id="sched-3">Schedule 4: Anticipated Disbursements</h3>
    @livewire('reports.rolling-cash-flow.schedule-payment-request', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'categories' => request()->categories
    ])
    <!-- Schedule 4: Anticipated Disbursements -->

    <!-- Schedule 5: Anticipated Budget Allocations -->
    <h3 class="fw-normal" id="sched-4">Schedule 5: Anticipated Budget Allocations</h3>
    @livewire('reports.rolling-cash-flow.schedule-budget-allocations', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow),
      'categories' => request()->categories
    ])
  </div>
  {{-- Expected Inflows/Outflows End --}}
</div>

@push('scripts')
  {{-- <script>
    /* Shows and Hides the date fields based on selected option*/
    $(document).ready(function() {
      $('#sel-view-allp').on('select2:select', function(e) {
        var selectedValue = e.params.data.id;
        $('#as-of-date').toggle(selectedValue == '1');
        $('#custom-date-range').toggle(selectedValue == '2');
      });
      $('#sel-view-allp').trigger('select2:select');
    });
  </script> --}}
@endpush
