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
</style>
@include('reports.aging-report.ar-layout')
<div class="card">
  <div class="card-body">
<table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
  <thead style="background-color: white">
    <tr class="text-end">
      <th class="dtheader" style="text-align: left">Date</th>
      @if (request()->perspective == 'with_cash_balance_perspective')
        <th class="dtheader">
          Cash Balance Beginning
        </th>
      @endif
      <th class="dtheader">Actual Invoice Collections</th>
      <th class="dtheader">Actual Advance Collections</th>
      <th class="dtheader">Actual Other Inflows</th>
      <th class="dtheader">Actual Cash Inflows</th>
      <th class="dtheader">Actual Disbursements</th>
      <th class="dtheader">Net Cash Flow </th>
      @if (request()->perspective == 'with_cash_balance_perspective')
        <th class="dtheader">
          Cash Balance Ending
        </th>
      @endif
    </tr>
  </thead>
  <tbody class="text-end">
    @php
      $headerFormats = [
        'daily' => 'M d',
        'weekly' => 'M d',
        'monthly' => 'M Y',
        'quarterly' => 'M Y',
        'annually' => 'Y'
    ];
    @endphp
    @foreach ($dateRanges as $index => $date)
      <tr>
        <td class="text-primary text-start fw-normal" style="text-align: left; font-weight: bold;">
          {{ date($headerFormats[$period], strtotime($date)) }}
        </td>
        @if (request()->perspective == 'with_cash_balance_perspective')
          <td style="text-align: center">
            {{ numReport($beginnings[$date]) }}
          </td>
        @endif
        <!-- Invoice collection --> 
        <td style="text-align: center">
          {{ numReport($actual_invoice_collection[$date]) }}
        </td>
        <!-- Advance Collection -->
        <td style="text-align: center">
          {{ numReport($actual_receipts[$date]) }}
        </td>
        <!-- Actual Other Inflow -->
        <td style="text-align: center">
          {{ numReport($actual_other_inflows[$date]) }}
        </td>
        <td style="text-align: center">
          {{ numReport($sumActualInflows[$date]) }}
        </td>
        <td style="text-align: center">
          @if($disbursements[$date] > 0)
            ({{ numReport($disbursements[$date]) }})
          @else
            <!-- Blank -->
          @endif
        </td>
        <td style="text-align: center">
          @php
            $currentNet = $net_cash_flow[$date];
            $previousNet = $index > 0 ? $net_cash_flow[$dateRanges[$index - 1]] : null;
            $isPositive = $currentNet > 0;
          @endphp
          @if($isPositive)
            {{ $isPositive ? numReport($currentNet) : '(' . numReport($currentNet) . ')' }}
          @else
            {{ moneyFormat($currentNet, true) }}
          @endif
        </td>
        @if (request()->perspective == 'with_cash_balance_perspective')
          <td style="text-align: center">
            {{ numReport($endings[$date]) }}
          </td>
        @endif
      </tr>
    @endforeach
  </tbody>
  {{-- <tfoot class="ar-totals-footer text-end">
    <tr>
      <th class="subheader fs-5 text-start">
        Total Collected
      </th>
      <th>
        {{ format2Dec(array_sum($invoice_collections['sales'])) }}
      </th>
      <th>
        {{ format2Dec(array_sum($invoice_collections['service'])) }}
      </th>
      <th>
        {{ format2Dec(array_sum($invoice_collections['progress-billing'])) }}
      </th>
    </tr>
  </tfoot> --}}
</table>
  </div>
</div>
