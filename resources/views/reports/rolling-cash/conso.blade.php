<form>
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-view" name="perspective" id="form-perspective">
          @php
            $perspectives = [
              'rolling_cashflow_forecast_perspective' => 'Rolling Cashflow Forecast',
              // 'excluding_vat_perspective' => 'Excluding VAT',
              'inflows_and_outflows_perspective' => 'Inflows & Outflows Only'
            ];
            $selected = request()->perspective ?? 'rolling_cashflow_forecast_perspective';
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>{{ $value }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          @php
            $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
            $selectedPeriod = request()->input('period');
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
      <div class="input-group mb-2">
        <span class="input-group-text">As of:</span>
        <input type="text" name="report_date" class="form-control" 
              value="{{ request()->report_date ?? date('m/d/Y') }}" />
      </div>
    </div>    
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>

<div id="rcff-report-table" class="row">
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
                  <th class="dtheader"><span class="text-muted">*Amounts in PHP</span></th>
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
                      <a target="_blank" href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}">
                        {{ $bankAccount->bank_filter }}
                        {{-- Sample Bank Account --}}
                      </a>
                    </th>
                    @foreach($rangeBefore as $date)
                      <td class="text-end">
                        {{ format2Dec($bankAccount->getPreviousBalanceAttribute($date)) }}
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
                  <td class="subheader fs-5 text-end">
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
                      <b>{{ decimy($balanceSum) }}</b>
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
                    <th class="dtheader text-end">{{ aesDate($date, request()->period) }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-primary">Cash Position/Running Balance</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">{{ moneyFormat($data['previous_balance']) }} </td>
                  @endforeach
                </tr>
                <tr class="sub-total-print single-rule">
                </tr>
                <tr class="sublabel">
                  <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Addition to Cash</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary">Projected Invoice Collections (Schedule 1)</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">{{ decimy($data['invoices']) }}</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary">Other Inflows (Schedule 2)</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">{{ decimy($data['other_inflows']) }}</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print single-rule">
                  <th class="text-primary">Subtotal Expected Available Cash</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">
                      <b>{{ moneyFormat($data['expected_available_cash']) }}</b>
                    </td>
                  @endforeach
                </tr>
                <tr class="sublabel">
                  <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Subtractions from Cash</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary">Forecasted Disbursements (Schedule 3)</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">({{ decimy($data['payment_requests']) }})</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary">Budget Allocations (Schedule 4)</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">({{ decimy($data['budget_allocations']) }})</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print single-rule">
                  <th class="text-primary">Subtotal Expected Disbursements</th>
                  @foreach($rollingCashData as $data)
                    <td class="text-end">
                      <b>({{ decimy($data['expected_disbursements']) }})</b>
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
                        <b>{{ moneyFormat($data['working_capital']) }}</b>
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
      'endRangeFromNow' => end($rangeFromNow)
    ])
    <!-- Schedule 1: Expected Invoice Collections End -->

    <!-- Schedule 2: Expected Other Inflows -->
    <h3 class="fw-normal" id="sched-2">Schedule 2: Expected Other Inflows</h3>
    @livewire('reports.rolling-cash-flow.schedule-other-inflows', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow)
    ])
    <!-- Schedule 2: Expected Other Inflows End -->

    <!-- Schedule 3: Anticipated Disbursements -->
    <h3 class="fw-normal" id="sched-3">Schedule 3: Anticipated Disbursements</h3>
    @livewire('reports.rolling-cash-flow.schedule-payment-request', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow)
    ])
    <!-- Schedule 3: Anticipated Disbursements -->

    <!-- Schedule 4: Anticipated Budget Allocations -->
    <h3 class="fw-normal" id="sched-4">Schedule 4: Anticipated Budget Allocations</h3>
    @livewire('reports.rolling-cash-flow.schedule-budget-allocations', [
      'date' => request()->report_date,
      'endRangeFromNow' => end($rangeFromNow)
    ])
  </div>
  {{-- Expected Inflows/Outflows End --}}
</div>

@push('scripts')
  <script>
    /* Shows and Hides the date fields based on selected option*/
    $(document).ready(function() {
      $('#sel-view-allp').on('select2:select', function(e) {
        var selectedValue = e.params.data.id;
        $('#as-of-date').toggle(selectedValue == '1');
        $('#custom-date-range').toggle(selectedValue == '2');
      });
      $('#sel-view-allp').trigger('select2:select');
    });
  </script>
@endpush
