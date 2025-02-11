<table>
  <thead>
    <tr>
      <th></th>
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
        <th>
          {{ date($headerFormats[$period], strtotime($date)) }}
        </th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    <tr>
      <th>Cash Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['cashVouchers'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Check Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['checkVouchers'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Petty Cash Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['pettyCashVouchers'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Telex Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['telexVouchers'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Disbursement Vouchers</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($payment_listings['disbursementVouchers'][$date]) }}</td>
      @endforeach
    </tr>
  </tbody>
  <tfoot>
    <tr>
      <th>
        Total Collected
      </th>
      @foreach($dateRanges as $index => $date)
        <td>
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