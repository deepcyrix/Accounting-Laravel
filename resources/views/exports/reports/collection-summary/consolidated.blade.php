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
      <th>Sales Invoice Collections</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoice_collections['sales'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Service Billing Collections</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoice_collections['service'][$date]) }}</td>
      @endforeach
    </tr>
    <tr>
      <th>Progress Billing Invoice Collections</th>
      @foreach($dateRanges as $date)
        <td>{{ numReport($invoice_collections['progress-billing'][$date]) }}</td>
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
          {{ format2Dec($sum_invoice_collections[$date]) }}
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
