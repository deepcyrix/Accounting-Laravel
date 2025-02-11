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
    </tfoot>
  </table>
</div>
<div class="px-3">{!! $paymentRequests->appends(request()->input())->render() !!}</div>