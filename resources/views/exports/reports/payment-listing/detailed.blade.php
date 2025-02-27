<table>
  <thead>
    <tr>
      <th>PRID</th>
      <th>Request Date</th>
      <th>Vendor</th>
      <th>Required Payment Date</th>
      <th></th>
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
        <th>
          {{ date($headerFormats[$period], strtotime($date)) }}
        </th>
      @endforeach
      <th>
        Grand Total
      </th>
    </tr>
  </thead>
  <tbody>
    @forelse ($paymentRequests as $paymentRequest)
      <tr>
          {{-- PRID --}}
          <td>
            {{ $paymentRequest->code }}
          </td>
          {{-- Request Date --}}
          <td>{{ date('M d, Y', strtotime($paymentRequest->request_date)) }}</td>
          {{-- Vendor --}}
          <td>{{ $paymentRequest->payee?->entry }}</td>
          {{-- Request Payment Date --}}
          <td>{{ date('M d, Y', strtotime($paymentRequest->req_payment_date)) }}</td>
          {{-- Blank --}}
          <td></td>
          {{-- Date Range --}}
          @foreach($dateRanges as $date)
            <td>{{ $payment_listings[$paymentRequest->code][$date] ?? '' }}</td>
          @endforeach
          {{-- Grand Total --}}
          <td>
            {{ 
              ($paymentRequest->total_check_vouchers ?? 0) +
              ($paymentRequest->total_cash_vouchers ?? 0) +
              ($paymentRequest->total_petty_cash_vouchers ?? 0) +
              ($paymentRequest->total_telex_vouchers ?? 0) +
              ($paymentRequest->total_disbursement_vouchers ?? 0)
             }}
          </td>
      </tr>
    @empty
      <tr>
        <td colspan="{{ count($dateRanges) +  5}}">
          @include('_partials.empty-state')
        </td>
      </tr>
    @endforelse

  </tbody>
  <tfoot>
    <tr>
      <th colspan="5" style="text-align: right">
        Total
      </th>
      @foreach($dateRanges as $index => $date)
        <td>
          {{ $totalPaymentRequest[$date] }}
        </td>
      @endforeach
      <td>
        {{ 
          $allPaymentRequests->sum('total_check_vouchers') +
            $allPaymentRequests->sum('total_cash_vouchers') +
            $allPaymentRequests->sum('total_petty_cash_vouchers') +
            $allPaymentRequests->sum('total_telex_vouchers') +
            $allPaymentRequests->sum('total_disbursement_vouchers')
         }}
      </td>
    </tr>
  </tfoot>
</table>