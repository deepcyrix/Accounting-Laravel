<div class="card mb-3" id="form-printable">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">@sortablelink('code','INVID')</th>
          <th class="dtheader text-start">@sortablelink('inv_date', 'Invoice Date')</th>
          <th class="dtheader">
            <x-sortable-custom column="getEntry" label="Customer" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">@sortablelink('total', 'Invoice Amount')</th>
          <th class="dtheader text-end">@sortablelink('due_date', 'Due Date')</th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getCashCollected" label="Cash Collected" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">Remaining Cash Balance</th>
          <th class="dtheader text-end">@sortablelink('ewt', "CWT Receivable(2307)")</th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getOutstandingAmount" label="Outstanding Amount" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-center">Days Outstanding</th>
          <th class="dtheader ar-item text-end">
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
            <a class="show-record" href="{{ route(userside().".{$item->category}-invoices.show", encrypt($item->code)) }}">{{ $item->code }}</a>
          </td>
          <td class="text-start">{{ date('M d, Y', strtotime($item->inv_date)) }}</td>
          <td>{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
          <td style="max-width: 300px;" class="text-end">{{ numReport($item->total) }}</td>
          <td class="report-mono-col">{{ date('M d, Y', strtotime($item->due_date)) }}</td>
          <td class="text-end report-mono-col">{{ numReport($cash_collected) }}</td>
          <td class="text-end report-mono-col">{{ numReport($cash_balance) }}</td>
          <td class="text-end report-mono-col">{{ numReport($item->ewt) }}</td>
          <td class="text-end report-mono-col">{{ numReport($amount) }}</td>
          <td class="text-center">{{ isPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) ? numReport(daysPastDue($item->due_date, request()->reportDate ?? date('Y-m-d'))) : 0 }}</td>
          <td class="ar-item text-end report-mono-col">{{ $currentDate->lessThanOrEqualTo($dueDate) ? numReport($amount) : '' }}</td>
          <td class="text-end report-mono-col">{{ $before30 ? numReport($amount) : '' }}</td>
          <td class="text-end report-mono-col">{{ $overdue30 ? numReport($amount) : '' }}</td>
          <td class="text-end report-mono-col">{{ $overdue60 ? numReport($amount) : '' }}</td>
          <td class="text-end report-mono-col">{{ $overdue90 ? numReport($amount) : '' }}</td>
          <td id="grand-total" class="text-end report-mono-col">
            <div class="ar-total-amt">{{ monefy($amount, getCurrencySymbol()) }}</div>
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
            <div class="ar-total-amt mb-3">{{ monefy($gross_amount, getCurrencySymbol()) }}</div>
          </td>
          <td></td>
          <td>
            <div class="ar-total-amt mb-3">{{ monefy($total_collected_receivable, getCurrencySymbol()) }}</div>
          </td>
          @php
            $percentage = $unpaid_amount > 0 ? number_format(($unpaid_amount / $unpaid_amount) * 100, 2) : 0;
          @endphp
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ monefy($total_cash_balance, getCurrencySymbol()) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ monefy($taxCredReceivalble, getCurrencySymbol()) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy($unpaid_amount, getCurrencySymbol()) }}</div>
            <div class="text-primary fs-6">
              {{ $percentage }}%
            </div>
          </td>
          <td></td>
          @foreach([$current, $less_thirty, $thirty_sixty, $sixty_ninety, $more_ninety] as $amount)
            <td class="ar-total">
              <div class="ar-total-amt">{{ monefy($amount, getCurrencySymbol()) }}</div>
              <div class="text-primary fs-6">
                {{ $unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%
              </div>
            </td>
          @endforeach
          <td id="grand-total" class="ar-total">
            <div class="ar-total-amt last">
              {{ monefy($unpaid_amount, getCurrencySymbol()) }}
            </div>
            <div class="text-primary last fs-6">
              {{ $percentage }}%
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
  <div class="px-3">{!! $invoices->appends(request()->input())->render() !!}</div>
</div>
