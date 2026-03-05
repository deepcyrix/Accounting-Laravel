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
<table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
  <thead style="background-color: white">
    <tr class="text-end">
      <th class="dtheader text-start">INVID</th>
      <th class="dtheader text-center">Collection Date</th>
      <th class="dtheader text-center">Invoice Date</th>
      <th class="dtheader text-center">Customer</th>
      <th class="dtheader text-center">Project</th>
      <th class="dtheader" id="grand-total">Collected Amount</th>
    </tr>
    <tbody class="text-body">
      @forelse ($invoices as $invoice)
        <tr>
          <!-- INVID -->
          <td>
            <a class="show-record" target="_blank" href="{{ route(userside().".{$invoice['invoice']->category}-invoices.show", encrypt($invoice['invoice']->code)) }}">
              {{ $invoice['invoice']->code }}
            </a>
          </td>
          <!-- Collection Date -->
          <td class="text-center">{{ date('M d Y', strtotime($invoice['collection']->date)) }}</td>
          <!-- Invoice Date -->
          <td class="text-center">{{ date('M d Y', strtotime($invoice['invoice']->inv_date)) }}</td>
          <!-- Customer -->
          <td class="wrap-requestor">{{ $invoice['invoice']->customer?->entry }}</td>
          <!-- Project -->
          <td class="wrap-requestor">{{ $invoice['invoice']->project?->name }}</td>
          <!-- Total -->
          <td id="grand-total" class="text-end report-mono-col">
            <div class="ar-total-amt">
              {{ moneyFormat(value: $invoice['collection_amount'], isDecimal: true) }}
            </div>
            <div class="text-primary fs-6">
              {{ $invoice['collection_amount'] > 0 ? round(($invoice['collection_amount'] / $allInvoices->sum('collection_amount')) * 100, 2) : 0 }}%
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="10">
            @include('_partials.empty-state')
          </td>
        </tr>
      @endforelse

    </tbody>

    <tfoot id="ar-detailed" class="ar-totals-footer text-end">
      <tr>
        <td colspan="5" class="subheader fs-5 text-end">
          Total Collected
        </td>
        <td id="grand-total" class="ar-total">
          <div class="ar-total-amt last fw-bold">
            {{ moneyFormat(value: $allInvoices->sum('collection_amount'), isDecimal: true) }}
          </div>
          <div class="text-primary last fs-6">
            {{ $allInvoices->sum('collection_amount') > 0 ? round(($allInvoices->sum('collection_amount') / $allInvoices->sum('collection_amount')) * 100, 2) : 0 }}%
          </div>
        </td>
      </tr>
    </tfoot>
  </thead>
</table>
<div class="px-3">{!! $invoices->appends(request()->input())->render() !!}</div>
