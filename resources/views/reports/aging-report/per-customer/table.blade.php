<div class="card">
  <div class="table-responsive">
    <table id="ar-per-cust" class="table card-table table-vcenter text-nowrap datatable">
    <thead>
        <tr>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader text-end">Current</th>
          <th class="dtheader text-end">1-30 Days</th>
          <th class="dtheader text-end">31-60 Days</th>
          <th class="dtheader text-end">61-90 Days</th>
          <th class="dtheader text-end">Over 90 Days</th>
          <th id="grand-total" class="dtheader text-end">Total</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($customers as $item)
          @php
            $current = calculateTotalForPeriod($item->invoices, 'current', request()->reportDate);
            $days30 = calculateTotalForPeriod($item->invoices, '30', request()->reportDate);
            $days60 = calculateTotalForPeriod($item->invoices, '60', request()->reportDate);
            $days90 = calculateTotalForPeriod($item->invoices, '90', request()->reportDate);
            $over90 = calculateTotalForPeriod($item->invoices, 'over90', request()->reportDate);
            $grandTotal = $item->invoices->sum('total');
          @endphp

          <tr>
            <td>{{ $item->entry }}</td>
            <td class="text-end"><div class="mb-3">{{ $current > 0 ? numReport($current) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days30 > 0 ? numReport($days30) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days60 > 0 ? numReport($days60) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days90 > 0 ? numReport($days90) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $over90 > 0 ? numReport($over90) : '' }}</div></td>
            <td id="grand-total" class="text-end">
              <div class="ar-total-amt">{{ monefy($grandTotal) }}</div>
              <div class="text-primary fs-6">{{ $grandTotal > 0 ? numReport(($grandTotal / $grandTotal) * 100, 2) : 0 }}%</div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center">
              @include('_partials.empty-with-add')
            </td>
          </tr>
        @endforelse
      </tbody>

      <tfoot class="ar-totals-footer text-end">
        <tr>
          <td class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total me-3">
            <div id="php-amount" class="ar-total-amt">{{ monefy($current) }}</div>
            <div class="text-primary fs-6">
              {{ $current > 0 ? numReport(($current / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
          <td class="ar-total">
            <div id="php-amount" class="ar-total-amt">{{ monefy($less_thirty) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total > 0 ? numReport(($less_thirty / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
          <td class="ar-total">
            <div id="php-amount" class="ar-total-amt">{{ monefy($thirty_sixty) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total > 0 ? numReport(($thirty_sixty / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
          <td class="ar-total">

            <div id="php-amount" class="ar-total-amt">{{ monefy($sixty_ninety) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total > 0 ? numReport(($sixty_ninety / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
          <td class="ar-total">

            <div id="php-amount" class="ar-total-amt">{{ monefy($more_ninety) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total > 0 ? numReport(($more_ninety / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
          <td id="grand-total" class="ar-total">

            <div id="php-amount" class="ar-total-amt">{{ monefy($grand_total) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total > 0 ? numReport(($grand_total / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
        </tr>
      </tfoot>

    </table>
  </div>
  <div class="px-3">
    {!! $customers->render() !!}
  </div>
</div>

@php
function calculateTotalForPeriod($invoices, $period, $reportDate) {
  switch ($period) {
    case 'current':
      return $invoices->where('due_date', '>=', dateParse($reportDate)->subDays(30))->sum('total');
    case '30':
      return $invoices->where('due_date', '<', dateParse($reportDate)->subDays(30))
                      ->where('due_date', '>=', dateParse($reportDate)->subDays(60))
                      ->sum('total');
    case '60':
      return $invoices->where('due_date', '<', dateParse($reportDate)->subDays(60))
                      ->where('due_date', '>=', dateParse($reportDate)->subDays(90))
                      ->sum('total');
    case '90':
      return $invoices->where('due_date', '<', dateParse($reportDate)->subDays(90))->sum('total');
    case 'over90':
      return $invoices->where('due_date', '<', dateParse($reportDate)->subDays(90))->sum('total');
    default:
      return 0;
  }
}
@endphp
