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

@include('reports.aging-report.ar-layout')


@php
  $overallTotal = 0;
@endphp
@foreach ($customers as $rangeIndex => $customer)
  <div class="page-break">
    <h2>{{ $customer->entry }}</h2>
    {{-- <p>Date Range: {{ $dateRange['start_date'] }} to {{ $dateRange['end_date'] }}</p> --}}
    <div class="card mb-3 bg-white">
      <table class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th class="dtheader">INVID</th>
            <th class="dtheader">Invoice Date</th>
            <th class="dtheader">Customer</th>
            <th class="dtheader"></th>
            <th class="dtheader text-end">Collected Amount</th>
            <th class="dtheader">Date Range</th>
          </tr>
        </thead>
        <tbody>
          @php
            $customerTotal = 0;
            $customerPercentage = 0;
          @endphp
          @foreach ($invoices as $invoice)
            @if ($invoice['customer_code'] == $customer->code)
              @php
                $customerTotal += $invoice['collection_amount'] ?? 0;
                $customerPercentage += $invoice['collection_amount'] > 0 ? round(($invoice['collection_amount'] / array_sum($customerTotals)) * 100, 2) : 0;
              @endphp
              <tr>
                <td>{{ $invoice['code'] }}</td>
                <td>{{ date('M d, Y', strtotime($invoice['inv_date'])) }}</td>
                <td>{{ $invoice['customer'] }}</td>
                <td></td>
                <td style="text-align: right">{{ numReport($invoice['collection_amount'] ?? 0) }}</td>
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
        <tfoot class="ar-totals-footer">
          <tr>
            <td colspan="4" style="text-align: right">Grand Total</td>
            <td class="ar-total" colspan="2" style="text-align: center">
              <div>
                {{ numReport($customerTotal) }}
              </div>
              <div class="fs-6">
                {{ $customerPercentage }}%
              </div>
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
  @php
    $overallTotal += $customerTotal;
  @endphp
@endforeach
<h1 style="text-align: right">
  Total: {{ numReport($overallTotal) }}
</h1>



