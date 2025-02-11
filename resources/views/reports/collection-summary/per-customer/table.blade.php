<div class="table-scroll">
  <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
    <thead style="background-color: white">
      <tr class="text-end">
        <th class="dtheader text-start">INVID</th>
        <th class="dtheader">Invoice Date</th>
        <th class="dtheader text-center">Customer</th>
        <th class="dtheader">Due Date</th>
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
      @forelse ($invoices as $invoice)
        <tr>
            {{-- INVID --}}
            <td class="text-start">
              <a class="show-record" href="{{ route(userside().".{$invoice->category}-invoices.show", encrypt($invoice->code)) }}">
                {{ $invoice->code }}
              </a>
            </td>
            {{-- Invoice Date --}}
            <td>{{ date('M d, Y', strtotime($invoice->inv_date)) }}</td>
            {{-- Customer --}}
            <td class="text-center">{{ $invoice->customer?->entry }}</td>
            {{-- Due Date --}}
            <td>{{ date('M d, Y', strtotime($invoice->due_date)) }}</td>
            {{-- Date Paid --}}
            {{-- <td>
  
            </td> --}}
            {{-- Blank --}}
            <td></td>
            {{-- Date Range --}}
            @foreach($dateRanges as $date)
              <td>{{ numReport($invoice_collections[$invoice->code][$date] ?? 0) }}</td>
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
<div class="px-3">{!! $invoices->appends(request()->input())->render() !!}</div>