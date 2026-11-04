<table>
  <thead>
  <tr>
      <th>INVID</th>
      <th>Reference Code</th>
      <th>Organization</th>
      <th>Branch Code</th>
      <th>Status</th>
      <th>Customer</th>
      <th>Invoice Date</th>
      <th>Due Date</th>
      <th>Item</th>
      <th>Description</th>
      <th>{{ $header }}</th>
      <th>Unit Cost</th>
      <th>Subtotal</th>
      <th>VAT Type</th>
      <th>VAT Sales</th>
      <th>VAT Zero Rated</th>
      <th>VAT Exempt</th>
      <th>Subtotal Sales</th>
      <th>VAT</th>
      <th>Amount</th>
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
    @foreach ($row->invoiceItems as $item)
      @forelse ($item->itemBreakdowns as $ib)
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->code_optional ?? '-' }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
          <td>{{ $row->userFacingStatus()->name ?? '-' }}</td>
          <td>{{ ucwords($row->customer?->entry ?? '-') }}</td>
          <td>{{ date('m/d/Y', strtotime($row->inv_date)) }}</td>
          <td>{{ date('m/d/Y', strtotime($row->due_date)) }}</td>
          <td>{{ $item->item ?? $item->serviceItem->name }}</td>
          <td>{{ $item->description ?? $item->serviceItem->description }}</td>
          <td>{{ $item->qty ?? '-' }}</td>
          <td>{{ $item->unit_cost ?? $item->serviceItem->amount }}</td>
          <td>{{ $item->subtotal }}</td>
          <td>{{ $item->vat_type ?? '-' }}</td>
          <td>{{ $row->vatable ?? '-' }}</td>
          <td>{{ $row->vatz ?? '-' }}</td>
          <td>{{ $row->vatx ?? '-' }}</td>
          <td>{{ $row->subtotal_sales ?? '-' }}</td>
          <td>{{ $row->vat ?? '-' }}</td>
          <td>{{ $row->total }}</td>
          <td>{{ $ib->description }}</td>
          <td>{{ $ib->qty }}</td>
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
      @empty
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->code_optional ?? '-' }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
          <td>{{ $row->userFacingStatus()->name ?? '-' }}</td>
          <td>{{ ucwords($row->customer?->entry ?? '-') }}</td>
          <td>{{ date('m/d/Y', strtotime($row->inv_date)) }}</td>
          <td>{{ date('m/d/Y', strtotime($row->due_date)) }}</td>
          <td>{{ $item->item ?? $item->serviceItem->name }}</td>
          <td>{{ $item->description ?? $item->serviceItem->description }}</td>
          <td>{{ $item->qty ?? '-' }}</td>
          <td>{{ $item->unit_cost ?? $item->serviceItem->amount }}</td>
          <td>{{ $item->subtotal }}</td>
          <td>{{ $item->vat_type ?? '-' }}</td>
          <td>{{ $row->vatable ?? '-' }}</td>
          <td>{{ $row->vatz ?? '-' }}</td>
          <td>{{ $row->vatx ?? '-' }}</td>
          <td>{{ $row->subtotal_sales ?? '-' }}</td>
          <td>{{ $row->vat ?? '-' }}</td>
          <td>{{ $row->total }}</td>
          <td></td> {{-- Breakdown --}}
          <td></td> {{-- Breakdown Quantity --}}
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
      @endforelse
    @endforeach
  @endforeach
  <tr>
    <td colspan="19">Total Amount</td>
    <td>{{ $rows->sum('total') }}</td>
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