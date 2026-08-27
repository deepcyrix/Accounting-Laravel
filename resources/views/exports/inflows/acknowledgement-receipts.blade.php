<table>
  <thead>
  <tr>
      <th>ARID</th>
      <th>Reference Code</th>
      <th>Organization</th>
      <th>Branch Code</th>
      <th>Status</th>
      <th>Received From</th>
      <th>Bank</th>
      <th>Receiver</th>
      <th>Amount</th>
      <th>Bank Account #</th>
      <th>Purpose</th>
      <th>Received Date</th>
      <th>Form File</th>
      <th>Alternative Doc Reference Links</th>
      @foreach($parentColumns as $rootName)
        <th>{{ $rootName }}</th>
      @endforeach
      <th>Creator</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    <tr>
      <td>{{ $row->code ?? '-' }}</td>
      <td>{{ $row->code_optional ?? '-' }}</td>
      <td>{{ $row->organization->name }}</td>
      <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
      <td>{{ $row->currentStatus()->name ?? '-' }}</td>
      <td>{{ $row->received_from ?? '-' }}</td>
      <td>{{ $row->bank->name ?? '-' }}</td>
      <td>{{ $row->receiver ?? '-' }}</td>
      <td>{{ $row->amount ?? '-' }}</td>
      <td>{{ $row->reference ?? '-' }}</td>
      <td>{{ $row->purpose ?? '-' }}</td>
      <td>{{ date('m/d/Y', strtotime($row->received_date)) }}</td>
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
  <tr>
    <td colspan="8">Total Amount</td>
    <td>{{ $rows->sum('amount') }}</td>
  </tr>
  @if ($startdate && $enddate)
    <tr>
      <td>
        <strong>Period</strong>
      </td>
      <td>{{ date('M-d-Y', strtotime($startdate)) ?? '' }}</td>
      <td>{{ date('M-d-Y', strtotime($enddate)) ?? '' }}</td>
    </tr>
  @endif
  </tbody>
</table>