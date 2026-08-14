@push('styles')
@endpush

<div class="card table-responsive">
  <table id="tbl-rolling-cf" class="table card-table table-fixed-width table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-center">
        <th class="dtheader col-break">
          <x-sortable-header :column="'customer'" label="By Customer" :default="'customer'" />
        </th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">
            <x-sortable-header :column="(string) $year" :label="(string) $year" />
          </th>
        @endforeach
      </tr>
    </thead>
    @php
      // Precompute totals per year for all customers
      $yearTotals = [];
      foreach ($periods['years'] as $year) {
        $yearTotals[$year] = collect($customers)->sum(function($customer) use ($totalsByCustomerYear, $year) {
          return $totalsByCustomerYear[$customer->id][$year] ?? 0;
        });
      }
    @endphp
    <tbody>

      @foreach ($paginate_customers as $customer)
        <tr>
          <td class="text-primary col-break">
            <a href="{{ route('portal.customers.show', encrypt($customer->code)) }}" target="_blank">
              <i class="ti ti-external-link"></i>
              {{ $customer->entry }}
            </a>
          </td>
          @foreach ($periods['years'] as $year)
            @php
              $customerTotal = $totalsByCustomerYear[$customer->id][$year] ?? 0;
              $percent = ($yearTotals[$year] > 0) 
                  ? ($customerTotal / $yearTotals[$year] * 100) 
                  : null;
            @endphp
            <td class="text-end">
              {{ moneyFormat($customerTotal, true) }}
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
  <div class="px-3">{{ $paginate_customers->appends(request()->input())->render() }}</div>
</div>
