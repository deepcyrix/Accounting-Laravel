<table>
  <thead>
    <tr>
      <th>
        <b> Breakdown of {{ $parent_category->name }} </b>
      </th>
      @foreach ($periods['years'] as $year)
        <th>
          {{-- {{ $year }} --}}
        </th>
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
</table>

@foreach ($categories as $category)
  @php
    $hasChildren = $category->children->isNotEmpty();
  @endphp
  @if ($hasChildren)
    @include('exports.reports.sales-summary._partials.parent-category-breakdown', [
      'categories' => $category->children,
      'parent_category' => $category,
      'groupedSales' => $groupedSales,
      'yearlyTotals' => $yearlyTotals,
      'periods' => $periods,
    ])
  @endif
@endforeach