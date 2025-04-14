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
          <th class="dtheader">Customer</th>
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
            <td>{{ $item->entry }}</td>
            <td class="text-end"><div class="mb-3">{{ $currentx > 0 ?  numReport($currentx) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days30 > 0 ? numReport($days30) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days60 > 0 ? numReport($days60) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $days90 > 0 ? numReport($days90) : '' }}</div></td>
            <td class="text-end"><div class="mb-3">{{ $over90 > 0 ? numReport($over90) : '' }}</div></td>
            <td id="grand-total" class="text-end">
              <div class="ar-total-amt">{{ format2Dec($grandTotal) }}</div>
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
              <div class="ar-total-amt">{{ format2Dec($amount) }}</div>
              <div class="text-primary fs-6">
                {{ $unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%
              </div>
            </td>
          @endforeach
          <td id="grand-total" class="ar-total">

            <div id="php-amount" class="ar-total-amt">{{ format2Dec($grand_total) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total > 0 ? numReport(($grand_total / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
  {{-- <div class="px-3">{!! $invoices->render() !!}</div> --}}
</div>