<table>
  <thead>
    <tr>
      <th>By Vendor</th>
      @foreach ($periods['years'] as $year)
        <th>{{ $year }}</th>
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
        <td>
          {{ $vendor->entry }}
        </td>
        @foreach ($periods['years'] as $year)
          @php
            $vendorTotal = $totalsByVendorYear[$vendor->id][$year] ?? 0;
            $percent = ($yearTotals[$year] > 0) 
                ? ($vendorTotal / $yearTotals[$year] * 100) 
                : null;
          @endphp
          <td>
            {{ moneyFormat($vendorTotal, true) }}
            &nbsp;
            <div>
              {{ $percent != null ? '('.number_format($percent, 2) . '%)' : '' }}
            </div>
          </td>
        @endforeach
      </tr>
    @endforeach

  </tbody>
  <tfoot>

    <tr>
      <th>
        Total
      </th>
      @foreach ($periods['years'] as $year)
        @php
          $percent_footer = ($yearTotals[$year] > 0) 
            ? ($yearTotals[$year] / $yearTotals[$year] * 100) 
            : null;
        @endphp
        <td>
          {{ moneyFormat($yearTotals[$year], true) }}
          &nbsp;
          <div>
            {{ $percent_footer != null ? '('.number_format($percent_footer, 2) . '%)' : '' }}
          </div>
        </td>
      @endforeach
    </tr>

  </tfoot>
</table>