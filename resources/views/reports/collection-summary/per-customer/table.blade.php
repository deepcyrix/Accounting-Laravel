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
    .grand-total-line {
      border-top: 2px solid #8cb3cc;
      border-bottom: 4px double var(--tblr-primary) !important;
      margin: 20px;
      padding: 20px;
    }
  </style>
@endpush
<div class="table-scroll">
  <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
    <thead style="background-color: white">
      <tr class="text-end">
        <th class="dtheader text-start">INVID</th>
        <th class="dtheader">Invoice Date</th>
        {{-- <th class="dtheader text-center">Customer</th> --}}
        <th class="dtheader text-center">Project</th> 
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
        <th id="grand-total" class="dtheader text-end">
          Grand Total
        </th>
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
            {{-- Project --}}
            <td class="text-center">{{ $invoice->project?->name }}</td>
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
            {{-- Grand Total --}}
            <td id="grand-total" class="text-end report-mono-col">
              <div class="ar-total-amt">
                {{ numReport($invoice->grand_total) }}
              </div>
              <div class="text-primary fs-6">
                {{ $invoice->grand_total > 0 ? round(($invoice->grand_total / $invoices->pluck('grand_total')->sum()) * 100, 2) : 0 }}%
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
          Total Collected
        </th>
        @foreach($dateRanges as $index => $date)
          <td class="ar-total fw-bold">
            {{ numReport($totalCollections[$date]) }}
          </td>
        @endforeach
        <td id="grand-total" class="ar-total">
          <div class="ar-total-amt last fw-bold">
            {{-- {{ numReport($invoices->pluck('grand_total')->sum()) }} --}}
            {{ numReport(array_sum($totalCollections)) }}
          </div>
          <div class="text-primary last fs-6">
            {{ $invoices->pluck('grand_total')->sum() > 0 ? round(($invoices->pluck('grand_total')->sum() / $invoices->pluck('grand_total')->sum()) * 100, 2) : 0 }}%
          </div>
        </td>
      </tr>
    </tfoot>
  </table>
</div>
<div class="px-3">{!! $invoices->appends(request()->input())->render() !!}</div>