<form id="all-projects-form">
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="report_date" class="form-control" value="{{ request()->report_date ?? date('m/d/Y') }}"/>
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
          {{-- !!!NOTE!!!: Please make every columns sortable :))) Thankies so much! --}}
          <th class="dtheader text-start">Projects</th>
          <th class="dtheader">Actual Invoice Collections</th>
          <th class="dtheader">Actual Other Inflows</th>
          <th class="dtheader">Actual Cash Inflows </th>
          <th class="dtheader">Actual Disbursements </th>
          <th id="grand-total" class="dtheader">Net Cash Flow <br><span class="text-green">Positive</span>/<span class="text-pink">(Negative)</span> </th>
      </thead>
      <tbody class="text-end">
        @foreach($projects as $project)
        <tr>
          <th class="text-primary text-start fw-normal">{{ $project->name }}</th>
          <td>
            {{ numReport($ch[$project->id]) }}
            <div class="text-primary fs-6">
              {{ decimalToPercent($ch[$project->id] / $sumColl) }}
            </div>
          </td>
          <td>
            {{ numReport($ot[$project->id]) }}
            <div class="text-primary fs-6">
              {{ decimalToPercent($ot[$project->id] / $sumOth) }}
            </div>
          </td>
          <td>
            {{ numReport($totalCash[$project->id]) }}
            <div class="text-primary fs-6">
              {{ decimalToPercent($totalCash[$project->id] / $sumCash) }}
            </div>
          </td>
          <td>
            @if($disbursements[$project->id] > 0)
              ({{ numReport($disbursements[$project->id]) }})
            @else
            0
            @endif
            <div class="text-primary fs-6">
              {{ decimalToPercent($disbursements[$project->id] / $sumDisb) }}
            </div>
          </td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt text-{{ $net[$project->id] > 0 ? 'green' : ($net[$project->id] == 0 ? 'yellow' : 'pink') }}">{{ numReport($net[$project->id] > 0? $net[$project->id]:abs($net[$project->id])) }}</div>
            <div class="text-primary fs-6 fw-bold">
              {{ decimalToPercent($net[$project->id] / $sumNet) }}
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
            <div class="ar-total-amt text-{{ repColor($sumColl) }}">{{ numReport($sumColl) }}</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumOth) }}">{{ numReport($sumOth) }}</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumCash) }}">{{ numReport($sumCash) }}</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumDisb) }}">{{ numReport($sumCash) }}</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-{{ repColor($sumNet) }}">{{ numReport($sumNet > 0? $sumNet:abs($sumNet)) }}</div>
            <div class="text-primary fs-6">
              100.00%
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

@push('scripts')
<script>
  $(document).ready(function(){
      $('input[name="report_date"]').on('change', function(){
          $('#all-projects-form').submit();
      });
  });
  </script>
@endpush
