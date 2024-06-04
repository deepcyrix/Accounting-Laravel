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
    <div class="col-auto ms-2">
      <div id="sel-view-allpx" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Forecast Range:</span>
        </span>
        {{-- <div id="reportrange" class="form-control pull-right" >
          <i class="fa fa-calendar"></i>&nbsp;
          <span></span> <i class="fa fa-caret-down"></i>
        </div> --}}
        <div id="reportrange" class="input-icon range-date">
          <span class="input-icon-addon">
           <i class="ti ti-calendar"></i>
          </span>
          <input type="text" name="forecast_range" class="form-control" value="{{ request()->forecast_range }}" />
        </div>
        {{-- <select class="sel-view tblr-input-round w-sel-view-allp" name="forecast_period">
          <option value="1w" @selected(request()->forecast_period == '1w')>1 Week</option>
          <option value="2w" @selected(request()->forecast_period == '2w')>2 Weeks</option>
          <option value="3w" @selected(request()->forecast_period == '3w')>3 Weeks</option>
          <option value="1m" @selected(request()->forecast_period == '1m')>1 Month</option>
          <option value="2m" @selected(request()->forecast_period == '2m')>2 Months</option>
          <option value="3m" @selected(request()->forecast_period == '3m')>3 Months</option>
          <option value="6m" @selected(request()->forecast_period == '6m')>6 Months</option>
        </select> --}}
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>
<h3 class="fw-normal mt-3 mb-3">Rolling Cash Flow Forecast (All Projects - As of {{ date('F d, Y', strtotime($endDate)) }})</h3>
<div class="card mt-3 mb-4">
  <div class="table-responsive">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered" data-sortable>
      <thead style="background-color: white">
        <tr class="text-end">
          {{-- !!!NOTE!!!: Please make every columns sortable :))) Thankies so much! --}}
          <th class="dtheader text-start">Projects</th>
          <th class="dtheader">Actual Invoice Collections <br><span class="text-muted fw-normal fw-4 text-lowercase">a</span></th>
          <th class="dtheader">Actual Other Inflows <br><span class="text-muted fw-normal fw-4 text-lowercase">b</span></th>
          <th class="dtheader">Actual Cash Inflows <br><span class="text-muted fw-normal fw-4 text-lowercase">c = a + b</span></th>
          <th class="dtheader">Actual Disbursements <br><span class="text-muted fw-normal fw-4 text-lowercase">d</span></th>
          <th id="grand-total" class="dtheader cursor-pointer">Net Cash Flow <i class="ti ti-arrows-sort"></i><span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><br><span class="text-muted fw-normal fw-4 text-lowercase">Net Cash Flow (e) = c - d </span></th>
          <th class="dtheader">Expected Inflows <br><span class="text-muted fw-normal fw-4 text-lowercase">f</span></th>
          <th class="dtheader">Expected Outflows <br><span class="text-muted fw-normal fw-4 text-lowercase">g</span></th>
          <th id="grand-total" class="dtheader cursor-pointer" data-sorted-direction="descending">Cash Flow Forecast <i class="ti ti-arrows-sort"></i><span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><!--br><span class="text-green">Positive</span>/<span class="text-pink">(Negative)</span--><br><span class="text-muted fw-normal fw-4 text-lowercase">Cash Flow Forecast (h) = (e + f) - g </span></th>
          {{-- <th id="grand-total" class="dtheader">Cash Flow Forecast<br><span class="text-green">Positive</span>/<span class="text-pink">(Negative)</span> </th> --}}
      </thead>
      <tbody class="text-end">
        @foreach($projects as $project)
        <tr>
          <th class="text-primary text-start fw-normal">{{ $project->name }}</th>
          <td data-value="{{ $ch[$project->id] }}">
            {{ numReport($ch[$project->id]) }}
            <div class="text-primary fs-6">
              {{ $sumColl > 0? decimalToPercent($ch[$project->id] / $sumColl) : decimalToPercent(0) }}
            </div>
          </td>
          <td data-value="{{ $ot[$project->id] }}">
            {{ numReport($ot[$project->id]) }}
            <div class="text-primary fs-6">
              {{ $sumOth > 0 ? decimalToPercent($ot[$project->id] / $sumOth) : decimalToPercent(0) }}
            </div>
          </td>
          <td data-value="{{ $totalCash[$project->id] }}">
            {{ numReport($totalCash[$project->id]) }}
            <div class="text-primary fs-6">
              {{ $sumCash > 0 ? decimalToPercent($totalCash[$project->id] / $sumCash) : decimalToPercent(0) }}
            </div>
          </td>
          <td data-value="{{ $disbursements[$project->id] }}">
            @if($disbursements[$project->id] > 0)
              ({{ numReport($disbursements[$project->id]) }})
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
          <td data-value="{{ $fot[$project->id] }}">
            {{ numReport($fot[$project->id]) }}
            <div class="text-primary fs-6">
              {{ $sumFoth > 0 ? decimalToPercent($fot[$project->id] / $sumFoth) : decimalToPercent(0) }}
            </div>
          </td>
          <td data-value="{{ $fba[$project->id] }}">
            @if($fba[$project->id] > 0)
              ({{ numReport($fba[$project->id]) }})
            @else
            0
            @endif
            <div class="text-primary fs-6">
              {{ $sumFba > 0 ? decimalToPercent($fba[$project->id] / $sumFba) : decimalToPercent(0) }}
            </div>
          </td>
          <td id="grand-total" class="text-end" data-value="{{ $cffc[$project->id] }}">
            <div class="ar-total-amt text-{{ repColor($cffc[$project->id]) }}">
              @if($cffc[$project->id] > 0)
                {{ numReport($cffc[$project->id]) }}
              @else
                @if($cffc[$project->id] == 0)
                  0
                @else
                  ({{ numReport(abs($cffc[$project->id])) }})
                @endif
              @endif
            </div>
            <div class="text-primary fs-6 fw-bold">
              {{ $sumCffc > 0 ? decimalToPercent($cffc[$project->id] / $sumCffc) : decimalToPercent(0) }}
            </div>
          </td>
        </tr>
        @endforeach
        {{-- <tr>
          <th class="text-primary text-start fw-normal">Cavite-Makati Skyway</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(1,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">4,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.40%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">8,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.60%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Cedar Ridge Estates</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(3,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">2,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.20%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">8,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.60%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Equipment Deployment Program</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(5,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-yellow">0</div>
            <div class="text-primary fs-6 fw-bold">0.00%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-pink">(7,000,000)</div>
            <div class="text-primary fs-6 fw-bold">0.60%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Harmony Hills</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(4,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">1,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.10%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-pink">(7,000,000)</div>
            <div class="text-primary fs-6 fw-bold">0.60%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Pinecrest Meadows</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(4,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">1,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.10%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">2,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.10%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Resource Management and Distribution</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-pink">(2,000,000)</div>
            <div class="text-primary fs-6 fw-bold">-2.00%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">2,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.10%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Skyline Heights</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(3,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">2,000,000</div>
            <div class="text-primary fs-6 fw-bold fw-bold">0.20%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-pink">(3,000,000)</div>
            <div class="text-primary fs-6 fw-bold">0.10%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Sunrise Meadows</th>
          <td>3,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>2,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>5,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(4,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">1,000,000</div>
            <div class="text-primary fs-6 fw-bold fw-bold">0.10%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-pink">(3,000,000)</div>
            <div class="text-primary fs-6 fw-bold">0.10%</div>
          </td>
        </tr>
        <tr>
          <th class="text-primary text-start fw-normal">Steel Supply Replenishments</th>
          <td>8,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>10,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>18,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(20,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-pink">(2,000,000)</div>
            <div class="text-primary fs-6 fw-bold">-2.00%</div>
          </td>
          <td>13,000,000<div class="text-primary fs-6">0.00%</div></td>
          <td>(7,000,000)<div class="text-primary fs-6">0.00%</div></td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-green">8,000,000</div>
            <div class="text-primary fs-6 fw-bold">0.60%</div>
          </td>
        </tr> --}}
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        <tr>
          <th class="subheader fs-5">
           TOTAL <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
          </th>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumColl) }}">{{ numReport($sumColl) }}</div>
            <div class="text-primary fs-6">
              {{ $sumColl > 0 ? decimalToPercent($sumColl / $sumColl) : decimalToPercent(0) }}
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumOth) }}">{{ numReport($sumOth) }}</div>
            <div class="text-primary fs-6">
              {{ $sumOth > 0 ? decimalToPercent($sumOth / $sumOth) : decimalToPercent(0) }}
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumCash) }}">{{ numReport($sumCash) }}</div>
            <div class="text-primary fs-6">
              {{ $sumCash > 0 ? decimalToPercent($sumCash / $sumCash) : decimalToPercent(0) }}
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumDisb) }}">{{ numReport($sumDisb) }}</div>
            <div class="text-primary fs-6">
              {{ $sumDisb > 0 ? decimalToPercent($sumDisb / $sumDisb) : decimalToPercent(0) }}
            </div>
          </td>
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
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumFoth) }}">
              @if($sumFoth > 0)
                {{ numReport($sumFoth) }}
              @else
                {{ $sumFoth == 0? '0': '('. numReport(abs($sumFoth)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $sumFoth > 0 ? decimalToPercent($sumFoth / $sumFoth) : decimalToPercent(0) }}
            </div>
          </td>
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumFba) }}">
              @if($sumFba > 0)
                {{ numReport($sumFba) }}
              @else
                {{ $sumFba == 0? '0': '('. numReport(abs($sumFba)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $sumFba > 0 ? decimalToPercent($sumFba / $sumFba) : decimalToPercent(0) }}
            </div>
          </td>
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumCffc) }}">
              @if($sumCffc > 0)
                {{ numReport($sumCffc) }}
              @else
                {{ $sumCffc == 0? '0': '('. numReport(abs($sumCffc)) .')' }}
              @endif
            </div>
            <div class="text-primary fs-6">
              {{ $sumCffc > 0 ? decimalToPercent($sumCffc / $sumCffc) : decimalToPercent(0) }}
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

@push('scripts')
<script src="{{ asset('doi/js/scripts/interface/plugins/sortable.min.js') }}"></script>
{{-- <script>
  $(document).ready(function(){
    $('#grand-total').click();
    $('input[name="report_date"]').on('change', function(){
        $('#all-projects-form').submit();
    });
    $('input[name="period_range"]').on('change', function(){
        $('#all-projects-form').submit();
    });
  });
</script> --}}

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