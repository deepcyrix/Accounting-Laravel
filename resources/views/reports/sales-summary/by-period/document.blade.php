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

  .ar-total-amt {
      font-weight: bold;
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
<div class="card mb-3 bg-white">
  <div class="table-responsive">
    <table id="tbl-cash-pos" class="table card-table table-vcenter table-fixed-width text-nowrap">
      <thead>
        <tr class="text-primary">
          <th class="dtheader">By Period</th>
          @foreach ($periods['years'] as $year)
            <th class="dtheader text-end">{{ $year }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody class="text-center">
        @if ($groupedSales->isEmpty())
          <tr>
            <td colspan="{{ $periods['years']->count() + 1 }}" class="text-center">
              @include('_partials.empty-state')
            </td>
          </tr>
        @else
          @foreach ($periods['months'] as $month)
            <tr>
              <td class="text-primary">{{ $month }}</td>
              @foreach ($periods['years'] as $year)
                @php
                  $key = "$year-$month";
                  $amount = $groupedSales[$key] ?? null;
                @endphp
                <td class="text-end">
                  {{ $amount > 0 ? moneyFormat($amount) : '' }}
                  <div class="text-primary fs-6">
                    {{ $amount > 0 && $yearlyTotals[$year] ? number_format($amount/$yearlyTotals[$year] * 100, 2) . '%' : "" }}
                  </div>
                </td>
              @endforeach
            </tr>
          @endforeach
        @endif
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        <tr>
          <th class="subheader fw-bold text-end">
            Total
          </th>
          @foreach ($periods['years'] as $year)
            <td class="ar-total fw-bold">
              {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? moneyFormat($yearlyTotals[$year]) : '' }}
              <div class="text-primary fs-6">
                {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? number_format($yearlyTotals[$year]/$yearlyTotals[$year] * 100, 2). '%' : ""}}
              </div>
            </td>
          @endforeach
        </tr>
      </tfoot>
    </table>
  </div>
</div>
