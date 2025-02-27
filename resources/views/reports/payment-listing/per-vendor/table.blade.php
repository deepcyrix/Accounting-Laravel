@push('styles')
  <style>
    tfoot.ar-totals-footer td { padding:0.6em !important; }
    tfoot.ar-totals-footer td.ar-total, 
    tbody.ar-totals-footer td.ar-total { 
      border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
      border-bottom: 4px double var(--tblr-primary);
      margin: 20px;
      padding: 20px;
    }
    table#ar-per-cust th, 
    tfoot.ar-totals-footer td.ar-total, 
    tbody.ar-totals-footer td.ar-total { 
      border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
      border-bottom: 4px double var(--tblr-primary);
      margin: 20px;
      padding: 20px;
    }
    td#grand-total {
      border-left: 2px solid #ededed/*#f3f2f5*//*#8cb3cc*/;
      background: #fbfdff/*#f7fdff*//*#fafafa*//*#fcfcfc*//*#f9fcff*/;
    }
  </style>
@endpush
<div class="table-scroll">
  <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
    <thead style="background-color: white">
      <tr class="text-end">
        <th class="dtheader text-start">PRID</th>
        <th class="dtheader">Request Date</th>
        <th class="dtheader text-center">Vendor</th>
        <th class="dtheader">Required Payment Date</th>
        {{-- <th class="dtheader">Date Paid</th> --}}
        <th class="dtheader ar-item"></th>
        @php
          $headerFormats = [
            'daily' => 'M d',
            'weekly' => 'M d',
            'monthly' => 'M Y',
            'quarterly' => 'M Y',
            'annually' => 'Y'
        ];
        @endphp
        @foreach($dateRanges as $date)
          <th class="dtheader">
            {{ date($headerFormats[$period], strtotime($date)) }}
          </th>
        @endforeach
        <th id="grand-total" class="dtheader text-end">
          Grand Total
        </th>
      </tr>
    </thead>
    <tbody class="text-end">
      @forelse ($paymentRequests as $paymentRequest)
        <tr>
            {{-- PRID --}}
            <td class="text-start">
              <a class="show-record" href="{{ route(userside().".payment-requests.show", encrypt($paymentRequest->code)) }}">
                {{ $paymentRequest->code }}
              </a>
            </td>
            {{-- Request Date --}}
            <td>{{ date('M d, Y', strtotime($paymentRequest->request_date)) }}</td>
            {{-- Vendor --}}
            <td class="text-center">{{ $paymentRequest->payee?->entry }}</td>
            {{-- Request Payment Date --}}
            <td>{{ date('M d, Y', strtotime($paymentRequest->req_payment_date)) }}</td>
            {{-- Date Paid --}}
            {{-- <td>
  
            </td> --}}
            {{-- Blank --}}
            <td></td>
            {{-- Date Range --}}
            @foreach($dateRanges as $date)
              <td>{{ numReport($payment_listings[$paymentRequest->code][$date] ?? 0) }}</td>
            @endforeach
            {{-- Grand Total --}}
            <td class="text-end report-mono-col">
              <div class="ar-total-amt">
                {{ numReport(
                  ($paymentRequest->total_check_vouchers ?? 0) +
                  ($paymentRequest->total_cash_vouchers ?? 0) +
                  ($paymentRequest->total_petty_cash_vouchers ?? 0) +
                  ($paymentRequest->total_telex_vouchers ?? 0) +
                  ($paymentRequest->total_disbursement_vouchers ?? 0)
                ) }}
              </div>
            </td>
        </tr>
      @empty
        <tr>
          <td colspan="{{ count($dateRanges) +  5}}" class="text-center">
            @include('_partials.empty-state')
          </td>
        </tr>
      @endforelse
  
    </tbody>
    <tfoot class="ar-totals-footer text-end">
      <tr>
        <th colspan="5" class="subheader fs-5 text-end">
          Total
        </th>
        @foreach($dateRanges as $index => $date)
          <td class="ar-total fw-bold">
            {{ numReport($totalPaymentRequest[$date]) }}
          </td>
        @endforeach
        <td id="grand-total" class="ar-total">
          <div class="ar-total-amt last fw-bold">
            {{ numReport(array_sum($totalPaymentRequest)) }}
          </div>
        </td>
      </tr>
    </tfoot>
  </table>
</div>
<div class="px-3">{!! $paymentRequests->appends(request()->input())->render() !!}</div>