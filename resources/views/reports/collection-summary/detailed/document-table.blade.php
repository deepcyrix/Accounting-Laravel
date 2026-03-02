<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 8px;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }
  .page-break {
        page-break-after: auto;
        /* page-break-before: always; */
    }
</style>

@include('reports.aging-report.ar-layout')


@php
  $overallTotal = 0;
@endphp
  <div class="card bg-white">
    <table class="table card-table table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader text-center">INVID</th>
          <th class="dtheader text-center">Collection Date</th>
          <th class="dtheader text-center">Invoice Date</th>
          <th class="dtheader text-center">Customer</th>
          <th class="dtheader text-center">Project</th>
          <th class="dtheader" id="grand-total">Collected Amount</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($invoices as $invoice)
          <tr>
            <!-- INVID -->
            <td class="text-center">
              <a class="text-primary">
                {{ $invoice['invoice']->code }}
              </a>
            </td>
            <!-- Collection Date -->
            <td class="text-center">{{ date('M d Y', strtotime($invoice['collection']->date)) }}</td>
            <!-- Invoice Date -->
            <td class="text-center">{{ date('M d Y', strtotime($invoice['invoice']->inv_date)) }}</td>
            <!-- Customer -->
            <td>{{ $invoice['invoice']->customer?->entry }}</td>
            <!-- Project -->
            <td>{{ $invoice['invoice']->project?->name }}</td>
            <!-- Total -->
            <td id="grand-total" class="text-end report-mono-col">
              <div class="ar-total-amt fs-2">
                {{ moneyFormat($invoice['collection_amount']) }}
              </div>
              <div class="text-primary fs-6">
                {{ $invoice['collection_amount'] > 0 ? round(($invoice['collection_amount'] / $allInvoices->sum('collection_amount')) * 100, 2) : 0 }}%
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="10" class="text-center">
              <h3>No Data Found</h3>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
<h1 style="text-align: right">
  Total: {{ numReport($allInvoices->sum('collection_amount')) }}
</h1>



