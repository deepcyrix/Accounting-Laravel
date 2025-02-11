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

{{-- @foreach ($customers as $rangeIndex => $customer) --}}
  <div class="page-break">
    <h2>{{ $requestCustomer->entry }}</h2>
    {{-- <p>Date Range: {{ $dateRange['start_date'] }} to {{ $dateRange['end_date'] }}</p> --}}

      <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th>Date Range</th>
            <th>INVID</th>
            <th>Invoice Date</th>
            <th>Customer</th>
            <th>Due Date</th>
            <th></th>
            <th>Collected Amount</th>
          </tr>
        </thead>
        <tbody class="text-center">
          @php
            $headerFormats = [
              'daily' => 'M d',
              'weekly' => 'M d',
              'monthly' => 'M Y',
              'quarterly' => 'M Y',
              'annually' => 'Y'
          ];
          @endphp
          
          @foreach ($invoices as $invoice)
              @php
                  $date = $invoice['date_range'];
              @endphp
              <tr>
                  <td class="text-primary text-start fw-normal" style="text-align: left; font-weight: bold;">
                      {{ date($headerFormats[$period], strtotime($date)) }}
                  </td>
                  <td>{{ $invoice['code'] }}</td>
                  <td>{{ date('M d, Y', strtotime($invoice['inv_date'])) }}</td>
                  <td>{{ $invoice['customer'] }}</td>
                  <td>{{ date('M d, Y', strtotime($invoice['due_date'])) }}</td>
                  <td></td>
                  <td style="text-align: center">
                    <b>{{ numReport($invoice_collections[$invoice['code']][$date] ?? 0) }}</b>
                  </td>
              </tr>
          @endforeach
        </tbody>
      </table>
    
  </div>
{{-- @endforeach --}}
