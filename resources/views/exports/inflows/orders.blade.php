<table>
  <thead>
  <tr>
      <th>SOID</th>
      <th>Organization</th>
      <th>Status</th>
      <th>Customer</th>
      <th>Amount</th>
      <th>Date</th>
      <th>Project</th>
      <th>Item ID</th>
      <th>Item</th>
      <th>Description</th>
      <th>Quantity</th>
      <th>Unit Cost</th>
      <th>Subtotal</th>
      <th>Breakdown</th>
      <th>Breakdown Quantity</th>
      <th>Form File</th>
      <th>Creator</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    @foreach ($row->salesOrderItems as $item)
      @forelse ($item->itemBreakdowns as $ib)
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->currentStatus()->name ?? '-' }}</td>
          <td>{{ ucwords($row->customer?->entry ?? '-') }}</td>
          <td>{{ $row->amount }}</td>
          <td>{{ date('m/d/Y', strtotime($row->date)) }}</td>
          <td>{{ $row->project?->name }}</td>
          <td>{{ obfuscate($item->id) ?? '' }}</td>
          <td>{{ $item->item ?? '' }}</td>
          <td>{{ $item->description ?? '' }}</td>
          <td>{{ $item->qty ?? '' }}</td>
          <td>{{ $item->unit_cost ?? '' }}</td>
          <td>{{ $item->amount }}</td>
          <td>{{ $ib->description }}</td> {{-- Breakdown --}}
          <td>{{ $ib->qty }}</td> {{-- Breakdown Quantity --}}
          <td>{{ $row->hasFormFile() ? route('portal.media-files.retrieve',$row->ff_uuid) : '' }}</td>
          <td>{{ $row->creator?->full_name }}</td>
        </tr>
      @empty
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->currentStatus()->name ?? '-' }}</td>
          <td>{{ ucwords($row->customer?->entry ?? '-') }}</td>
          <td>{{ $row->amount }}</td>
          <td>{{ date('m/d/Y', strtotime($row->date)) }}</td>
          <td>{{ $row->project?->name }}</td>
          <td>{{ obfuscate($item->id) ?? '' }}</td>
          <td>{{ $item->item ?? '' }}</td>
          <td>{{ $item->description ?? '' }}</td>
          <td>{{ $item->qty ?? '' }}</td>
          <td>{{ $item->unit_cost ?? '' }}</td>
          <td>{{ $item->amount }}</td>
          <td></td> {{-- Breakdown --}}
          <td></td> {{-- Breakdown Quantity --}}
          <td>{{ $row->hasFormFile() ? route('portal.media-files.retrieve',$row->ff_uuid) : '' }}</td>
          <td>{{ $row->creator?->full_name }}</td>
        </tr>
      @endforelse
    @endforeach
  @endforeach
  <tr>
    <td colspan="4">Total Amount</td>
    <td>
      {{ $rows->sum('amount') }}
    </td>
  </tr>
  </tbody>
</table>