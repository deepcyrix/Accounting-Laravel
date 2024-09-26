<table>
  <thead>
  <tr>
      <th>ARID</th>
      <th>Organization</th>
      <th>Status</th>
      <th>Received From</th>
      <th>Bank</th>
      <th>Receiver</th>
      <th>Amount</th>
      <th>Reference</th>
      <th>Purpose</th>
      <th>Received Date</th>
      <th>Form File</th>
      <th>Creator</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    <tr>
      <td>{{ $row->code ?? '-' }}</td>
      <td>{{ $row->organization->name }}</td>
      <td>{{ $row->currentStatus()->name ?? '-' }}</td>
      <td>{{ $row->received_from ?? '-' }}</td>
      <td>{{ $row->bank->name ?? '-' }}</td>
      <td>{{ $row->receiver ?? '-' }}</td>
      <td>{{ $row->amount ?? '-' }}</td>
      <td>{{ $row->reference ?? '-' }}</td>
      <td>{{ $row->purpose ?? '-' }}</td>
      <td>{{ date('m/d/Y', strtotime($row->received_date)) }}</td>
      <td>{{ $row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : '' }}</td>
      <td>{{ $row->creator?->full_name }}</td>
    </tr>
  @endforeach
  <tr>
    <td colspan="6">Total Amount</td>
    <td>{{ $rows->sum('amount') }}</td>
  </tr>
  </tbody>
</table>