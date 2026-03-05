@push('styles')
  <style>
      .wrap-requestor {
      white-space: normal !important;
      word-break: break-word;
      min-width: 280px;
      }
      .datatable {
          width: 100%;
      }

  </style>
@endpush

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
          <th class="dtheader">
            {{-- <x-sortable-custom column="getEntry" label="Customer" direction="{{ request()->direction }}"></x-sortable-custom> --}}
            Project
          </th>
          <th class="dtheader text-end">@sortablelink('total', 'Invoice Amount')</th>
          <th class="dtheader text-end">@sortablelink('due_date', 'Due Date')</th>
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
          // $daysDifference = $dueDate->diffInDays($currentDate);
          $daysDifference = isPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) ? daysPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) : 0;
          $before30 = $daysDifference >= 1 && $daysDifference <= 30;
          $overdue30 = $daysDifference > 30 && $daysDifference <= 60;
          $overdue60 = $daysDifference > 60 && $daysDifference <= 90;
            $overdue90 = $daysDifference > 90;
        @endphp
        <tr>
          <!-- INVID -->
          <td class="text-primary">
            <a class="show-record" href="{{ route(userside().".{$item->category}-invoices.show", encrypt($item->code)) }}">{{ $item->code }}</a>
          </td>
          <!-- Invoice Date -->
          <td class="text-start">{{ date('M d, Y', strtotime($item->inv_date)) }}</td>
          <!-- Customer -->
          <td class="wrap-requestor">{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
          <!-- Project -->
          <td class="wrap-requestor">{{ $item->project ? ucwords($item->project?->name) : '-' }}</td>
          <!-- Invoice Amount -->
          <td style="max-width: 300px;" class="text-end">
            {{ numReport($item->adjusted_total) }}
          </td>
          <!-- Due Date -->
          <td class="report-mono-col">{{ date('M d, Y', strtotime($item->due_date)) }}</td>
          <!-- Remaining Balance -->
          <td class="text-end report-mono-col">{{ numReport($item->cash_balance) }}</td>
          <!-- CWT Receivable -->
          <td class="text-end report-mono-col">{{ numReport($item->taxCred) }}</td>
          <!-- Outstanding Balance -->
          <td class="text-end report-mono-col">{{ numReport($item->amount) }}</td>
          <!-- Days Outstanding -->
          <td class="text-center">{{ isPastDue($item->due_date, request()->reportDate ?? date('Y-m-d')) ? numReport(daysPastDue($item->due_date, request()->reportDate ?? date('Y-m-d'))) : 0 }}</td>
          <!-- Current -->
          <td class="ar-item text-end report-mono-col">{{ $currentDate->lessThanOrEqualTo($dueDate) ? numReport($item->amount) : '' }}</td>
          <!-- 1-30 Days -->
          <td class="text-end report-mono-col">{{ $before30 ? numReport($item->amount) : '' }}</td>
          <!-- 31-60 Days  -->
          <td class="text-end report-mono-col">{{ $overdue30 ? numReport($item->amount) : '' }}</td>
          <!-- 61-90 Days -->
          <td class="text-end report-mono-col">{{ $overdue60 ? numReport($item->amount) : '' }}</td>
          <!-- Over 90 Days -->
          <td class="text-end report-mono-col">{{ $overdue90 ? numReport($item->amount) : '' }}</td>
          <!-- Total -->
          <td id="grand-total" class="text-end report-mono-col">
            <div class="ar-total-amt">{{ monefy($item->amount, getCurrencySymbol()) }}</div>
            <div class="text-primary fs-6">{{ $item->amount > 0 ? number_format(($item->amount / $unpaid_amount) * 100, 2) : 0 }}%</div>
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
          <td colspan="4" class="subheader fs-5 text-end">
              <span class="pe-4">Total</span>
          </td>
          <!-- Invoice Amount -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ monefy($gross_amount, getCurrencySymbol()) }}</div>
          </td>
          <td></td>
          @php
            $percentage = $unpaid_amount > 0 ? number_format(($unpaid_amount / $unpaid_amount) * 100, 2) : 0;
          @endphp
          <!-- Remaining Cash Balance -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ monefy($total_cash_balance, getCurrencySymbol()) }}</div>
          </td>
          <!-- CWT Receivable -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ monefy($taxCredReceivalble, getCurrencySymbol()) }}</div>
          </td>
          <!-- Outstanding Amount -->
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
          <!-- Total -->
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
