{{-- AI-CONTEXT-NOTE:{"R":"Blade view for the Cash Voucher (CAVID) Excel export with a Branch Code column.","A":[{"!!!":"App\\Exports\\Outflows\\CashVoucherExport","CRITICAL":"Excel export renders from this view"}],"AB":[{"?":"CashVoucher model","organizationBranch relation supplies branch_code"}],"E":[{"?":"Verify Branch Code appears after Organization in exported xlsx"}]} --}}
<table>
  <thead>
    <tr>
        <th>CAVID</th>
        <th>Reference Code</th>
        <th>Organization</th>
        <th>Branch Code</th>
        <th>Status</th>
        <th>Date</th>
        <th>Address</th>
        {{-- <th>PRID</th> --}}
        <th>Payee</th>
        <!-- VAT Breakdown -->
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
        <th>Total Amount Requested</th>

        <th>Receiver</th>
        <th>CAV Item Name</th>
        <th>CAV Item Amount</th>
        <th>Creator</th>
        <th>Date Drafted</th>
        <th>Date Submitted</th>
        <th>Approved By</th>
        <th>Approved On</th>
        <th>Approval ID</th>
        @foreach($parentColumns as $rootName)
          <th>{{ $rootName }}</th>
        @endforeach
        <th>Created At</th>
        <th>Last Update</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($rows as $row)
      @foreach($row->cashItems as $cvi)
        <tr>
          <!-- Code -->
          <td>{{ $row->code }}</td>
          <!-- Reference Code -->
          <td>{{ $row->code_optional ?? '-' }}</td>
          <!-- Organization -->
          <td>{{ $row->organization->name }}</td>
          <!-- Branch Code -->
          <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
          <!-- Status -->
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
          <!-- Date -->
          <td>{{ $row->date ? date('m/d/Y', strtotime($row->date)) : null }}</td>
          <!-- Address -->
          <td>{{ $row->address }}</td>
          <!-- PRID -->
          {{-- <td>{{ $row->paymentRequest ? $row->paymentRequest->code : null }}</td> --}}
          <!-- Payee -->
          <td>{{ $row->payee?->entry ?? '-' }}</td>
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
          <!-- Total Amount Requested -->
          <td>
            @if ($row->ewt_amount > 0 || $row->total_lewt > 0)
              {{ $row->total_lewt }}
            @else
              {{ $row->total_amt }}
            @endif
          </td>
          <!-- Receiver -->
          <td>{{ $row->receiver ?? null }}</td>
          <!-- CAV Item Name -->
          <td>{{ $cvi->name }}</td>
          <!-- CAV Item Amount -->
          <td>{{ $cvi->amt }}</td>
          <!-- Creator -->
          <td>{{ $row->creator?->full_name }}</td>
          <td>{{ $row->drafted_date ? date('m/d/Y H:i:s', strtotime($row->drafted_date)) : null }}</td>
          <td>{{ $row->submitted_date ? date('m/d/Y H:i:s', strtotime($row->submitted_date)) : null }}</td>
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
          <td>{{ date('m/d/Y H:i A', strtotime($cvi->created_at)) }}</td>
          <td>{{ date('m/d/Y H:i A', strtotime($cvi->updated_at)) }}</td>
        </tr>
      @endforeach
    @endforeach
    <tr>
      <td colspan="8">Overall Total Amount Requested</td>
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