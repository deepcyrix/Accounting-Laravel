{{-- AI-CONTEXT-NOTE:{"R":"Blade view for the Petty Cash Voucher (PCVID) Excel export with a Branch Code column.","A":[{"!!!":"App\\Exports\\Outflows\\PettyCashVoucherExport","CRITICAL":"Excel export renders from this view"}],"AB":[{"?":"PettyCashVoucher model","organizationBranch relation supplies branch_code"}],"E":[{"?":"Verify Branch Code appears after Organization in exported xlsx"}]} --}}
<table>
  <thead>
    <tr>
        <th>PCVID</th>
        <th>Reference Code</th>
        <th>Organization</th>
        <th>Branch Code</th>
        <th>Status</th>
        <th>Date</th>
        {{-- <th>PRID</th> --}}
        <th>Payee</th>
        <th>Payor</th>
        <th>Subtotal Amount</th>
        <th>VAT Sales</th>
        <th>VAT Zero-Rated</th>
        <th>VAT Exempt</th>
        <th>Non VAT</th>
        <th>Subtotal Sales</th>
        <th>VAT</th>
        <th>Total VAT Inclusive</th>
        <th>ATC Code</th>
        <th>Less: Withholding Tax</th>
        <th>Total Amount</th>
        <th>PCV Item Name</th>
        <th>PCV Item Amount</th>
        <th>PCV Item Attachment</th>
        <th>PCV Doc Link</th>
        <th>Approved By</th>
        <th>Approved On</th>
        <th>Approval ID</th>
        @foreach($parentColumns as $rootName)
          <th>{{ $rootName }}</th>
        @endforeach
        <th>Creator</th>
        <th>Date Drafted</th>
        <th>Date Submitted</th>
        <th>Created At</th>
        <th>Last Update</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($rows as $row)
      @foreach($row->pettyCashItems as $cvi)
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->code_optional ?? '-' }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
          @switch($row->latestStatus?->name)
            @case('draft')
              <td>Draft</td>
              @break
            @case('submitted')
              <td>For Approval</td>
              @break
            @case('uploaded')
              <td>Approved</td>
              @break
            @case('approved')
              <td>Closed</td>
              @break
            @default
              <td>None</td>
          @endswitch
          <td>{{ $row->date ? date('m/d/Y', strtotime($row->date)) : null }}</td>
          <td>{{ $row->payee?->entry }}</td>
          <td>{{ $row->payor }}</td>
          <!-- Subtotal Amount -->
          <td>{{ $row->total_vat_inc }}</td>
          <!-- VAT Sales -->
          <td>{{ $row->vatable }}</td>
          <!-- VAT Zero-Rated -->
          <td>{{ $row->vatz }}</td>
          <!-- VAT Exempt -->
          <td>{{ $row->vatx }}</td>
          <!-- Non VAT -->
          <td>{{ $row->non_vat }}</td>
          <!-- Subtotal Sales -->
          <td>{{ $row->total_vat_ex }}</td>
          <!-- VAT -->
          <td>{{ $row->vat }}</td>
          <!-- Total VAT Inclusive -->
          <td>{{ $row->total_vat_inc }}</td>
          <!-- ATC Code -->
          <td>{{ $row->taxCode?->atc_entry }}</td>
          <!-- Less: Withholding Tax -->
          <td>{{ $row->ewt }}</td>
          <!-- Total Amount -->
          <td>
            @if ($row->ewt_amount > 0 || $row->total_lewt > 0)
              {{ $row->total_lewt }}
            @else
              {{ $row->total_amt }}
            @endif
          </td>
          <td>{{ $cvi->name }}</td>
          <td>{{ $cvi->amt }}</td>
          <td>
            @if ($cvi->attachments()?->first()?->uuid)
              @if ($cvi->attachments()?->first()?->attachment)
                <a href="{{ route('portal.media-files.retrieve', $cvi->attachments()->first()->uuid) }}">
                  {{ route('portal.media-files.retrieve', $cvi->attachments()->first()->uuid) }}
                </a>
              @endif
            @endif
            {{-- {{ $cvi->attachments->first()?->uuid ? route('portal.media-files.retrieve', $cvi->attachments->first()->uuid) : '-' }} --}}
          </td>
          <td>
            @if ($cvi->attachments()->first()?->uuid)
              @if ($cvi->attachments()->first()->document_link)
                <a href="{{ $cvi->attachments()->first()->document_link }}">
                  {{ $cvi->attachments()->first()->document_link }}
                </a>
              @endif
            @endif
          </td>
          {{-- Approver --}}
          @php
            $approver = $row->approvers->where('type', 'approver')->first();
          @endphp
          @if($approver)
            <td>{{ $approver->creator?->full_name }}</td>
            <td>{{ date('m/d/Y H:i:s', strtotime($approver->date_approved)) }}</td>
            <td>{{ $approver->code }}</td>
          @else
            <td></td>
            <td></td>
            <td></td>
          @endif
          <!-- Category Level Columns (all empty) -->
          @foreach($parentColumns as $rootId => $rootName)
            <td>
              {{ $row->categoryColumns[$rootId] ?? '-' }}
            </td>
          @endforeach
          <td>{{ $row->creator?->full_name }}</td>
          <td>{{ $row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null }}</td>
          <td>{{ $row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null }}</td>
          <td>{{ date('m/d/Y H:i A', strtotime($cvi->created_at)) }}</td>
          <td>{{ date('m/d/Y H:i A', strtotime($cvi->updated_at)) }}</td>
        </tr>
      @endforeach
    @endforeach
    <tr>
      <td colspan="6">Overall Total Amount</td>
      <td>{{ $rows->sum('total_amt') }}</td>
    </tr>
    @if ($startDate && $endDate)
      <tr>
        <td>
          <strong>Period</strong>
        </td>
        <td>{{ date('M-d-Y', strtotime($startDate)) ?? '' }}</td>
        <td>{{ date('M-d-Y', strtotime($endDate)) ?? '' }}</td>
      </tr>
    @endif
  </tbody>
</table>