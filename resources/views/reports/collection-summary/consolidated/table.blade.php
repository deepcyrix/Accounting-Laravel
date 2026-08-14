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
      $categoryLabels = [
        'sales' => 'Sales Invoice Collections',
        'service' => 'Service Billing Collections',
        'progress-billing' => 'Progress Billing Invoice Collections',
      ];
    @endphp
    @foreach($categoryOrder as $category)
      <tr>
        <th class="text-primary text-start fw-normal">{{ $categoryLabels[$category] }}</th>
        @foreach($dateRanges as $date)
          <td>
            {{ numReport($invoice_collections[$category][$date]) }}
          </td>
        @endforeach
      </tr>
    @endforeach
  </tbody>
  <tfoot class="ar-totals-footer text-end">
    <tr>
      <th class="subheader fs-5 text-start">
        Total Collected
      </th>
      @foreach($dateRanges as $date)
        <td class="ar-total fw-bold">
          {{ format2Dec($sum_invoice_collections[$date]) }}
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>
