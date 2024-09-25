<div class="card" id="form-printable">
  <div class="table-responsive">
    <table id="ar-per-cust" class="table card-table table-vcenter text-nowrap datatable">
    <thead>
        <tr>
          <th class="dtheader">@sortablelink('customer_id','Customer')</th>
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
            $reportDate = dateParse(request()->reportDate);
            $currentx = $item->invoices
              ->where('inv_date', '<=', $reportDate->copy()->toDateString())
              ->where('due_date', '>=', $reportDate->copy()->toDateString())
              ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                return $amount;
              })
              ->sum();
            $days30 = $item->invoices
                      ->where('inv_date', '<=', $reportDate->copy()->toDateString())
                      ->where('due_date', '<=', $reportDate->copy()->subDays(1)->toDateString())
                      ->where('due_date', '>=', $reportDate->copy()->subDays(30)->toDateString())
                      ->map(function ($item) use($reportDate) {
                        $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                        return $amount;
                      })
                      ->sum();
            $days60 = $item->invoices
                      ->where('inv_date', '<=', $reportDate->copy()->toDateString())
                      ->where('due_date', '<', $reportDate->copy()->subDays(30)->toDateString())
                      ->where('due_date', '>=', $reportDate->copy()->subDays(60)->toDateString())
                      ->map(function ($item) use($reportDate) {
                        $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                        return $amount;
                      })
                      ->sum();
            $days90 = $item->invoices
                      ->where('inv_date', '<=', $reportDate->copy()->toDateString())
                      ->where('due_date', '<', $reportDate->copy()->subDays(60)->toDateString())
                      ->where('due_date', '>=', $reportDate->copy()->subDays(90)->toDateString())
                      ->map(function ($item) use($reportDate) {
                        $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                        return $amount;
                      })
                      ->sum();
            $over90 = $item->invoices
                      ->where('inv_date', '<=', $reportDate->copy()->toDateString())
                      ->where('due_date', '<', $reportDate->copy()->subDays(90)->toDateString())
                      ->map(function ($item) use($reportDate) {
                        $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                        return $amount;
                      })
                      ->sum();
            $grandTotal = $item->invoices
              ->where('inv_date', '<=', $reportDate->copy()->toDateString())
              ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

                return $amount;
              })->sum();
          @endphp

          <tr>
            <td>{{ $item->entry }}</td>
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
    {!! $customers->render() !!}
  </div>
</div>
