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
          <option value="1"
          {{ request()->report_date !== null ? 'selected' : '' }}>
            As of Date
          </option>
          <option value="2"
          {{ request()->period_range !== null ? 'selected' : '' }}>
            Custom Date Range
          </option>
        </select>
      </div>
    </div>
    {{-- As of Date --}}
    <div class="col-auto ps-2">
      <div id="as-of-date" class="input-icon range-date" style="display: {{ request()->date_view != 1 ? 'none' : 'block' }};">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="report_date" class="form-control" value="{{ request()->report_date ?? date('m/d/Y') }}"
        {{ request()->date_view != 1 ? 'disabled' : '' }}/>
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
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered" data-sortable>
      <thead style="background-color: white">
        <tr class="text-end">
          <th class="dtheader text-start cursor-pointer">Projects <i class="ti ti-arrows-sort"></i></th>
          <th class="dtheader cursor-pointer">Actual Invoice Collections <i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">a</span></th>
          {{-- <th class="dtheader cursor-pointer">Actual Invoice CWT<i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">a</span></th> --}}
          <th class="dtheader cursor-pointer">Actual Other Inflows <i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">b</span></th>
          <th class="dtheader cursor-pointer">Actual Cash Inflows <i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">c = a + b </span></th>
          <th class="dtheader cursor-pointer">Actual Disbursements <i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">d</span></th>
          <th id="grand-totalx" class="dtheader sorter-1 cursor-pointer">Net Cash Flow <i class="ti ti-arrows-sort"></i><span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><br><span class="text-muted fw-normal fw-4 text-lowercase">Net Cash Flow = c - d </span></th>
      </thead>
      <tbody class="text-end">
        @foreach($projects as $project)
        <tr>
          <th class="text-primary text-start fw-normal">
            <a href="{{ route('portal.projects.show', encrypt($project->code)) }}" target="_blank">
              {{ $project->name }}
            </a>
          </th>
          <td data-value="{{ $ch[$project->id] }}">
            {{ numReportCashFlow($ch[$project->id]) }}
            <div class="text-primary fs-6">
              {{ $sumColl > 0? decimalToPercent($ch[$project->id] / $sumColl) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- <td data-value="{{ $cwt[$project->id] }}">
            {{ numReportCashFlow($cwt[$project->id]) }}
            <div class="text-primary fs-6">
              {{ $sumCwt > 0? decimalToPercent($cwt[$project->id] / $sumCwt) : decimalToPercent(0) }}
            </div>
          </td> --}}
          <td data-value="{{ $ot[$project->id] }}">
            {{ numReportCashFlow($ot[$project->id]) }}
            <div class="text-primary fs-6">
              {{ $sumOth > 0 ? decimalToPercent($ot[$project->id] / $sumOth) : decimalToPercent(0) }}
            </div>
          </td>
          <td data-value="{{ $totalCash[$project->id] }}">
            {{ numReportCashFlow($totalCash[$project->id]) }}
            <div class="text-primary fs-6">
              {{ $sumCash > 0 ? decimalToPercent($totalCash[$project->id] / $sumCash) : decimalToPercent(0) }}
            </div>
          </td>
          <td data-value="{{ $disbursements[$project->id] }}">
            @if($disbursements[$project->id] > 0)
              ({{ numReportCashFlow($disbursements[$project->id]) }})
            @else
            0
            @endif
            <div class="text-primary fs-6">
              {{ $sumDisb > 0 ? decimalToPercent($disbursements[$project->id] / $sumDisb) : decimalToPercent(0) }}
            </div>
          </td>
          <td id="grand-total" class="text-end" data-value="{{ $net[$project->id] }}">
            <div class="ar-total-amt text-{{ repColor($net[$project->id]) }}">
              @if($net[$project->id] > 0)
                {{ numReportCashFlow($net[$project->id]) }}
              @else
                @if($net[$project->id] == 0)
                  0
                @else
                  ({{ numReportCashFlow(abs($net[$project->id])) }})
                @endif
              @endif
            </div>
            <div class="text-primary fs-6 fw-bold">
              {{ $sumNet > 0 ? decimalToPercent($net[$project->id] / $sumNet) : decimalToPercent(0) }}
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
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumColl) }}">{{ numReportCashFlow($sumColl) }}</div>
            <div class="text-primary fs-6">
              {{ $sumColl > 0 ? decimalToPercent($sumColl / $sumColl) : decimalToPercent(0) }}
            </div>
          </td>
          {{-- <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumCwt) }}">{{ numReportCashFlow($sumCwt) }}</div>
            <div class="text-primary fs-6">
              {{ $sumCwt > 0 ? decimalToPercent($sumCwt / $sumCwt) : decimalToPercent(0) }}
            </div>
          </td> --}}
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumOth) }}">{{ numReportCashFlow($sumOth) }}</div>
            <div class="text-primary fs-6">
              {{ $sumOth > 0 ? decimalToPercent($sumOth / $sumOth) : decimalToPercent(0) }}
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumCash) }}">{{ numReportCashFlow($sumCash) }}</div>
            <div class="text-primary fs-6">
              {{ $sumCash > 0 ? decimalToPercent($sumCash / $sumCash) : decimalToPercent(0) }}
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumDisb) }}">{{ numReportCashFlow($sumDisb) }}</div>
            <div class="text-primary fs-6">
              {{ $sumDisb > 0 ? decimalToPercent($sumDisb / $sumDisb) : decimalToPercent(0) }}
            </div>
          </td>
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumNet) }}">
              @if($sumNet > 0)
                {{ numReportCashFlow($sumNet) }}
              @else
                {{ $sumNet == 0? '0': '('. numReportCashFlow(abs($sumNet)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $sumNet > 0 ? decimalToPercent($sumNet / $sumNet) : decimalToPercent(0) }}
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

@push('scripts')
<script src="{{ asset('doi/js/scripts/interface/plugins/sortable.min.js') }}"></script>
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
