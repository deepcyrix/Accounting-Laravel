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
        <th class="dtheader">By VAT Sales Type</th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">{{ $year }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody class="text-center">
      @foreach ($vatRows as $row)
        <tr>
          <td class="text-primary">{{ $row['label'] }}</td>
          @foreach ($periods['years'] as $year)
            <td class="text-end">
              {{ moneyFormat($totalsByYear[$year][$row['key']] ?? 0, true) }}
              <div class="text-primary fs-6">
                @if(isset($totalsByYear[$year]) && ($totalsByYear[$year][$row['key']] ?? 0) > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
                  {{ number_format($totalsByYear[$year][$row['key']] / $totalsByYear[$year]['subtotal_sales'] * 100, 0) . '%' }}
                @endif
              </div>
            </td>
          @endforeach
        </tr>
      @endforeach

      <!-- Subtotal Sales -->
      <tr class="single-rule">
        <td class="text-primary fw-bold"> <b> Subtotal Sales </b></td>
        @foreach ($periods['years'] as $year)
          <td class="text-end fw-bold">
            <b>
              {{ moneyFormat($totalsByYear[$year]['subtotal_sales'] ?? 0, true) }}
              <div class="text-primary fs-6">
                @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['subtotal_sales'] > 0)
                  {{ number_format($totalsByYear[$year]['subtotal_sales'] / $totalsByYear[$year]['subtotal_sales'] * 100, 0) . '%' }}
                @endif
              </div>
            </b>
          </td>
        @endforeach
      </tr>

      <!-- VAT -->
      <tr>
        <td class="text-primary">VAT</td>
        @foreach ($periods['years'] as $year)
          <td class="text-end">{{ moneyFormat($totalsByYear[$year]['vat_amount'] ?? 0, true) }}</td>
        @endforeach
      </tr>
    </tbody>
    <tfoot class="ar-totals-footer">

      <!-- Total VAT Inc -->
      <tr class="fs-1 text-center">
        <td class="text-primary fw-bold">Total VAT Inc</td>
        @foreach ($periods['years'] as $year)
          <td class="ar-total text-end fw-bold">{{ moneyFormat($totalsByYear[$year]['total_vat_inc'] ?? 0, true) }}</td>
        @endforeach
      </tr>
      
    </tfoot>
  </table>
</div>