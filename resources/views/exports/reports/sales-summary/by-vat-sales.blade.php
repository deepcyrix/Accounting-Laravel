<table>
  <thead>
    <tr>
      <th>By VAT Sales Type</th>
      @foreach ($periods['years'] as $year)
        <th>{{ $year }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($vatRows as $row)
      <tr>
        <td>{{ $row['label'] }}</td>
        @foreach ($periods['years'] as $year)
          <td>
            {{ moneyFormat($totalsByYear[$year][$row['key']] ?? 0, true) }}
            &nbsp;
            <div>
              @if(isset($totalsByYear[$year]) && ($totalsByYear[$year][$row['key']] ?? 0) > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
                ( {{ number_format($totalsByYear[$year][$row['key']] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }} )
              @endif
            </div>
          </td>
        @endforeach
      </tr>
    @endforeach
  </tbody>
  <tfoot>
    
    <!-- Subtotal Sales -->
    <tr>
      <td><b> Subtotal Sales </b></td>
      @foreach ($periods['years'] as $year)
        <td>
          <b>
            {{ moneyFormat($totalsByYear[$year]['subtotal_sales'] ?? 0, true) }}
            &nbsp;
            <div>
              @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['subtotal_sales'] > 0)
                ( {{ number_format($totalsByYear[$year]['subtotal_sales'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }} )
              @endif
            </div>
          </b>
        </td>
      @endforeach
    </tr>

    <!-- VAT -->
    <tr>
      <td>VAT</td>
      @foreach ($periods['years'] as $year)
        <td>{{ moneyFormat($totalsByYear[$year]['vat_amount'] ?? 0, true) }}</td>
      @endforeach
    </tr>

    <!-- Total VAT Inc -->
    <tr>
      <td><b>Total VAT Inc</b></td>
      @foreach ($periods['years'] as $year)
        <td><b>{{ moneyFormat($totalsByYear[$year]['total_vat_inc'] ?? 0, true) }}</b></td>
      @endforeach
    </tr>
    
  </tfoot>
</table>