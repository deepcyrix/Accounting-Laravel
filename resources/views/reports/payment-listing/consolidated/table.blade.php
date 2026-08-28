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
          <x-sortable-header :column="$date" :label="date($headerFormats[$period], strtotime($date))" />
        </th>
      @endforeach
    </tr>
  </thead>
  <tbody class="text-end">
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
        <th class="text-primary text-start fw-normal">{{ $voucherLabels[$voucherType] }}</th>
        @foreach($dateRanges as $date)
          <td>{{ numReport($payment_listings[$voucherType][$date]) }}</td>
        @endforeach
      </tr>
    @endforeach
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