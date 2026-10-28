<table>
  <thead>
  <tr>
      <th>OTID</th>
      <th>Reference Code</th>
      <th>Period ID</th>
      <th>Organization</th>
      <th>Branch Code</th>
      <th>Status</th>
      <th>Project</th>
      <th>Description</th>
      <th>Frequency</th>
      <th>Expected Date</th>
      <th>Applicable Period</th>
      <th>Item</th>
      <th>Item ID</th>
      <th>Amount</th>
      <th>Total Expected Amount</th>
      <th>Received Date</th>
      <th>Form File</th>
      <th>Alternative Doc Reference Links</th>
      <th>Creator</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    @foreach ($row->items as $item)
      @php
        switch ($row->latestStatus?->name) {
          case 'Active':
            $status = 'Ongoing';
            break;
          case 'Received':
            $status = 'Completed';
            break;
          default:
            $status = 'Draft';
        }
      @endphp
      <tr>
        <td>{{ $row->code ?? '-' }}</td>
        <td>{{ $row->code_optional ?? '-' }}</td>
        <td>{{ $row->otherInflowPeriod?->code ?? '-' }}</td>
        <td>{{ $row->organization->name }}</td>
        <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
        <td>{{ $status }}</td>
        <td>{{ $row->project->name ?? '-' }}</td>
        <td>{{ $row->description }}</td>
        <td>{{ $row->frequency }}</td>
        <td>{{ date('m/d/Y', strtotime($row->expected_date)) ?? '-' }}</td>
        <td>{{ $row->frequency != 'onetime' ? date('M d, Y', strtotime($row->start_date)) . '-' . date('M d, Y', strtotime($row->end_date)) : '-' }}</td>
        <td>{{ $item->inflow_item }}</td>
        <td>{{ $item->code }}</td>
        <td>{{ $item->expected_amt }}</td>
        <td>{{ $row->total_expected_amt ?? '-' }}</td>
        <td>{{ $row->received_date != null ? date('m/d/Y', strtotime($row->received_date)) : '-' }}</td>
        <td>
          @if ($row->hasFormFile())
            @if ($row->attachmentFormFile->attachment)
              <a href="{{ route('portal.media-files.retrieve', $row->ff_uuid) }}">
                {{ route('portal.media-files.retrieve', $row->ff_uuid) }}
              </a>
            @endif
          @endif
          {{-- {{ $row->hasFormFile() ? route('portal.media-files.retrieve', $row->ff_uuid) : '' }} --}}
        </td>
        <td>
          @if ($row->attachmentFormFile && $row->attachmentFormFile->document_link)
            <a href="{{ $row->attachmentFormFile->document_link }}">
              {{ $row->attachmentFormFile->document_link }}
            </a>
          @endif
        </td>
        <!-- Category Level Columns (all empty) -->
        @foreach($parentColumns as $rootId => $rootName)
          <td>
            {{ $row->categoryColumns[$rootId] ?? '-' }}
          </td>
        @endforeach
        <td>{{ $row->creator?->full_name }}</td>
      </tr>
    @endforeach
  @endforeach
  <tr>
    <td colspan="14">Overall Total Expected Amount</td>
    <td>{{ $rows->sum('total_expected_amt') }}</td>
  </tr>
  </tbody>
</table>
