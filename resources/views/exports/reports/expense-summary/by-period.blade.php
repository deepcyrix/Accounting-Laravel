<table>
  <thead>
    <tr>
      <th>By Period</th>
      @foreach ($periods['years'] as $year)
        <th>{{ $year }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @if ($groupedValues->isEmpty())
      <tr>
        <td colspan="{{ $periods['years']->count() + 1 }}">
          No Entry Found
        </td>
      </tr>
    @else
      @foreach ($periods['months'] as $month)
        <tr>
          <td>{{ $month }}</td>
          @foreach ($periods['years'] as $year)
            @php
              $key = "$year-$month";
              $amount = $groupedValues[$key] ?? null;
            @endphp
            <td>
              {{ $amount > 0 ? moneyFormat($amount) : '' }}
              &nbsp;
              <div>
                {{ $amount > 0 && $yearlyTotals[$year] ? '('.number_format($amount/$yearlyTotals[$year] * 100, 2) . '%)' : "" }}
              </div>
            </td>
          @endforeach
        </tr>
      @endforeach
    @endif
  </tbody>
  <tfoot>
    <tr>
      <th>
        Total
      </th>
      @foreach ($periods['years'] as $year)
        <td>
          {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? moneyFormat($yearlyTotals[$year]) : '' }}
          &nbsp;
          <div>
            {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? '('.number_format($yearlyTotals[$year]/$yearlyTotals[$year] * 100, 2). '%)' : ""}}
          </div>
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>
