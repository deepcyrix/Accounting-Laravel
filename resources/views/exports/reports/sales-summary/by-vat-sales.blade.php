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
    <!-- VAT Sales --> 
    <tr>
      <td>VAT Sales</td>
      @foreach ($periods['years'] as $year)
        <td>
          {{ moneyFormat($totalsByYear[$year]['vat_sales'] ?? 0, true) }}
          &nbsp;
          <div>
            @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['vat_sales'] > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
              ( {{ number_format($totalsByYear[$year]['vat_sales'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }} )
            @endif
          </div>
        </td>
      @endforeach
    </tr>

    <!-- Zero Rated VAT -->
    <tr>
      <td>Zero Rated VAT</td>
      @foreach ($periods['years'] as $year)
        <td>
          {{ moneyFormat($totalsByYear[$year]['zero_rated'] ?? 0, true) }}
          &nbsp;
          <div>
            @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['zero_rated'] > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
              ( {{ number_format($totalsByYear[$year]['zero_rated'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }} )
            @endif
          </div>
        </td>
      @endforeach
    </tr>
    
    <!-- VAT Exempt -->
    <tr>
      <td> VAT Exempt</td>
      @foreach ($periods['years'] as $year)
        <td>
          {{ moneyFormat($totalsByYear[$year]['vat_exempt'] ?? 0, true) }}
          &nbsp;
          <div>
            @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['vat_exempt'] > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
              ( {{ number_format($totalsByYear[$year]['vat_exempt'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }} )
            @endif
          </div>
        </td>
      @endforeach
    </tr>

    <!-- Non VAT -->
    <tr>
      <td>Non VAT</td>
      @foreach ($periods['years'] as $year)
        <td>
          {{ moneyFormat($totalsByYear[$year]['non_vat'] ?? 0, true) }}
          &nbsp;
          <div>
            @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['non_vat'] > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
              ( {{ number_format($totalsByYear[$year]['non_vat'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }} )
            @endif
          </div>
        </td>
      @endforeach
    </tr>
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