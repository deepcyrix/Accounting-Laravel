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
  <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-end">
        <th class="dtheader" style="text-align: left">Date</th>
        <th class="dtheader text-end">Cash Vouchers</th>
        <th class="dtheader text-end">Check Vouchers</th>
        <th class="dtheader text-end">Petty Cash Vouchers</th>
        <th class="dtheader text-end">Telex Vouchers</th>
        <th class="dtheader text-end">Disbursement Vouchers</th>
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
      @foreach ($dateRanges as $date)
        <tr>
          <td class="text-primary text-start fw-normal" style="text-align: left; font-weight: bold;">
            {{ date($headerFormats[$period], strtotime($date)) }}
          </td>
          <td style="text-align: right">{{ numReport($payment_listings['cashVouchers'][$date]) }}</td>
          <td style="text-align: right">{{ numReport($payment_listings['checkVouchers'][$date]) }}</td>
          <td style="text-align: right">{{ numReport($payment_listings['pettyCashVouchers'][$date]) }}</td>
          <td style="text-align: right">{{ numReport($payment_listings['telexVouchers'][$date]) }}</td>
          <td style="text-align: right">{{ numReport($payment_listings['disbursementVouchers'][$date]) }}</td>
        </tr>
      @endforeach
    </tbody>
    <tfoot class="ar-totals-footer text-end">
      <tr>
        <th class="subheader fs-5 text-start">
          Total Collected
        </th>
        <td class="ar-total">
          {{ format2Dec(array_sum($payment_listings['cashVouchers'])) }}
        </td>
        <td class="ar-total">
          {{ format2Dec(array_sum($payment_listings['checkVouchers'])) }}
        </td>
        <td class="ar-total">
          {{ format2Dec(array_sum($payment_listings['pettyCashVouchers'])) }}
        </td>
        <td class="ar-total">
          {{ format2Dec(array_sum($payment_listings['telexVouchers'])) }}
        </td>
        <td class="ar-total">
          {{ format2Dec(array_sum($payment_listings['disbursementVouchers'])) }}
        </td>
      </tr>
    </tfoot>
  </table>
</div>


