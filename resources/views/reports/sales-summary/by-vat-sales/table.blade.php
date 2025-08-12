@push('styles')
  <style>
    tfoot.ar-totals-footer td { padding:0.6em !important; }
    tfoot.ar-totals-footer td.ar-total, 
    tbody.ar-totals-footer td.ar-total { 
      border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
      border-bottom: 4px double var(--tblr-primary);
      margin: 20px;
      padding: 20px;
    }
    table#ar-per-cust th, 
    tfoot.ar-totals-footer td.ar-total, 
    tbody.ar-totals-footer td.ar-total { 
      border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
      border-bottom: 4px double var(--tblr-primary);
      margin: 20px;
      padding: 20px;
    }
    td#grand-total {
      border-left: 2px solid #ededed/*#f3f2f5*//*#8cb3cc*/;
      background: #fbfdff/*#f7fdff*//*#fafafa*//*#fcfcfc*//*#f9fcff*/;
    }
  </style>
@endpush

<div class="card table-responsive">
  <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-center">
        <th class="dtheader">By VAT Sales Type</th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">{{ $year }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      <!-- VAT Sales --> 
      <tr>
        <td class="text-primary">VAT Sales</td>
        @foreach ($periods['years'] as $year)
          <td class="text-end">
            {{ moneyFormat($totalsByYear[$year]['vat_sales'] ?? 0, true) }}
            <div class="text-primary fs-6">
              @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['vat_sales'] > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
                {{ number_format($totalsByYear[$year]['vat_sales'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }}
              @endif
            </div>
          </td>
        @endforeach
      </tr>

      <!-- Zero Rated VAT -->
      <tr>
        <td class="text-primary">Zero Rated VAT</td>
        @foreach ($periods['years'] as $year)
          <td class="text-end">
            {{ moneyFormat($totalsByYear[$year]['zero_rated'] ?? 0, true) }}
            <div class="text-primary fs-6">
              @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['zero_rated'] > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
                {{ number_format($totalsByYear[$year]['zero_rated'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }}
              @endif
            </div>
          </td>
        @endforeach
      </tr>
      
      <!-- VAT Exempt -->
      <tr>
        <td class="text-primary"> VAT Exempt</td>
        @foreach ($periods['years'] as $year)
          <td class="text-end">
            {{ moneyFormat($totalsByYear[$year]['vat_exempt'] ?? 0, true) }}
            <div class="text-primary fs-6">
              @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['vat_exempt'] > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
                {{ number_format($totalsByYear[$year]['vat_exempt'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }}
              @endif
            </div>
          </td>
        @endforeach
      </tr>

      <!-- Non VAT -->
      <tr>
        <td class="text-primary">Non VAT</td>
        @foreach ($periods['years'] as $year)
          <td class="text-end">
            {{ moneyFormat($totalsByYear[$year]['non_vat'] ?? 0, true) }}
            <div class="text-primary fs-6">
              @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['non_vat'] > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
                {{ number_format($totalsByYear[$year]['non_vat'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }}
              @endif
            </div>
          </td>
        @endforeach
      </tr>
    </tbody>
    <tfoot class="ar-totals-footer">
      
      <!-- Subtotal Sales -->
      <tr class="sub-total-print single-rule fs-5 pe-2">
        <td class="text-primary fw-bold"> Subtotal Sales</td>
        @foreach ($periods['years'] as $year)
          <td class="text-end fw-bold">
            {{ moneyFormat($totalsByYear[$year]['subtotal_sales'] ?? 0, true) }}
            <div class="text-primary fs-6">
              @if(isset($totalsByYear[$year]) && $totalsByYear[$year]['subtotal_sales'] > 0)
                {{ number_format($totalsByYear[$year]['subtotal_sales'] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }}
              @endif
            </div>
          </td>
        @endforeach
      </tr>

      <!-- VAT -->
      <tr class="fs-5">
        <td class="text-primary">VAT</td>
        @foreach ($periods['years'] as $year)
          <td class="text-end">{{ moneyFormat($totalsByYear[$year]['vat_amount'] ?? 0, true) }}</td>
        @endforeach
      </tr>

      <!-- Total VAT Inc -->
      <tr class="fs-5">
        <td class="text-primary fw-bold">Total VAT Inc</td>
        @foreach ($periods['years'] as $year)
          <td class="ar-total text-end fw-bold">{{ moneyFormat($totalsByYear[$year]['total_vat_inc'] ?? 0, true) }}</td>
        @endforeach
      </tr>
      
    </tfoot>
  </table>
</div>
