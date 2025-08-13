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
        <th class="dtheader">By Customer</th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">{{ $year }}</th>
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
          <td class="text-primary">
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
