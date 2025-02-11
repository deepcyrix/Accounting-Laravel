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
            <td>{{ numReport($payment_listings[$paymentRequest->code][$date] ?? 0) }}</td>
          @endforeach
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
    {{-- <tr>
      <th class="subheader fs-5 text-start">
        Total Collected
      </th>
      @foreach($dateRanges as $index => $date)
        <td class="ar-total fw-bold">
          {{ format2Dec($sum_invoice_collections[$date]) }}
        </td>
      @endforeach
    </tr> --}}
    {{-- <tr>
      <th class="subheader fs-5 text-start">
        Actual Invoice Collection
      </th>
    </tr>
    <tr>
      <th class="subheader fs-5 text-start">
        Variance 
        <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span>
      </th>
    </tr> --}}
    {{-- <tr>
      <th>
        Voucher View
      </th>
      <th>

      </th>
    </tr> --}}
  </tfoot>
</table>