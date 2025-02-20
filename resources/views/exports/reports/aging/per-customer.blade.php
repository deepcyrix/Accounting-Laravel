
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
        $reportDate = dateParse($reportDate);
        $currentx = $item->invoices
          ->where('inv_date', '<=', $reportDate->copy())
          ->where('due_date', '>=', $reportDate->copy())
          ->map(function ($item) use($reportDate) {
            $allocatedAmount = $item->histories
                ->where('date', '<=', $reportDate->copy())
                ->sum('pivot.amount');

            $remainingAmount = $item->total - $allocatedAmount;
            $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
    
            return $remainingAmount - $taxOnHand;
          })
          ->sum();
        $days30 = $item->invoices
                  ->where('inv_date', '<=', $reportDate->copy())
                  ->where('due_date', '<=', $reportDate->copy()->subDays(1))
                  ->where('due_date', '>=', $reportDate->copy()->subDays(30))
                  ->map(function ($item) use($reportDate) {
                    $allocatedAmount = $item->histories
                        ->where('date', '<=', $reportDate->copy())
                        ->sum('pivot.amount');
        
                    $remainingAmount = $item->total - $allocatedAmount;
                    $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
            
                    return $remainingAmount - $taxOnHand;
                  })
                  ->sum();
        $days60 = $item->invoices
                  ->where('inv_date', '<=', $reportDate->copy())
                  ->where('due_date', '<', $reportDate->copy()->subDays(30))
                  ->where('due_date', '>=', $reportDate->copy()->subDays(60))
                  ->map(function ($item) use($reportDate) {
                    $allocatedAmount = $item->histories
                        ->where('date', '<=', $reportDate->copy())
                        ->sum('pivot.amount');
        
                    $remainingAmount = $item->total - $allocatedAmount;
                    $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
            
                    return $remainingAmount - $taxOnHand;
                  })
                  ->sum();
        $days90 = $item->invoices
                  ->where('inv_date', '<=', $reportDate->copy())
                  ->where('due_date', '<', $reportDate->copy()->subDays(60))
                  ->where('due_date', '>=', $reportDate->copy()->subDays(90))
                  ->map(function ($item) use($reportDate) {
                    $allocatedAmount = $item->histories
                        ->where('date', '<=', $reportDate->copy())
                        ->sum('pivot.amount');
        
                    $remainingAmount = $item->total - $allocatedAmount;
                    $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
            
                    return $remainingAmount - $taxOnHand;
                  })
                  ->sum();
        $over90 = $item->invoices
                  ->where('inv_date', '<=', $reportDate->copy())
                  ->where('due_date', '<', $reportDate->copy()->subDays(90))
                  ->map(function ($item) use($reportDate) {
                    $allocatedAmount = $item->histories
                        ->where('date', '<=', $reportDate->copy())
                        ->sum('pivot.amount');
        
                    $remainingAmount = $item->total - $allocatedAmount;
                    $taxOnHand = $item->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
            
                    return $remainingAmount - $taxOnHand;
                  })
                  ->sum();
        $grandTotal = $item->invoices
          ->where('inv_date', '<=', $reportDate->copy())
          ->map(function ($item) use($reportDate) {
            $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            return $amount;
          })->sum();
      @endphp

      <tr>
        <td>{{ $item->entry }}</td>
        <td><div>{{ $currentx > 0 ?  $currentx : '' }}</div></td>
        <td><div>{{ $days30 > 0 ? $days30 : '' }}</div></td>
        <td><div>{{ $days60 > 0 ? $days60 : '' }}</div></td>
        <td><div>{{ $days90 > 0 ? $days90 : '' }}</div></td>
        <td><div>{{ $over90 > 0 ? $over90 : '' }}</div></td>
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
