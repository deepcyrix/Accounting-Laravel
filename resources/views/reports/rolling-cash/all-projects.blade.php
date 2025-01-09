<form id="all-projects-form">
  @csrf
  <div class="d-flex my-3">
    {{-- Select Options --}}
    <div class="col-auto">
      <div id="sel-view-allp" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Date View:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-view-allp" name="date_view">
          <option value="1">As of Date</option>
          <option value="2">Custom Date Range</option>
        </select>
      </div>
    </div>
    {{-- As of Date --}}
    <div class="col-auto ps-2">
      <div id="as-of-date" class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="report_date" class="form-control" value="{{ request()->report_date ?? date('m/d/Y') }}"/>
      </div>
    </div>
    {{-- Custom Date Range --}}
    <div class="col-auto">
      <div id="custom-date-range" class="input-icon range-date" style="display: none;">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range }}" />
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>
<div class="row">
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
          {{-- !!!NOTE!!!: Please make every columns sortable :))) Thankies so much! --}}
          <th class="dtheader text-start">@sortablelink('name', 'Projects')</th>
          <th class="dtheader">
            <x-sortable-custom column="getActualInvoiceCollection" label=" Actual Invoice Collections" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            <span class="text-muted fw-normal fw-4 text-lowercase">a</span>
          </th>
          <th class="dtheader">
            <x-sortable-custom column="getActualOtherInflow" label=" Actual Other Inflows" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            <span class="text-muted fw-normal fw-4 text-lowercase">b</span>
          </th>
          <th class="dtheader">
            <x-sortable-custom column="getActualCashInflow" label=" Actual Cash Inflows" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            <span class="text-muted fw-normal fw-4 text-lowercase">c = a + b</span></th>
          <th class="dtheader">
            <x-sortable-custom column="getActualDisbursement" label=" Actual Disbursements" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            <span class="text-muted fw-normal fw-4 text-lowercase">d</span>
          </th>
          <th id="grand-total" class="dtheader cursor-pointer">
            <x-sortable-custom column="getNetCashFlow" label="Net Cash Flow" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            <span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><br><span class="text-muted fw-normal fw-4 text-lowercase">Net Cash Flow (e) = c - d </span>
          </th>
          <th class="dtheader">
            <x-sortable-custom column="getExpectedInflow" label="Expected Inflows" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            <span class="text-muted fw-normal fw-4 text-lowercase">f</span>
          </th>
          <th class="dtheader">
            <x-sortable-custom column="getExpectedOutflow" label="Expected Outflows" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            <span class="text-muted fw-normal fw-4 text-lowercase">g</span></th>
          <th id="grand-total" class="dtheader sorter-1">
            <x-sortable-custom column="getCashFlowForecast" label="Cash Flow Forecast" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            <span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><br><span class="text-muted fw-normal fw-4 text-lowercase">Cash Flow Forecast (h) = (e + f) - g </span></th>
      </thead>
      <tbody class="text-end">
        @foreach($projects as $project)
        <tr>
          {{-- Projects --}}
          <td class="text-primary text-start fw-normal">
            <a class="show-record" href="{{ route('portal.projects.show', encrypt($project?->code)) }}" target="_blank">
              {{ $project?->code }}
            </a>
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
  </div>
</div>

@push('scripts')
<script defer>
  $(document).ready(function() {
    $('.sorter-1').trigger('click');
  });
</script>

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