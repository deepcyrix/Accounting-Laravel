<table>
  <thead>
  <tr>
      <th>SOID</th>
      <th>Reference Code</th>
      <th>Organization</th>
      <th>Branch Code</th>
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
      <th>Alternative Doc Reference Links</th>
      @foreach($parentColumns as $rootName)
        <th>{{ $rootName }}</th>
      @endforeach
      <th>Creator</th>
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
    @foreach ($row->salesOrderItems as $item)
      @forelse ($item->itemBreakdowns as $ib)
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->code_optional ?? '-' }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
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
          <td>
            @if ($row->hasFormFile())
              <a href="{{ route('portal.media-files.retrieve', $row->ff_uuid) }}">
                {{ route('portal.media-files.retrieve', $row->ff_uuid) }}
              </a>
            @endif
            {{-- {{ $row->hasFormFile() ? route('portal.media-files.retrieve',$row->ff_uuid) : '' }} --}}
          </td>
          <td>
            @if ($row->hasFormFile())
              @if ($row->attachmentFormFile && $row->attachmentFormFile->attachment)
                <a href="{{ route('portal.media-files.retrieve', $row->ff_uuid) }}">
                  {{ route('portal.media-files.retrieve', $row->ff_uuid) }}
                </a>
              @endif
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
      @empty
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->code_optional ?? '-' }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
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
          <td>
            @if ($row->hasFormFile())
              @if ($row->attachmentFormFile && $row->attachmentFormFile->attachment)
                <a href="{{ route('portal.media-files.retrieve', $row->ff_uuid) }}">
                  {{ route('portal.media-files.retrieve', $row->ff_uuid) }}
                </a>
              @endif
            @endif
            {{-- {{ $row->hasFormFile() ? route('portal.media-files.retrieve',$row->ff_uuid) : '' }} --}}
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
      @endforelse
    @endforeach
  @endforeach
  <tr>
    <td colspan="5">Total Amount</td>
    <td>
      {{ $rows->sum('amount') }}
    </td>
  </tr>
  </tbody>
</table>