<div class="row mt-3">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
<h3 class="fw-normal mt-3 mb-3">Rolling Cash Flow Forecast (All Projects - As of {{ date('F d, Y', strtotime($endDate)) }})</h3>
<div class="card mt-3 mb-4">
  <div class="table-responsive">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered">
      <thead style="background-color: white">
        <tr class="text-end">
          <th class="dtheader text-start">
            <x-sortable-header column="name" label="Projects" />
          </th>
          <th class="dtheader">
            <x-sortable-header column="getActualInvoiceCollection" label="Actual Invoice Collections <br><span class=&quot;text-muted fw-normal fw-4 text-lowercase&quot;>a</span>" />
          </th>
          <th class="dtheader">
            <x-sortable-header column="getActualOtherInflow" label="Actual Other Inflows <br><span class=&quot;text-muted fw-normal fw-4 text-lowercase&quot;>b</span>" />
          </th>
          <th class="dtheader">
            <x-sortable-header column="getActualCashInflow" label="Actual Cash Inflows <br><span class=&quot;text-muted fw-normal fw-4 text-lowercase&quot;>c = a + b</span>" />
          </th>
          <th class="dtheader">
            <x-sortable-header column="getActualDisbursement" label="Actual Disbursements <br><span class=&quot;text-muted fw-normal fw-4 text-lowercase&quot;>d</span>" />
          </th>
          <th id="grand-total" class="dtheader">
            <x-sortable-header column="getNetCashFlow" label="Net Cash Flow <span class=&quot;ms-1 text-green&quot;>+</span>/<span class=&quot;text-pink&quot;>(-)</span> <br><span class=&quot;text-muted fw-normal fw-4 text-lowercase&quot;>Net Cash Flow (e) = c - d</span>" />
          </th>
          <th class="dtheader">
            <x-sortable-header column="getExpectedInflow" label="Expected Inflows <br><span class=&quot;text-muted fw-normal fw-4 text-lowercase&quot;>f</span>" />
          </th>
          <th class="dtheader">
            <x-sortable-header column="getExpectedOutflow" label="Expected Outflows <br><span class=&quot;text-muted fw-normal fw-4 text-lowercase&quot;>g</span>" />
          </th>
          <th id="grand-total" class="dtheader">
            <x-sortable-header column="getCashFlowForecast" label="Cash Flow Forecast <span class=&quot;ms-1 text-green&quot;>+</span>/<span class=&quot;text-pink&quot;>(-)</span> <br><span class=&quot;text-muted fw-normal fw-4 text-lowercase&quot;>Cash Flow Forecast (h) = (e + f) - g</span>" />
          </th>
      </thead>
      <tbody class="text-end">
        @foreach($projects as $project)
        <tr>
          {{-- Projects --}}
          <td class="text-primary text-start fw-normal">
            <a class="show-record" href="{{ route('portal.projects.show', encrypt($project?->code)) }}" target="_blank">
              {{ $project?->name }}
            </a>
          </td>
          {{-- Actual Invoice Collections --}}
          <td>
            {{ numReport($project->total_invoice_actuals) }}
            <div class="text-primary fs-6">
              {{ $grand_total_invoice_actuals > 0? decimalToPercent($project->total_invoice_actuals / $grand_total_invoice_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Other Inflows --}}
          <td>
            {{ numReport($project->total_other_inflow_actuals) }}
            <div class="text-primary fs-6">
              {{ $grand_total_other_inflow_actuals > 0 ? decimalToPercent($project->total_other_inflow_actuals / $grand_total_other_inflow_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Cash Inflows --}}
          <td>
            {{ numReport($project->actual_cash_inflows) }}
            <div class="text-primary fs-6">
              {{ $grand_actual_cash_inflows > 0 ? decimalToPercent($project->actual_cash_inflows / $grand_actual_cash_inflows) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Disbursements --}}
          <td>
            {{ moneyFormat($project->actual_disbursements, true) }}
            <div class="text-primary fs-6">
              {{ $grand_total_payment_request_actuals > 0 ? decimalToPercent($project->actual_disbursements / $grand_total_payment_request_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Net Cash Flow --}}
          <td id="grand-total" data-value="{{ $project->net_flow }}">
            <div class="ar-total-amt text-{{ repColor($project->net_flow) }}">
              @if($project->net_flow > 0)
                {{ numReport($project->net_flow) }}
              @else
                @if($project->net_flow == 0)
                  0
                @else
                  ({{ numReport(abs($project->net_flow)) }})
                @endif
              @endif
            </div>
            <div class="text-primary fs-6 fw-bold">
              {{ $grand_net_flow > 0 ? decimalToPercent($project->net_flow / $grand_net_flow) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Expected Inflows --}}
          <td data-value="{{ $project->expected_inflows }}">
            {{ numReport($project->expected_inflows) }}
            <div class="text-primary fs-6">
              {{ $grand_expected_inflows > 0 ? decimalToPercent($project->expected_inflows / $grand_expected_inflows) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Expected Outflows --}}
          <td data-value="{{ $project->expected_outflows }}">
            {{ moneyFormat($project->expected_outflows, true) }}
            <div class="text-primary fs-6">
              {{ $grand_expected_outflows > 0 ? decimalToPercent($project->expected_outflows / $grand_expected_outflows) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Cash Flow Forecast --}}
          <td id="grand-total" class="text-end" data-value="{{ $project->cash_flow_forecast }}">
            <div class="ar-total-amt text-{{ repColor($project->cash_flow_forecast) }}">
              @if($project->cash_flow_forecast > 0)
                {{ numReport($project->cash_flow_forecast) }}
              @else
                @if($project->cash_flow_forecast == 0)
                  0
                @else
                  ({{ numReport(abs($project->cash_flow_forecast)) }})
                @endif
              @endif
            </div>
            <div class="text-primary fs-6 fw-bold">
              {{ $grand_cash_flow_forecast > 0 ? decimalToPercent($project->cash_flow_forecast / $grand_cash_flow_forecast) : decimalToPercent(0) }}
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
            <div class="ar-total-amt text-{{ repColor($grand_total_invoice_actuals) }}">{{ numReport($grand_total_invoice_actuals) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total_invoice_actuals > 0 ? decimalToPercent($grand_total_invoice_actuals / $grand_total_invoice_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Other Inflows --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_total_other_inflow_actuals) }}">{{ numReport($grand_total_other_inflow_actuals) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total_other_inflow_actuals > 0 ? decimalToPercent($grand_total_other_inflow_actuals / $grand_total_other_inflow_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Cash Inflows --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_actual_cash_inflows) }}">{{ numReport($grand_actual_cash_inflows) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_actual_cash_inflows > 0 ? decimalToPercent($grand_actual_cash_inflows / $grand_actual_cash_inflows) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Disbursements --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_total_payment_request_actuals) }}">{{ numReport($grand_total_payment_request_actuals) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total_payment_request_actuals > 0 ? decimalToPercent($grand_total_payment_request_actuals / $grand_total_payment_request_actuals) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Net Cash Flow --}}
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_net_flow) }}">
              @if($grand_net_flow > 0)
                {{ numReport($grand_net_flow) }}
              @else
                {{ $grand_net_flow == 0? '0': '('. numReport(abs($grand_net_flow)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $grand_net_flow > 0 ? decimalToPercent($grand_net_flow / $grand_net_flow) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Expected Inflows --}}
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_expected_inflows) }}">
              @if($grand_expected_inflows > 0)
                {{ numReport($grand_expected_inflows) }}
              @else
                {{ $grand_expected_inflows == 0? '0': '('. numReport(abs($grand_expected_inflows)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $grand_expected_inflows > 0 ? decimalToPercent($grand_expected_inflows / $grand_expected_inflows) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Expected Outflows --}}
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_expected_outflows) }}">
              @if($grand_expected_outflows > 0)
                {{ numReport($grand_expected_outflows) }}
              @else
                {{ $grand_expected_outflows == 0? '0': '('. numReport(abs($grand_expected_outflows)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $grand_expected_outflows > 0 ? decimalToPercent($grand_expected_outflows / $grand_expected_outflows) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Cash Flow Forecast --}}
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($grand_cash_flow_forecast) }}">
              @if($grand_cash_flow_forecast > 0)
                {{ numReport($grand_cash_flow_forecast) }}
              @else
                {{ $grand_cash_flow_forecast == 0? '0': '('. numReport(abs($grand_cash_flow_forecast)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $grand_cash_flow_forecast > 0 ? decimalToPercent($grand_cash_flow_forecast / $grand_cash_flow_forecast) : decimalToPercent(0) }}
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
  <div class="p-2">
    {!! $projects->appends(request()->input())->render() !!}
  </div>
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