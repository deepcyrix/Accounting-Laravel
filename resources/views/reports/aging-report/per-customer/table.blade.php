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
        <tr>
          <td>
            {{ $item->entry }}
          </td>
          <td class="text-end">
            <div class="mb-3">
              @php
                $current = $item->invoices
                  ->where('due_date', '>=', dateParse(request()->reportDate)->subDays(30))
                  ->sum('total');
              @endphp
              {{  $current > 0 ? numReport($current) : "" }}
            </div>

          </td>
          <td class="text-end">
            @php
              $result = $item->invoices()
                ->where('due_date', '<', dateParse(request()->reportDate)->subDays(30))
                ->where('due_date', '>=', dateParse(request()->reportDate)->subDays(60))
                ->sum('total');
            @endphp
            <div class="mb-3">{{ $result > 0 ? numReport($result) : "" }}</div>
          </td>
          <td class="text-end">
            @php
              $result = $item->invoices()
                ->where('due_date', '<', dateParse(request()->reportDate)->subDays(30))
                ->where('due_date', '>=', dateParse(request()->reportDate)->subDays(60))
                ->sum('total');
            @endphp
            <div class="mb-3">{{ $result > 0 ? numReport($result) : "" }}</div>
          </td>
          <td class="text-end">
            @php
              $result = $item->invoices()
                ->where('due_date', '<', dateParse(request()->reportDate)->subDays(60))
                ->where('due_date', '>=', dateParse(request()->reportDate)->subDays(90))
                ->sum('total');
            @endphp
            <div class="mb-3">{{ $result > 0 ? numReport($result) : "" }}</div>
          </td>
          <td class="text-end">
            @php
              $over = $item->invoices
                ->where('due_date', '<', dateParse(request()->reportDate)->subDays(90))
                ->sum('total');
            @endphp
              {{  $over > 0 ? numReport($over) : "" }}
          </td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt">{{ monefy($item->invoices->sum('total')) }}</div>
            <div class="text-primary fs-6">{{ $grand_total > 0 ? numReport(($item->invoices->sum('total') / $grand_total) * 100,2) : 0 }}%</div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
            @include('_partials.empty-table')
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
