{{-- AI-CONTEXT-NOTE:{"R":"Blade view for the Cash Advance (CAID) Excel export with a Branch Code column.","A":[{"!!!":"App\\Exports\\Outflows\\CashAdvanceExport","CRITICAL":"Excel export renders from this view"}],"AB":[{"?":"CashAdvance/ProjectCashAdvance model","organizationBranch relation supplies branch_code"}],"E":[{"?":"Verify Branch Code appears after Organization in exported xlsx"}]} --}}
<table>
  <thead>
    <tr>
        <th>CAID</th>
        <th>Reference Code</th>
        <th>Organization</th>
        <th>Branch Code</th>
        <th>Status</th>
        <th>CA Budget Amount</th>
        <th>CA Actual Amount</th>
        <th>Requestor</th>
        @if ($project)
        <th>Project</th>
        @endif
        <th>Purpose</th>
        <th>Request Date</th>
        <th>Variance</th>
        <th>Variance Value</th>
        <th>Payment Request</th>
        <th>Approved By</th>
        <th>Approved On</th>
        <th>Approval ID</th>
        @foreach($parentColumns as $rootName)
          <th>{{ $rootName }}</th>
        @endforeach
        <th>Creator</th>
        <th>Created At</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($rows as $row)
      @php
        switch($row->latestStatus?->name) {
            case 'submitted':
                $status = 'For Approval';
                break;
            case 'uploaded':
                $status = 'Pending Liquidation';
                break;
            case 'post-liquidated':
                $status = 'Post Liquidation';
                break;
            case 'liquidated':
                $status = 'Liquidated';
                break;
            case 'approved':
                $status = 'Closed';
                break;
            default:
                $status = 'Draft';
        }
      @endphp
      <tr>
        <!-- CAID -->
        <td>{{ $row->code }}</td>
        <!-- Reference Code -->
        <td>{{ $row->code_optional ?? '-' }}</td>
        <!-- Organization -->
        <td>{{ $row->organization->name }}</td>
        <!-- Branch Code -->
        <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
        <!-- Status -->
        <td>{{ $status }}</td>
        <!-- CA Budget Amount -->
        <td>{{ $row->budget_amt  }}</td>
        <!-- CA Actual Amount -->
        <td>{{ $row->actual_amt ? $row->actual_amt : '-' }}</td>
        <!-- Requestor -->
        <td>{{ $row->requestor }}</td>
        <!-- Project -->
        @if ($project)
          <td>{{ $row->project->name ?? '-' }}</td>
        @endif
        <!-- Purpose -->
        <td>{{ $row->purpose ?? '-' }}</td>
        <!-- Request Date -->
        <td>{{ $row->request_date ? date('m/d/Y', strtotime($row->request_date)) : '-' }}</td>
        <!-- Variance -->
        <td>{{ $row->variance ?? '-' }}</td>
        <!-- Variance Value -->
        <td>{{ $row->variance_value ?? '-' }}</td>
        <!-- Payment Request -->
        <td>{{ $row->paymentRequest ? $row->paymentRequest->code : '-' }}</td>
        {{-- Approver --}}
        @php
          $approver = $row->approvers->first();
        @endphp
        <!-- Approver Details -->
        @if($approver)
          <!-- Approved By -->
          <td>{{ $approver->creator?->full_name }}</td>
          <!-- Approved On -->
          <td>{{ date('m/d/Y H:i:s', strtotime($approver->date_approved)) }}</td>
          <!-- Approval ID -->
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
        <!-- Created By -->
        <td>{{ $row->creator?->full_name }}</td>
        <!-- Created At -->
        <td>{{ $row->created_at ? date('m/d/Y H:i A', strtotime($row->created_at)) : '-' }}</td>
      </tr>
      
    @endforeach
    <tr>
      <td colspan="4">Total Budget Amount</td>
      <td><b>{{ $rows->sum('budget_amt') }}</b></td>
      <td><b>{{ $rows->sum('actual_amt') }}</b></td>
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