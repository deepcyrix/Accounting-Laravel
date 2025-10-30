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

@foreach ($vendors as $rangeIndex => $vendor)
  <div class="page-break">
    <h2>{{ $vendor->entry }}</h2>
    {{-- <p>Date Range: {{ $dateRange['start_date'] }} to {{ $dateRange['end_date'] }}</p> --}}
    <div class="card">

      <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th class="dtheader">PRID</th>
            <th class="dtheader">Request Date</th>
            <th class="dtheader">Vendor</th>
            <th class="dtheader">Requested Payment Date</th>
            <th class="dtheader"></th>
            <th class="dtheader">Voucher Amount</th>
            <th class="dtheader">Date Range</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($paymentRequests as $paymentRequest)
            @if ($paymentRequest['vendor_code'] == $vendor->code)
              <tr>
                <td>{{ $paymentRequest['code'] }}</td>
                <td>{{ date('M d, Y', strtotime($paymentRequest['request_date'])) }}</td>
                <td>{{ $paymentRequest['vendor'] }}</td>
                <td>{{ date('M d, Y', strtotime($paymentRequest['req_payment_date'])) }}</td>
                <td></td>
                <td style="text-align: center">{{ numReport($paymentRequest['voucher_amount'] ?? 0) }}</td>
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
                  {{ date($headerFormats[$period], strtotime($paymentRequest['date_range'])) }}
                </td>
              </tr>
            @endif
          @empty
            <tr>
              <td colspan="7" class="text-center">
                No entries to show
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endforeach