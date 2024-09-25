
<table>
  <thead>
    <tr>
      <th>Customer</th>
      <th>Current</th>
      <th>1-30 Days</th>
      <th>31-60 Days</th>
      <th>61-90 Days</th>
      <th>Over 90 Days</th>
      <th>Total</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($customers as $item)
      @php
        $reportDate = dateParse(request()->reportDate);
        $currentx = $item->invoices
          ->where('inv_date', '<=', $reportDate->copy()->toDateString())
          ->where('due_date', '>=', $reportDate->copy()->toDateString())
          ->map(function ($item) use($reportDate) {
            $amount = $item->total - $item->historie->where('date', '<=', $reportDate->copy()->toDateString())->pluck('pivot.amount')->sum();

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
        <td><div>{{ $currentx > 0 ?  numReport($currentx) : '' }}</div></td>
        <td><div>{{ $days30 > 0 ? numReport($days30) : '' }}</div></td>
        <td><div>{{ $days60 > 0 ? numReport($days60) : '' }}</div></td>
        <td><div>{{ $days90 > 0 ? numReport($days90) : '' }}</div></td>
        <td><div>{{ $over90 > 0 ? numReport($over90) : '' }}</div></td>
        <td>
          <div>{{ monefy($grandTotal, getCurrencySymbol()) }}</div>
          <div> &nbsp;({{ $grandTotal > 0 ? number_format(($grandTotal / $grand_total) * 100, 2) : 0 }}%)</div>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="7">
        </td>
      </tr>
    @endforelse
  </tbody>

  <tfoot>
    <tr>
      <td><span>T o t a l </span></td>
      @foreach([$current, $less_thirty, $thirty_sixty, $sixty_ninety, $more_ninety] as $amount)
        <td>
          <div>{{ monefy($amount, getCurrencySymbol()) }}</div>
          <div>
            &nbsp;({{ $unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%)
          </div>
        </td>
      @endforeach
      <td>

        <div>{{ monefy($grand_total, getCurrencySymbol()) }}</div>
        <div>
          &nbsp;({{ $grand_total > 0 ? numReport(($grand_total / $grand_total) * 100,2) : 0 }}%)
        </div>
      </td>
    </tr>
  </tfoot>

</table>
