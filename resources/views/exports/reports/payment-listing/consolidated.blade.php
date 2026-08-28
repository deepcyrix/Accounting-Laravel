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
    @php
      $voucherLabels = [
        'cashVouchers' => 'Cash Vouchers',
        'checkVouchers' => 'Check Vouchers',
        'pettyCashVouchers' => 'Petty Cash Vouchers',
        'telexVouchers' => 'Telex Vouchers',
        'disbursementVouchers' => 'Disbursement Vouchers',
      ];
    @endphp
    @foreach ($voucherOrder as $voucherType)
      <tr>
        <th>{{ $voucherLabels[$voucherType] }}</th>
        @foreach($dateRanges as $date)
          <td>{{ numReport($payment_listings[$voucherType][$date]) }}</td>
        @endforeach
      </tr>
    @endforeach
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