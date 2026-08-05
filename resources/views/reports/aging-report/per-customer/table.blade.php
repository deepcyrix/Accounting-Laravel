<div class="card" id="form-printable">
  <div class="table-responsive">
    <table id="ar-per-cust" class="table card-table table-vcenter text-nowrap datatable">
    <thead>
        <tr>
          {{-- <th class="dtheader">@sortablelink('id','Customer')</th> --}}
          <th class="dtheader">
            <x-sortable-custom column="getEntry" label="Customer" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getCurrent" label="Current" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getOneThirty" label="1-30 Days" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getThirtySixty" label="31-60 Days" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getSixtyNinety" label="61-90 Days" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getOverNinety" label="Over 90 Days" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th id="grand-total" class="dtheader text-end">
            <x-sortable-custom column="getGrandTotal" label="Total" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($customers as $item)
          @php
            $reportDate = dateParse(request()->reportDate);
            $currentx = $item->adjusted_currentx - $item->invoices
              ->where('inv_date', '<=', $reportDate->copy())
              ->where('due_date', '>=', $reportDate->copy())
              ->sum('paid_amount');
            $days30 = $item->adjusted_days30 - $item->invoices
              ->where('due_date', '<=', $reportDate->copy()->subDays(1))
              ->where('due_date', '>=', $reportDate->copy()->subDays(30))
              ->sum('paid_amount');
            $days60 = $item->adjusted_days60 - $item->invoices
              ->where('due_date', '<', $reportDate->copy()->subDays(30))
              ->where('due_date', '>=', $reportDate->copy()->subDays(60))
              ->sum('paid_amount');
            $days90 = $item->adjuste_days90 - $item->invoices
              ->where('due_date', '<', $reportDate->copy()->subDays(60))
              ->where('due_date', '>=', $reportDate->copy()->subDays(90))
              ->sum('paid_amount');
            $over90 = $item->adjusted_over90 - $item->invoices
              ->where('inv_date', '<=', $reportDate->copy())
              ->where('due_date', '<', $reportDate->copy()->subDays(90))
              ->sum('paid_amount');
            $grandTotal = $item->adjusted_grandTotal - $item->invoices->sum('paid_amount');
          @endphp
          <tr>
            <td>
              <a href="{{ route('portal.customers.show', encrypt($item->code)) }}" target="_blank">
                {{ $item->entry }} <i class="ti ti-external-link me-2"></i>
              </a>
            </td>
            <td class="text-end"><div class="mb-3">{{ $currentx > 0 ?  numReport($currentx) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days30 > 0 ? numReport($days30) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days60 > 0 ? numReport($days60) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days90 > 0 ? numReport($days90) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $over90 > 0 ? numReport($over90) : '' }}</div></td>
            <td id="grand-total" class="text-end">
              <div class="ar-total-amt">{{ monefy($grandTotal, getCurrencySymbol()) }}</div>
              <div class="text-primary fs-6">{{ $grandTotal > 0 ? number_format(($grandTotal / $grand_total) * 100, 2) : 0 }}%</div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>

      <tfoot class="ar-totals-footer text-end">
        <tr>
          <td class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          @foreach([$current, $less_thirty, $thirty_sixty, $sixty_ninety, $more_ninety] as $amount)
            <td class="ar-total">
              <div class="ar-total-amt">{{ monefy($amount, getCurrencySymbol()) }}</div>
              <div class="text-primary fs-6">
                {{ $unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%
              </div>
            </td>
          @endforeach
          <td id="grand-total" class="ar-total">

            <div id="php-amount" class="ar-total-amt">{{ monefy($grand_total, getCurrencySymbol()) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total > 0 ? numReport(($grand_total / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
        </tr>
      </tfoot>

    </table>
  </div>
  <div class="px-3">
    {!! $customers->appends(request()->input())->render() !!}
  </div>
</div>
