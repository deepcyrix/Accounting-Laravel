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
    page-break-after: always;
  }

</style>
@include('reports.aging-report.ar-layout')

<div class="card mb-3 bg-white">
  <table class="table card-table table-vcenter text-nowrap">
    <thead style="background-color: white">
      <tr class="text-end">
        <th class="dtheader" style="text-align: left">Date</th>
        <th class="dtheader text-end">Sales Invoice Collections</th>
        <th class="dtheader text-end">Service Invoice Collections</th>
        <th class="dtheader text-end">Progress Billing Invoice Collections</th>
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
          <td class="text-primary text-end fw-normal" style="text-align: left; font-weight: bold;">
            {{ date($headerFormats[$period], strtotime($date)) }}
          </td>
          <td style="text-align: right">{{ numReport($invoice_collections['sales'][$date]) }}</td>
          <td style="text-align: right">{{ numReport($invoice_collections['service'][$date]) }}</td>
          <td style="text-align: right">{{ numReport($invoice_collections['progress-billing'][$date]) }}</td>
        </tr>
      @endforeach
    </tbody>
    <tfoot class="ar-totals-footer text-end">
      <tr class="">
        <th class="subheader fs-4 text-end">
          Total Collected
        </th>
        <td class="ar-total">
          {{ format2Dec(array_sum($invoice_collections['sales'])) }}
        </td>
        <td class="ar-total">
          {{ format2Dec(array_sum($invoice_collections['service'])) }}
        </td>
        <td class="ar-total">
          {{ format2Dec(array_sum($invoice_collections['progress-billing'])) }}
        </td>
      </tr>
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

{{-- <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
  <thead style="background-color: white">
    <tr class="text-end">
      <th class="dtheader"></th>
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
    <tr>
      <th class="text-primary text-start fw-normal">Sales Invoice Collections</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoice_collections['sales'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">Service Invoice Collections</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoice_collections['service'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">Progress Billing Invoice Collections</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoice_collections['progress-billing'][$date]) }}</td>
      @endforeach
    </tr>
  </tbody>
  <tfoot class="ar-totals-footer text-end">
    <tr>
      <th class="subheader fs-5 text-start">
        Total Collected
      </th>
      @foreach($dateRanges as $index => $date)
        <td class="ar-total fw-bold">
          {{ format2Dec($sum_invoice_collections[$date]) }}
        </td>
      @endforeach
    </tr>
  </tfoot>
</table> --}}