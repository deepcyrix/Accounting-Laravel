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

<div class="card table-responsive">
  <table id="tbl-rolling-cf" class="table card-table table-fixed-width table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-center">
        <th class="dtheader col-break">By Vendor</th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">{{ $year }}</th>
        @endforeach
      </tr>
    </thead>
    @php
      // Precompute totals per year for all vendors
      $yearTotals = [];
      foreach ($periods['years'] as $year) {
        $yearTotals[$year] = collect($vendors)->sum(function($vendor) use ($totalsByVendorYear, $year) {
          return $totalsByVendorYear[$vendor->id][$year] ?? 0;
        });
      }
    @endphp
    <tbody>

      @foreach ($paginate_vendors as $vendor)
        <tr>
          <td class="text-primary col-break">
            {{ $vendor->entry }}
          </td>
          @foreach ($periods['years'] as $year)
            @php
              $vendorTotal = $totalsByVendorYear[$vendor->id][$year] ?? 0;
              $percent = ($yearTotals[$year] > 0) 
                  ? ($vendorTotal / $yearTotals[$year] * 100) 
                  : null;
            @endphp
            <td class="text-end">
              {{ moneyFormat($vendorTotal, true) }}
              <div class="text-primary fs-6">
                {{ $percent != null ? number_format($percent, 2) . '%' : '' }}
              </div>
            </td>
          @endforeach
        </tr>
      @endforeach

    </tbody>
    <tfoot class="ar-totals-footer">

      <tr class="text-end">
        <th class="subheader fs-5 text-end">
          Total
        </th>
        @foreach ($periods['years'] as $year)
          @php
            $percent_footer = ($yearTotals[$year] > 0) 
              ? ($yearTotals[$year] / $yearTotals[$year] * 100) 
              : null;
          @endphp
          <td class="text-end ar-total fw-bold">
            {{ moneyFormat($yearTotals[$year], true) }}
            <div class="text-primary fs-6">
              {{ $percent_footer != null ? number_format($percent_footer, 2) . '%' : '' }}
            </div>
          </td>
        @endforeach
      </tr>

    </tfoot>
  </table>
</div>