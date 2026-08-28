@push('styles')
@endpush

<div class="card table-responsive">
  <table id="tbl-rolling-cf" class="table card-table table-fixed-width table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-center">
        <th class="dtheader">By VAT Sales Type</th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">
            <x-sortable-header :column="(string) $year" :label="(string) $year" />
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @foreach ($vatRows as $row)
        <tr>
          <td class="text-primary">{{ $row['label'] }}</td>
          @foreach ($periods['years'] as $year)
            <td class="text-end">
              {{ moneyFormat($totalsByYear[$year][$row['key']] ?? 0, true) }}
              <div class="text-primary fs-6">
                @if(isset($totalsByYear[$year]) && ($totalsByYear[$year][$row['key']] ?? 0) > 0 && $totalsByYear[$year]['subtotal_sales'] > 0)
                  {{ number_format($totalsByYear[$year][$row['key']] / $totalsByYear[$year]['subtotal_sales'] * 100, 2) . '%' }}
                @endif
              </div>
            </td>
          @endforeach
        </tr>
      @endforeach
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
