<table>
  <thead>
    <tr>
      <th>By Customer</th>
      @foreach ($periods['years'] as $year)
        <th>{{ $year }}</th>
      @endforeach
    </tr>
  </thead>
  @php
    // Precompute totals per year for all customers
    $yearTotals = [];
    foreach ($periods['years'] as $year) {
      $yearTotals[$year] = collect($customers)->sum(function($customer) use ($totalsByCustomerYear, $year) {
        return $totalsByCustomerYear[$customer->id][$year] ?? 0;
      });
    }
  @endphp
  <tbody>

    @foreach ($paginate_customers as $customer)
      <tr>
        <td>
          {{ $customer->entry }}
        </td>
        @foreach ($periods['years'] as $year)
          @php
            $customerTotal = $totalsByCustomerYear[$customer->id][$year] ?? 0;
            $percent = ($yearTotals[$year] > 0) 
                ? ($customerTotal / $yearTotals[$year] * 100) 
                : null;
          @endphp
          <td>
            {{ moneyFormat($customerTotal, true) }}
            &nbsp;
            <div>
              {{ $percent != null ? "(".number_format($percent, 2) . '%)' : '' }}
            </div>
          </td>
        @endforeach
      </tr>
    @endforeach

  </tbody>
  <tfoot>

    <tr>
      <th>
        <b>
        Total
        </b>
      </th>
      @foreach ($periods['years'] as $year)
        @php
          $percent_footer = ($yearTotals[$year] > 0) 
            ? ($yearTotals[$year] / $yearTotals[$year] * 100) 
            : null;
        @endphp
        <td>
          <b>
          {{ moneyFormat($yearTotals[$year], true) }}
          &nbsp;
          <div>
            {{ $percent_footer != null ? "(".number_format($percent_footer, 2) . '%)' : '' }}
          </div>
          </b>
        </td>
      @endforeach
    </tr>

  </tfoot>
</table>