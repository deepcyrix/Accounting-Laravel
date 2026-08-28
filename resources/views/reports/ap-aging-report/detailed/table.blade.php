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
          <th class="dtheader"><x-sortable-header :column="'code'" label="PRID" :default="'req_payment_date'" /></th>
          <th class="dtheader text-start"><x-sortable-header :column="'request_date'" label="Request Date" :default="'req_payment_date'" /></th>
          <th class="dtheader"><x-sortable-header :column="'vendor'" label="Vendor" :default="'req_payment_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'total'" label="Total Amount" :default="'req_payment_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'req_payment_date'" label="Required Payment Date" :default="'req_payment_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'getOutstandingAmount'" label="Outstanding Amount" :default="'req_payment_date'" /></th>
          <th class="dtheader text-center"><x-sortable-header :column="'getDaysOutstanding'" label="Days Outstanding" :default="'req_payment_date'" /></th>
          <th class="dtheader ar-item text-end"><x-sortable-header :column="'getCurrent'" label="Current" :default="'req_payment_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'getOneThirty'" label="1-30 Days" :default="'req_payment_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'getThirtySixty'" label="31-60 Days" :default="'req_payment_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'getSixtyNinety'" label="61-90 Days" :default="'req_payment_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'getOverNinety'" label="Over 90 Days" :default="'req_payment_date'" /></th>
          <th id="grand-total" class="dtheader text-end"><x-sortable-header :column="'getGrandTotal'" label="Total" :default="'req_payment_date'" /></th>
        </tr>
      </thead>
      <tbody id="entitybody">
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
              <a class="show-record" href="{{ route(userside().".payment-requests.show", encrypt($item->code)) }}">
                {{ $item->code }}
              </a>
            </td>
            {{-- Request Date --}}
            <td class="text-start">{{ date('M d, Y', strtotime($item->request_date)) }}</td>
            {{-- Vendor/Payee --}}
            <td class="wrap-requestor">{{ $item->payee ? ucwords($item->payee?->entry) : '-' }}</td>
            {{-- Total Amount --}}
            <td style="max-width: 300px;" class="text-end">{{ numReport($item->total_amt) }}</td>
            {{-- Required Payment Date --}}
            <td class="text-center">{{ date('M d, Y', strtotime($item->req_payment_date)) }}</td>
            {{-- Outstanding Amount --}}
            <td class="text-end">{{ numReport($amount) }}</td>
            {{-- Days Outstanding --}}
            <td class="text-center">{{ isPastDue($item->req_payment_date, request()->reportDate ?? date('Y-m-d')) ? numReport(daysPastDue($item->req_payment_date, request()->reportDate ?? date('Y-m-d'))) : 0 }}</td>
            {{-- Current --}}
            <td class="ar-item text-end">{{ $currentDate->lessThanOrEqualTo($dueDate) ? numReport($amount) : '' }}</td>
            {{-- 1-30 Days --}}
            <td class="text-end">{{ $before30 ? numReport($amount) : '' }}</td>
            {{-- 31-60 Days --}}
            <td class="text-end">{{ $overdue30 ? numReport($amount) : '' }}</td>
            {{-- 61-90 Days --}}
            <td class="text-end">{{ $overdue60 ? numReport($amount) : '' }}</td>
            {{-- Over 90 Days --}}
            <td class="text-end">{{ $overdue90 ? numReport($amount) : '' }}</td>
            {{-- Total --}}
            <td id="grand-total" class="text-end">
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
          {{-- Total Amount Footer --}}
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ monefy($gross_amount, getCurrencySymbol()) }}</div>
          </td>
          <td></td>
          @php
            $percentage = $unpaid_amount > 0 ? number_format(($unpaid_amount / $unpaid_amount) * 100, 2) : 0;
          @endphp
          {{-- Outstanding Amount Footer --}}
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
          {{-- Total Footer --}}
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
  <div class="px-3">{!! $paymentRequests->appends(request()->input())->render() !!}</div>
</div>
