<table>

  <thead>
    <tr>
      <th>Category</th>
      @foreach ($periods['years'] as $year)
        <th>{{ $year }}</th>
      @endforeach
    </tr>
  </thead>

  <tbody>
    @foreach ($categories as $category)
      <tr>
        <td>
          {{ $category->name }}
        </td>
        @foreach ($periods['years'] as $year)
          @php
            $amount = $totalsByCategoryYear[$category->id][$year] ?? null;
          @endphp
          <td>
            {{ $amount > 0 ? moneyFormat($amount) : '' }}
            &nbsp;
            <div>
              {{ $amount > 0 && $grandTotalPerYear[$year] ? '('.number_format($amount / $grandTotalPerYear[$year] * 100, 2) . '%)' : "" }}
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
          {{ isset($grandTotalPerYear[$year]) && $grandTotalPerYear[$year] > 0 ? moneyFormat($grandTotalPerYear[$year]) : '' }}
          &nbsp;
          <div>
            {{ isset($grandTotalPerYear[$year]) && $grandTotalPerYear[$year] > 0 ? '('.number_format($grandTotalPerYear[$year]/$grandTotalPerYear[$year] * 100, 2). '%)' : ""}}
          </div>
        </td>
      @endforeach
    </tr>
  </tfoot>

</table>