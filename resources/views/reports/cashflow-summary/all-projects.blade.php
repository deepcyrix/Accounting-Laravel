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
          <option value="as_of_date"
          {{ request()->report_date !== null ? 'selected' : '' }}>
            As of Date
          </option>
          <option value="custom_date_range"
          {{ request()->period_range !== null ? 'selected' : '' }}>
            Custom Date Range
          </option>
        </select>
      </div>
    </div>
    {{-- As of Date --}}
    <div class="col-auto ps-2">
      <div id="as-of-date" class="input-icon range-date" style="display: {{ request()->date_view != 'as_of_date' ? 'none' : 'block' }};">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="report_date" class="form-control" value="{{ request()->report_date ?? date('m/d/Y') }}"
        {{ request()->date_view != 'as_of_date' ? 'disabled' : '' }}/>
      </div>
    </div>
    {{-- Custom Date Range --}}
    <div class="col-auto">
      <div id="custom-date-range" class="input-icon range-date" style="display: {{ request()->date_view != 2 ? 'none' : 'block' }};">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range }}" 
        {{ request()->date_view != 2 ? 'disabled' : ''}}/>
      </div>
    </div>
  </div>
</form>
<h3 class="fw-normal mt-3 mb-3">Cash Flow Summary (All Projects - As of {{ date('F d, Y', strtotime($endDate)) }})</h3>
<div class="card mt-3 mb-4">
  <div class="table-responsive">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered">
      <thead style="background-color: white">
        <tr class="text-end">
          <th class="dtheader text-start cursor-pointer">
            {{-- Projects --}}
            @sortablelink('name', 'Project')
          </th>
          <th class="dtheader cursor-pointer">
            <x-sortable-custom column="getActualInvoiceCollection" label=" Actual Invoice Collections" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">a</span>
          </th>
          {{-- <th class="dtheader cursor-pointer">Actual Invoice CWT<i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">a</span></th> --}}
          <th class="dtheader cursor-pointer">
            <x-sortable-custom column="getActualOtherInflow" label=" Actual Other Inflows" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">b</span>
          </th>
          <th class="dtheader cursor-pointer">
            <x-sortable-custom column="getActualCashInflow" label=" Actual Cash Inflows" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">c = a + b </span>
          </th>
          <th class="dtheader cursor-pointer">
            <x-sortable-custom column="getActualDisbursement" label=" Actual Disbursements" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">d</span>
          </th>
          <th id="grand-totalx" class="dtheader sorter-1 cursor-pointer">
            <x-sortable-custom column="getNetCashFlow" label="Net Cash Flow <span class='ms-1 text-green'>+</span>/<span class='text-pink'>(-)</span>" direction="{{ request()->get('direction') }}"></x-sortable-custom>
            {{-- <br> --}}
            <span class="text-muted fw-normal fw-4 text-lowercase">Net Cash Flow = c - d </span>
          </th>
        </tr>
      </thead>
      <tbody class="text-end">
        @foreach($projects as $project)
          <tr>
            {{-- Projects --}}
            <td class="text-primary text-start fw-normal">
              <a href="{{ route('portal.projects.show', encrypt($project->code)) }}" target="_blank">
                {{ $project->name }}
              </a>
            </td>
            {{-- Actual Invoice Collections --}}
            <td data-value="{{ $actual_invoice_collections[$project->id] }}">
              {{ numReportCashFlow($actual_invoice_collections[$project->id]) }}
              <div class="text-primary fs-6">
                {{ $sumActualInvoiceCollections > 0? decimalToPercent($actual_invoice_collections[$project->id] / $sumActualInvoiceCollections) : decimalToPercent(0) }}
              </div>
            </td>
            {{-- Actual Other Inflows --}}
            <td data-value="{{ $actual_other_inflows[$project->id] }}">
              {{ numReportCashFlow($actual_other_inflows[$project->id]) }}
              <div class="text-primary fs-6">
                {{ $sumActualOtherInflow > 0 ? decimalToPercent($actual_other_inflows[$project->id] / $sumActualOtherInflow) : decimalToPercent(0) }}
              </div>
            </td>
            {{-- Actual Cash Inflows --}}
            <td data-value="{{ $actual_cash_inflows[$project->id] }}">
              {{ numReportCashFlow($actual_cash_inflows[$project->id]) }}
              <div class="text-primary fs-6">
                {{ $sumActualCashInflow > 0 ? decimalToPercent($actual_cash_inflows[$project->id] / $sumActualCashInflow) : decimalToPercent(0) }}
              </div>
            </td>
            {{-- Actual Disbursements --}}
            <td data-value="
            {{ $actual_disbursements[$project->id] }}
            ">
              @if($actual_disbursements[$project->id] > 0)
                ({{ numReportCashFlow($actual_disbursements[$project->id]) }})
              @else
              0
              @endif
              <div class="text-primary fs-6">
                {{ $sumActualDisbursements > 0 ? decimalToPercent($actual_disbursements[$project->id] / $sumActualDisbursements) : decimalToPercent(0) }}
              </div>
            </td>
            {{-- Net Cash Flow --}}
            <td id="grand-total" class="text-end" data-value="
            {{ $net_cash_flow[$project->id] }}
            ">
              <div class="ar-total-amt text-{{ repColor($net_cash_flow[$project->id]) }}">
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
              <div class="text-primary fs-6 fw-bold">
                {{ $sumNetCashFlow > 0 ? decimalToPercent($net_cash_flow[$project->id] / $sumNetCashFlow) : decimalToPercent(0) }}
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        <tr>
          {{-- Projects --}}
          <td class="subheader fs-5">
           TOTAL <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
          </td>
          {{-- Actual Invoice Collections --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumActualInvoiceCollections) }}">{{ numReportCashFlow($sumActualInvoiceCollections) }}</div>
            <div class="text-primary fs-6">
              {{ $sumActualInvoiceCollections > 0 ? decimalToPercent($sumActualInvoiceCollections / $sumActualInvoiceCollections) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Other Inflows --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumActualOtherInflow) }}">{{ numReportCashFlow($sumActualOtherInflow) }}</div>
            <div class="text-primary fs-6">
              {{ $sumActualOtherInflow > 0 ? decimalToPercent($sumActualOtherInflow / $sumActualOtherInflow) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Cash Inflows --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumActualCashInflow) }}">{{ numReportCashFlow($sumActualCashInflow) }}</div>
            <div class="text-primary fs-6">
              {{ $sumActualCashInflow > 0 ? decimalToPercent($sumActualCashInflow / $sumActualCashInflow) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Actual Disbursements --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumActualDisbursements) }}">{{ numReportCashFlow($sumActualDisbursements) }}</div>
            <div class="text-primary fs-6">
              {{ $sumActualDisbursements > 0 ? decimalToPercent($sumActualDisbursements / $sumActualDisbursements) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- Net Cash Flow --}}
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumNetCashFlow) }}">
              @if($sumNetCashFlow > 0)
                {{ numReportCashFlow($sumNetCashFlow) }}
              @else
                {{ $sumNetCashFlow == 0? '0': '('. numReportCashFlow(abs($sumNetCashFlow)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $sumNetCashFlow > 0 ? decimalToPercent($sumNetCashFlow / $sumNetCashFlow) : decimalToPercent(0) }}
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

@push('scripts')
{{-- <script src="{{ asset('doi/js/scripts/interface/plugins/sortable.min.js') }}"></script> --}}
<script defer>
  $(document).ready(function() {
    $('.sorter-1').trigger('click');
  });
</script>
<script>
  $(document).ready(function(){
    $('#grand-total').click();
    $('input[name="report_date"]').on('change', function(){
        $('#all-projects-form').submit();
    });
    $('input[name="period_range"]').on('change', function(){
        $('#all-projects-form').submit();
    });
  });

  $(document).ready(function() {
    $('#sel-view-allp').trigger('change');
    $('#sel-view-allp').on('change', function(e) {
      var selectedValue = $(this).find(':selected').val();
      $('#as-of-date').toggle(selectedValue == '1');
      $('#custom-date-range').toggle(selectedValue == '2');
      
      $('input[name="report_date"]').prop('disabled', selectedValue != '1');
      $('input[name="period_range"]').prop('disabled', selectedValue != '2');
    });
  });
</script>
@endpush
