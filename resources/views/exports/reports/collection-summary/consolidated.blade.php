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
      $categoryLabels = [
        'sales' => 'Sales Invoice Collections',
        'service' => 'Service Billing Collections',
        'progress-billing' => 'Progress Billing Invoice Collections',
      ];
    @endphp
    @foreach($categoryOrder as $categoryKey)
      <tr>
        <th>{{ $categoryLabels[$categoryKey] }}</th>
        @foreach($dateRanges as $date)
          <td>{{ numReport($invoice_collections[$categoryKey][$date]) }}</td>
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
