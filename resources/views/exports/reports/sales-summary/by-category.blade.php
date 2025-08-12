<table>
  <thead>
    <tr>
      <th>{{ $custom_report->label_name }}</th>
      @foreach ($periods['years'] as $year)
        <th>{{ $year }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($categories as $category)
      @php
        $hasChildren = $category->children->isNotEmpty();
      @endphp
      <tr>
        <td>
          {{ $category->name }}
        </td>

        @foreach ($periods['years'] as $year)
          @php
            $amount = $groupedSales[$category->code][$year] ?? null;
          @endphp
          <td>
            {{ $amount > 0 ? moneyFormat($amount) : '' }}
            &nbsp;
            <div>
              {{ $amount > 0 && $yearlyTotals[$year] ? "(".number_format($amount / $yearlyTotals[$year] * 100, 2) . '%)' : "" }}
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
        <td>
          <b>
            {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? moneyFormat($yearlyTotals[$year]) : '' }}
            &nbsp;
            <div>
              {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? "(".number_format($yearlyTotals[$year]/$yearlyTotals[$year] * 100, 2). '%)' : ""}}
            </div>
          </b>
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>

@if ($has_breakdowns == true)
  @foreach ($categories as $category)
    @include('exports.reports.sales-summary._partials.parent-category-breakdown', [
      'categories' => $category->children,
      'parent_category' => $category,
      'groupedSales' => $groupedSales,
      'yearlyTotals' => $yearlyTotals,
      'periods' => $periods,
    ])
  @endforeach
@endif