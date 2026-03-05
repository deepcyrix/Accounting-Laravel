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

<div class="card" id="form-printable">
  <div class="table-responsive">
    <table id="ar-per-cust" class="table card-table table-vcenter text-nowrap datatable">
    <thead>
        <tr>
          <th class="dtheader">
            <x-sortable-custom column="getEntry" label="Vendor" direction="{{ request()->direction }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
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
        @forelse ($vendors as $item)
          @php
            $reportDate = dateParse(request()->reportDate);
            $currentx = $item->paymentRequests
              ->where('request_date', '<=', $reportDate->copy())
              ->where('req_payment_date', '>=', $reportDate->copy())
              ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
                return $amount;
              })
              ->sum();
            $days30 = $item->paymentRequests
                      ->where('request_date', '<=', $reportDate->copy())
                      ->where('req_payment_date', '<=', $reportDate->copy()->subDays(1))
                      ->where('req_payment_date', '>=', $reportDate->copy()->subDays(30))
                      ->map(function ($item) use($reportDate) {
                        $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                        return $amount;
                      })
                      ->sum();
            $days60 = $item->paymentRequests
                      ->where('request_date', '<=', $reportDate->copy())
                      ->where('req_payment_date', '<', $reportDate->copy()->subDays(30))
                      ->where('req_payment_date', '>=', $reportDate->copy()->subDays(60))
                      ->map(function ($item) use($reportDate) {
                        $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                        return $amount;
                      })
                      ->sum();
            $days90 = $item->paymentRequests
                      ->where('request_date', '<=', $reportDate->copy())
                      ->where('req_payment_date', '<', $reportDate->copy()->subDays(60))
                      ->where('req_payment_date', '>=', $reportDate->copy()->subDays(90))
                      ->map(function ($item) use($reportDate) {
                        $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                        return $amount;
                      })
                      ->sum();
            $over90 = $item->paymentRequests
                      ->where('request_date', '<=', $reportDate->copy())
                      ->where('req_payment_date', '<', $reportDate->copy()->subDays(90))
                      ->map(function ($item) use($reportDate) {
                        $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                        return $amount;
                      })
                      ->sum();
            $grandTotal = $item->paymentRequests
              ->where('request_date', '<=', $reportDate->copy())
              ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
              })->sum();

          @endphp
          <tr>
            {{-- Vendor --}}
            <td class="wrap-requestor">
              {{ $item->entry }}
            </td>
            {{-- Current --}}
            <td class="text-end">
              <div class="mb-3">{{ $currentx > 0 ?  numReport($currentx) : '' }}</div>
            </td>
            {{-- 1-30 Days --}}

            <td class="text-end"><div class="mb-3">{{ $days30 > 0 ? numReport($days30) : '' }}</div></td>

            {{-- 31-60 Days --}}

            <td class="text-end"><div class="mb-3">{{ $days60 > 0 ? numReport($days60) : '' }}</div></td>

            {{-- 61-90 Days --}}

            <td class="text-end"><div class="mb-3">{{ $days90 > 0 ? numReport($days90) : '' }}</div></td>
            {{-- Over 90 Days --}}
            <td class="text-end"><div class="mb-3">{{ $over90 > 0 ? numReport($over90) : '' }}</div></td>
            {{-- Total --}}
            <td id="grand-total" class="text-end">
              <div class="ar-total-amt">{{ monefy($grandTotal, getCurrencySymbol()) }}</div>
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
              <div class="ar-total-amt">{{ monefy($amount, getCurrencySymbol()) }}</div>
              <div class="text-primary fs-6">
                {{ $unpaid_amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%
              </div>
            </td>
          @endforeach
          <td id="grand-total" class="ar-total">

            <div id="php-amount" class="ar-total-amt">{{ monefy($grand_total, getCurrencySymbol()) }}</div>
            <div class="text-primary fs-6">
              {{ $grand_total > 0 ? numReport(($grand_total / $grand_total) * 100,2) : 0 }}%
            </div>
          </td>
        </tr>
      </tfoot>

    </table>
  </div>
  <div class="px-3">
    {!! $vendors->appends(request()->input())->render() !!}
  </div>
</div>
