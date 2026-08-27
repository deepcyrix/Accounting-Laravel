{{-- AI-CONTEXT-NOTE:{"R":"Blade view for the Cash Advance liquidation Excel export with a Branch Code column.","A":[{"!!!":"App\\Exports\\Outflows\\PerCashAdvanceLiquidation","CRITICAL":"Excel export renders from this view"}],"AB":[{"?":"CashAdvance/ProjectCashAdvance model","organizationBranch relation supplies branch_code"}],"E":[{"?":"Verify Branch Code appears after Organization in exported xlsx"}]} --}}
<table>
  <thead>
    <tr>
        <th>CAID</th>
        <th>Reference Code</th>
        <th>Organization</th>
        <th>Branch Code</th>
        <th>Status</th>
        <th>Requestor</th>
        @if ($project)
          <th>Project</th>
        @endif
        <th>SD ID</th>
        <th>Date</th>
        <th>Liquidation Item</th>
        <th>Item Purpose</th>
        <th>Budget Amount</th>
        <th>Actual Amount</th>
        <th>Supplier</th>
        <th>Reference No.</th>
        <th>Attachment</th>
        <th>Alternative Reference Doc Link</th>
        @foreach($parentColumns as $rootName)
          <th>{{ $rootName }}</th>
        @endforeach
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
      @forelse ($row->liquidations as $lq)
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
          <!-- Requestor -->
          <td>{{ $row->requestor }}</td>
          <!-- Project -->
          @if ($project)
            <td>{{ $row->project->name ?? '-' }}</td>
          @endif
          <!-- SD ID -->
          <td>{{ $lq->code ?? '-' }}</td>
          <!-- Date -->
          <td>{{ $lq->date ? date('m/d/Y', strtotime($lq->date)) : '-' }}</td>
          <!-- Liquidation Item -->
          <td>{{ $lq->budget_item ?? '-' }}</td>
          <!-- Item Purpose -->
          <td>{{ $lq->purpose ?? '-' }}</td>
          <!-- Budget Amount -->
          <td>{{ $lq->budget_amt ?? '-' }}</td>
          <!-- Actual Amount -->
          <td>{{ $lq->actual_amt ? $lq->actual_amt : '-' }}</td>
          <!-- Supplier -->
          <td>{{ $lq->supplier ?? '-' }}</td>
          <!-- Reference No. -->
          <td>{{ $lq->ref_no ?? '-' }}</td>
          <!-- Attachment -->
          <td>
            @if ($lq->attachments()->first()->uuid)
              @if ($lq->attachments()->first()->attachment)
                <a href="{{ route('portal.media-files.retrieve', $lq->attachments()->first()->uuid) }}">
                  {{ route('portal.media-files.retrieve', $lq->attachments()->first()->uuid) }}
                </a>
              @endif
            @endif
            {{-- {{ $lq->attachments->first()?->uuid ? route('portal.media-files.retrieve', $lq->attachments->first()->uuid) : '-' }} --}}
          </td>
          <td>
            @if ($lq->attachments()->first()->uuid)
              @if ($lq->attachments()->first()->document_link)
                <a href="{{ $lq->attachments()->first()->document_link }}">
                  {{ $lq->attachments()->first()->document_link }}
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
        </tr>
      @empty
        <tr>
          <!-- BLANK -->
        </tr>
      @endforelse
      
      
    @endforeach
    {{-- <tr>
      <td colspan="8">Total Budget Amount</td>
      <td><b>{{ $rows->sum('budget_amt') }}</b></td>
      <td><b>{{ $rows->sum('actual_amt') }}</b></td>
    </tr> --}}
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