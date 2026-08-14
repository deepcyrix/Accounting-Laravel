@push('styles')
@endpush

<div class="card table-responsive">
  <table id="tbl-rolling-cf" class="table card-table table-fixed-width table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-center">
        <th class="dtheader col-break">
          <x-sortable-header :column="'vendor'" label="By Vendor" />
        </th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">
            <x-sortable-header :column="(string) $year" :label="(string) $year" />
          </th>
        @endforeach
      </tr>
    </thead>
    @php
      // Precompute totals per year for all vendors
      $yearTotals = [];
      foreach ($periods['years'] as $year) {
        $yearTotals[$year] = collect($vendors)->sum(function($vendor) use ($totalsByVendorYear, $year) {
          return $totalsByVendorYear[$vendor->id][$year] ?? 0;
        });
      }
    @endphp
    <tbody>

      @foreach ($paginate_vendors as $vendor)
        <tr>
          <td class="text-primary col-break">
            <a href="{{ route('portal.vendors.show', encrypt($vendor->code)) }}" target="_blank">
              <i class="ti ti-external-link"></i>
              {{ $vendor->entry }}
            </a>
          </td>
          @foreach ($periods['years'] as $year)
            @php
              $vendorTotal = $totalsByVendorYear[$vendor->id][$year] ?? 0;
              $percent = ($yearTotals[$year] > 0) 
                  ? ($vendorTotal / $yearTotals[$year] * 100) 
                  : null;
            @endphp
            <td class="text-end">
              {{ moneyFormat($vendorTotal, true) }}
              <div class="text-primary fs-6">
                {{ $percent != null ? number_format($percent, 2) . '%' : '' }}
              </div>
            </td>
          @endforeach
        </tr>
      @endforeach

    </tbody>
    <tfoot class="ar-totals-footer">

      <tr class="text-end">
        <th class="subheader fs-5 text-end">
          Total
        </th>
        @foreach ($periods['years'] as $year)
          @php
            $percent_footer = ($yearTotals[$year] > 0) 
              ? ($yearTotals[$year] / $yearTotals[$year] * 100) 
              : null;
          @endphp
          <td class="text-end ar-total fw-bold">
            {{ moneyFormat($yearTotals[$year], true) }}
            <div class="text-primary fs-6">
              {{ $percent_footer != null ? number_format($percent_footer, 2) . '%' : '' }}
            </div>
          </td>
        @endforeach
      </tr>

    </tfoot>
  </table>
  <div class="px-3">{{ $paginate_vendors->appends(request()->input())->render() }}</div>
</div>
