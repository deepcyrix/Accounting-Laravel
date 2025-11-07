<table>
  <thead>
    <tr>
      <th>INVID</th>
      <th>Invoice Date</th>
      <th>Customer</th>
      <th>Project</th>
      <th>Invoice Amount</th>
      <th>Due Date</th>
      <th>Remaining Cash Balance</th>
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
      <td>{{ $item->project ? ucwords($item->project?->name) : '-' }}</td>
      <td>{{ $item->adjusted_total }}</td>
      <td>{{ date('M d, Y', strtotime($item->due_date)) }}</td>
      <td>{{ $item->cash_balance }}</td>
      <td>{{ $item->taxCred }}</td>
      <td>{{ $item->amount }}</td>
      <td>{{ isPastDue($item->due_date, $reportDate ?? date('Y-m-d')) ? numReport(daysPastDue($item->due_date, $reportDate ?? date('Y-m-d'))) : 0 }}</td>
      <td>{{ $currentDate->lessThanOrEqualTo($dueDate) ? $item->amount : '' }}</td>
      <td>{{ $before30 ? $item->amount : '' }}</td>
      <td>{{ $overdue30 ? $item->amount : '' }}</td>
      <td>{{ $overdue60 ? $item->amount : '' }}</td>
      <td>{{ $overdue90 ? $item->amount : '' }}</td>
      <td>
        {{-- <div>{{ numReport($amount) }}</div> --}}
        <div>{{ monefy($item->amount, getCurrencySymbol()) }}</div>
        <div> &nbsp;({{ $item->amount > 0 ? number_format(($item->amount / $unpaid_amount) * 100, 2) : 0 }}%)</div>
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
      <td colspan="4">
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
        <div>{{ monefy($total_cash_balance, getCurrencySymbol()) }}</div>
      </td>
      <td>
        <div>{{ monefy($taxCredReceivalble, getCurrencySymbol()) }}</div>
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
