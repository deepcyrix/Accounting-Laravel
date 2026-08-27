{{-- AI-CONTEXT-NOTE:{"R":"Blade view for the Budget Allocation (BAID) Excel export with a Branch Code column.","A":[{"!!!":"App\\Exports\\Outflows\\BudgetAllocationExport","CRITICAL":"Excel export renders from this view"}],"AB":[{"?":"BudgetAllocation model","organizationBranch relation supplies branch_code"}],"E":[{"?":"Verify Branch Code appears after Organization in exported xlsx"}]} --}}
<table>
  <thead>
    <tr>
        <th>BAID</th>
        <th>Reference Code</th>
        <th>Organization</th>
        <th>Branch Code</th>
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
        <th>Approved By</th>
        <th>Approved On</th>
        <th>Approval ID</th>
        @foreach($parentColumns as $rootName)
          <th>{{ $rootName }}</th>
        @endforeach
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
          <td>{{ $row->code_optional ?? '-' }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $row->organizationBranch?->branch_code ?? '-' }}</td>
          @switch($row->latestStatus?->name)
            @case('Draft')
              <td>Draft</td>
              @break
            @case('Processed')
              <td>Completed</td>
              @break
            @case('Active')
              <td>Ongoing</td>
              @break
            @case('Payment Request Initiated')
              <td>Payment Request Initiated</td>
              @break
            @default
              <td>None</td>
          @endswitch
          <td>{{ $row->approx_date ? date('m/d/Y', strtotime($row->approx_date)) : null }}</td>
          <td>{{ $row->requestor }}</td>
          <td>{{ $row->purpose }}</td>
          <td>{{ $row->payee?->entry ?? '-' }}</td>
          <td>{{ $row->project?->name }}</td>
          <td>{{ $row->total_amt }}</td>
          <td>{{ $row->notes }}</td>
          <td>{{ $item->allocation_item }}</td>
          <td>{{ $item->approx_amt }}</td>
          {{-- Approver --}}
          @php
            $approver = $row->approvers->first();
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
          <td>{{ date('m/d/Y H:i A', strtotime($item->created_at)) }}</td>
          <td>{{ date('m/d/Y H:i A', strtotime($item->updated_at)) }}</td>
        </tr>
      @endforeach
    @endforeach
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