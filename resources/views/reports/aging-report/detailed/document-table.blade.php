<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 8px;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .ar-total-amt {
      font-weight: bold;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }
</style>

<div class="card mb-3" id="form-printable">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">INVID</th>
          <th class="dtheader text-start">Invoice Date</th>
          <th class="dtheader">Customer</th>
          <th class="dtheader text-end">Invoice Amount</th>
          <th class="dtheader text-center">Due Date</th>
          <th class="dtheader text-end">Cash Collected</th>
          <th class="dtheader text-end">Remaining Cash Balance</th>
          <th class="dtheader text-end">CWT Receivable(2307)</th>
          <th class="dtheader text-end">Outstanding Amount</th>
          <th class="dtheader text-center">Days Outstanding</th>
          <th class="dtheader ar-item text-end">Current</th>
          <th class="dtheader text-end">1-30 Days</th>
          <th class="dtheader text-end">31-60 Days</th>
          <th class="dtheader text-end">61-90 Days</th>
          <th class="dtheader text-end">Over 90 Days</th>
          <th id="grand-total" class="dtheader text-end">Total</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($invoices as $item)
          @php
            $currentDate = dateParse(request()->reportDate);
            $dueDate = Carbon\Carbon::parse($item->due_date);
            $cash_collected = $item->paid_amount;
            $amount = $item->total - $cash_collected;
            $cash_balance = $amount - $item->ewt;
            $totalAmount = $item->total - $item->ptd;
            // $daysDifference = $dueDate->diffInDays($currentDate);
            $daysDifference = isPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) ? daysPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) : 0;
            $before30 = $daysDifference >= 1 && $daysDifference <= 30;
            $overdue30 = $daysDifference > 30 && $daysDifference <= 60;
            $overdue60 = $daysDifference > 60 && $daysDifference <= 90;
              $overdue90 = $daysDifference > 90;
          @endphp
          <tr>
            <td class="text-primary">
              <a class="show-record" href="#">{{ $item->code }}</a>
            </td>
            <td class="text-start">{{ date('M d, Y', strtotime($item->inv_date)) }}</td>
            <td>{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
            <td style="max-width: 300px;" class="text-center">{{ numReport($item->total) }}</td>
            <td class="report-mono-col text-center">{{ date('M d, Y', strtotime($item->due_date)) }}</td>
            <td class="text-end report-mono-col">{{ numReport($cash_collected) }}</td>
            <td class="text-end report-mono-col">{{ numReport($cash_balance) }}</td>
            <td class="text-end report-mono-col">{{ numReport($item->ewt) }}</td>
            <td class="text-center report-mono-col">{{ numReport($amount) }}</td>
            <td class="text-center">{{ isPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) ? numReport(daysPastDue($item->due_date, request()->reportDate ?? date('Y-m-d'))) : 0 }}</td>
            <td class="ar-item text-end report-mono-col">{{ $currentDate->lessThanOrEqualTo($dueDate) ? numReport($amount) : '' }}</td>
            <td class="text-end report-mono-col">{{ $before30 ? numReport($amount) : '' }}</td>
            <td class="text-end report-mono-col">{{ $overdue30 ? numReport($amount) : '' }}</td>
            <td class="text-end report-mono-col">{{ $overdue60 ? numReport($amount) : '' }}</td>
            <td class="text-end report-mono-col">{{ $overdue90 ? numReport($amount) : '' }}</td>
            <td id="grand-total" class="text-end report-mono-col">
              <div class="ar-total-amt">{{ format2Dec($amount) }}</div>
              <div class="text-primary fs-6">{{ $amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%</div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="13" class="text-center">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="3" class="subheader fs-5 text-end">
              <span class="pe-4">Total</span>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ format2Dec($gross_amount) }}</div>
          </td>
          <td></td>
          <td>
            <div class="ar-total-amt mb-3">{{ format2Dec($total_collected_receivable) }}</div>
          </td>
          @php
            $percentage = $unpaid_amount > 0 ? number_format(($unpaid_amount / $unpaid_amount) * 100, 2) : 0;
          @endphp
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ format2Dec($total_cash_balance) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ format2Dec($taxCredReceivalble) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec($unpaid_amount) }}</div>
            <div class="text-primary fs-6">
              {{ $percentage }}%
            </div>
          </td>
          <td></td>
          @foreach([$current, $less_thirty, $thirty_sixty, $sixty_ninety, $more_ninety] as $amount)
            <td class="ar-total">
              <div class="ar-total-amt">{{ format2Dec($amount) }}</div>
              <div class="text-primary fs-6">
                {{ $unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%
              </div>
            </td>
          @endforeach
          <td id="grand-total" class="ar-total">
            <div class="ar-total-amt last">
              {{ format2Dec($unpaid_amount) }}
            </div>
            <div class="text-primary last fs-6">
              {{ $percentage }}%
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
  {{-- <div class="px-3">{!! $invoices->render() !!}</div> --}}
</div>