<table>
  <thead>
    <tr>
      <th>INVID</th>
      <th>Invoice Date</th>
      <th>Customer</th>
      <th>Invoice Amount</th>
      <th>Due Date</th>
      <th>CWT Receivable(2307)</th>
      <th>Outstanding Amount</th>
      <th>Days Outstanding</th>
      <th>Current</th>
      <th>1-30 Days</th>
      <th>31-60 Days</th>
      <th>61-90 Days</th>
      <th>Over 90 Days</th>
      <th>Total</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($invoices as $item)
    @php
      $currentDate = dateParse($reportDate);
      $dueDate = Carbon\Carbon::parse($item->due_date);
      $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy()->toDateString())->sum('amount');
      $totalAmount = $item->total - $item->ptd;
      // $daysDifference = $dueDate->diffInDays($currentDate);
      $daysDifference = isPastDue($item->due_date, $reportDate ?? date('Y-m-d')) ? daysPastDue($item->due_date, $reportDate ?? date('Y-m-d')) : 0;
      $before30 = $daysDifference >= 1 && $daysDifference <= 30;
      $overdue30 = $daysDifference > 30 && $daysDifference <= 60;
      $overdue60 = $daysDifference > 60 && $daysDifference <= 90;
      $overdue90 = $daysDifference > 90;
    @endphp
    <tr>
      <td>
        <a>{{ $item->code }}</a>
      </td>
      <td>{{ date('M d, Y', strtotime($item->inv_date)) }}</td>
      <td>{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
      <td>{{ numReport($item->total) }}</td>
      <td>{{ date('M d, Y', strtotime($item->due_date)) }}</td>
      <td>{{ numReport($item->ewt) }}</td>
      <td>{{ numReport($amount) }}</td>
      <td>{{ isPastDue($item->due_date, $reportDate ?? date('Y-m-d')) ? numReport(daysPastDue($item->due_date, $reportDate ?? date('Y-m-d'))) : 0 }}</td>
      <td>{{ $currentDate->lessThanOrEqualTo($dueDate) ? numReport($amount) : '' }}</td>
      <td>{{ $before30 ? numReport($amount) : '' }}</td>
      <td>{{ $overdue30 ? numReport($amount) : '' }}</td>
      <td>{{ $overdue60 ? numReport($amount) : '' }}</td>
      <td>{{ $overdue90 ? numReport($amount) : '' }}</td>
      <td>
        <div>{{ monefy($amount, getCurrencySymbol()) }}</div>
        <div> &nbsp;({{ $amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%)</div>
      </td>
    </tr>
    @empty
    <tr>
      <td>
      </td>
    </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="3">
          <span >Total</span>
      </td>
      <td>
        <div>{{ monefy($gross_amount, getCurrencySymbol()) }}</div>
      </td>
      <td></td>
      @php
        $percentage = $unpaid_amount > 0 ? number_format(($unpaid_amount / $unpaid_amount) * 100, 2) : 0;
      @endphp
      <td>
        <div>{{ monefy($taxCred, getCurrencySymbol()) }}</div>
      </td>
      <td>
        <div>{{ monefy($unpaid_amount, getCurrencySymbol()) }}</div>
        <div>
          &nbsp;({{ $percentage }}%)
        </div>
      </td>
      <td></td>
      @foreach([$current, $less_thirty, $thirty_sixty, $sixty_ninety, $more_ninety] as $amount)
        <td>
          <div>{{ monefy($amount, getCurrencySymbol()) }}</div>
          <div>
            &nbsp;({{ $unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%)
          </div>
        </td>
      @endforeach
      <td>
        <div>
          {{ monefy($unpaid_amount, getCurrencySymbol()) }}
        </div>
        <div>
          &nbsp;({{ $percentage }}%)
        </div>
      </td>
    </tr>
  </tfoot>
</table>
