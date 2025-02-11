<table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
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
      <th class="text-primary text-start fw-normal">Cash Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['cashVouchers'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">Check Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['checkVouchers'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">Petty Cash Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['pettyCashVouchers'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">Telex Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['telexVouchers'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th class="text-primary text-start fw-normal">Disbursement Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['disbursementVouchers'][$date]) }}</td>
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
          {{ format2Dec($sum_payment_listings[$date]) }}
        </td>
      @endforeach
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