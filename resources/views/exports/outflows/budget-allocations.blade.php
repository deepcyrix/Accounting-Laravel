<table>
  <thead>
    <tr>
        <th>BAID</th>
        <th>Organization ID</th>
        <th>Organization</th>
        <th>Status</th>
        <th>Date</th>
        <th>Requestor</th>
        <th>Purpose</th>
        <th>Payee</th>
        <th>Project</th>
        <th>Total Amount</th>
        <th>Notes</th>
        <th>BAID Item Name</th>
        <th>BAID Item Amount</th>
        <th>Form File</th>
        <th>Creator</th>
        <th>Created At</th>
        <th>Last Udpate</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($rows as $row)
      @foreach($row->allocationItems as $item)
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->organization->code }}</td>
          <td>{{ $row->organization->name }}</td>
          @switch($row->status)
            @case('draft')
              <td>Draft</td>
              @break
            @case('processed')
              <td>Completed</td>
              @break
            @case('active')
              <td>Ongoing</td>
              @break
            @default
              <td>None</td>
          @endswitch
          <td>{{ $row->request_date ? date('m/d/Y', strtotime($row->request_date)) : null }}</td>
          <td>{{ $row->requestor }}</td>
          <td>{{ $row->purpose }}</td>
          <td>{{ $row->payee->entry }}</td>
          <td>{{ $row->project?->name }}</td>
          <td>{{ $row->total_amt }}</td>
          <td>{{ $row->notes }}</td>
          <td>{{ $item->allocation_item }}</td>
          <td>{{ $item->approx_amt }}</td>
          <td>{{ $row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : '' }}</td>
          <td>{{ $row->creator->full_name }}</td>
          <td>{{ date('m/d/Y H:i A', strtotime($item->created_at)) }}</td>
          <td>{{ date('m/d/Y H:i A', strtotime($item->updated_at)) }}</td>
        </tr>
      @endforeach
    @endforeach
    <tr>
      <td colspan="9">Overall Total Amount</td>
      <td>{{ $rows->sum('total_amt') }}</td>
    </tr>
  </tbody>
</table>