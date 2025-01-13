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

  .ar-total-amt {
      font-weight: bold;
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

{{-- @foreach ($validRanges as $rangeIndex => $dateRange)
  <div class="page-break">
    <p>Date Range: {{ $dateRange['start_date'] }} to {{ $dateRange['end_date'] }}</p>

    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead>
            <tr>
                <th>INVID</th>
                <th>Invoice Date</th>
                <th>Customer</th>
                <th>Due Date</th>
                <th></th>
                <th>Collected Amount</th>
            </tr>
        </thead>
        <tbody>
            @php
                $invoices = $invoices->filter(function($invoice) use ($dateRange) {
                    // Check if the invoice has any history within the date range
                    return $invoice->histories->contains(function($history) use ($dateRange) {
                        return $history->date >= $dateRange['start_date'] && $history->date <= $dateRange['end_date'];
                    });
                });
            @endphp
            @foreach ($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->code }}</td>
                    <td>{{ date('M d, Y', strtotime($invoice->inv_date)) }}</td>
                    <td>{{ $invoice->customer?->entry }}</td>
                    <td>{{ date('M d, Y', strtotime($invoice->due_date)) }}</td>
                    <td></td>
                    <td>{{ numReport($invoice_collections[$invoice->code][$dateRange] ?? 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
  </div>
@endforeach --}}

@foreach ($customers as $rangeIndex => $customer)
  <div class="page-break">
    <h2>{{ $customer->entry }}</h2>
    {{-- <p>Date Range: {{ $dateRange['start_date'] }} to {{ $dateRange['end_date'] }}</p> --}}

      <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th>INVID</th>
            <th>Invoice Date</th>
            <th>Customer</th>
            <th>Due Date</th>
            <th></th>
            <th>Collected Amount</th>
            <th>Date Range</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($invoices as $invoice)
            @if ($invoice['customer_code'] == $customer->code)
              <tr>
                <td>{{ $invoice['code'] }}</td>
                <td>{{ date('M d, Y', strtotime($invoice['inv_date'])) }}</td>
                <td>{{ $invoice['customer'] }}</td>
                <td>{{ date('M d, Y', strtotime($invoice['due_date'])) }}</td>
                <td></td>
                <td style="text-align: center">{{ numReport($invoice['collection_amount'] ?? 0) }}</td>
                @php
                  $headerFormats = [
                    'daily' => 'M d',
                    'weekly' => 'M d',
                    'monthly' => 'M Y',
                    'quarterly' => 'M Y',
                    'annually' => 'Y'
                ];
                @endphp
                <td style="text-align: center">
                  {{-- {{ $invoice['date_range'] }} --}}
                  {{ date($headerFormats[$period], strtotime($invoice['date_range'])) }}
                </td>
              </tr>
            @endif
          @endforeach
        </tbody>
      </table>
    
  </div>
@endforeach



