<table>
  <thead>
    <tr>
      <th>PRID</th>
      <th>Request Date</th>
      <th>Vendor</th>
      <th>Total Amount</th>
      <th>Required Payment Date</th>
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
    @forelse ($paymentRequests as $item)
    @php
      $currentDate = dateParse(request()->reportDate);
      $dueDate = Carbon\Carbon::parse($item->req_payment_date);
      $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->sum('pivot.amount');
      // $daysDifference = $dueDate->diffInDays($currentDate);
      $daysDifference = isPastDue($item->req_payment_date, request()->reportDate ?? date('Y-m-d')) ? daysPastDue($item->req_payment_date, request()->reportDate ?? date('Y-m-d')) : 0;
      $before30 = $daysDifference >= 1 && $daysDifference <= 30;
      $overdue30 = $daysDifference > 30 && $daysDifference <= 60;
      $overdue60 = $daysDifference > 60 && $daysDifference <= 90;
      $overdue90 = $daysDifference > 90;
    @endphp
    <tr>
      {{-- PRID --}}
      <td>
        <a>{{ $item->code }}</a>
      </td>
      {{-- Request Date --}}
      <td>{{ date('M d, Y', strtotime($item->request_date)) }}</td>
      {{-- Vendor --}}
      <td>{{ $item->payee ? ucwords($item->payee?->entry) : '-' }}</td>
      {{-- Total Amount --}}
      <td>{{ numReport($item->total_amt) }}</td>
      {{-- Required Payment Date --}}
      <td>{{ date('M d, Y', strtotime($item->req_payment_date)) }}</td>
      {{-- Outstanding Amount --}}
      <td>{{ numReport($amount) }}</td>
      {{-- Days Outstanding --}}
      <td>{{ isPastDue($item->req_payment_date, $reportDate ?? date('Y-m-d')) ? numReport(daysPastDue($item->req_payment_date, $reportDate ?? date('Y-m-d'))) : 0 }}</td>
      {{-- Current --}}
      <td>{{ $currentDate->lessThanOrEqualTo($dueDate) ? numReport($amount) : '' }}</td>
      {{-- 1-30 Days --}}
      <td>{{ $before30 ? numReport($amount) : '' }}</td>
      {{-- 31-60 Days --}}
      <td>{{ $overdue30 ? numReport($amount) : '' }}</td>
      {{-- 61-90 Days --}}
      <td>{{ $overdue60 ? numReport($amount) : '' }}</td>
      {{-- Over 90 Days --}}
      <td>{{ $overdue90 ? numReport($amount) : '' }}</td>
      {{-- Total --}}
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
