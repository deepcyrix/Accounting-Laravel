<table>
  <thead>
    <tr>
        <th>CAID</th>
        <th>Organization</th>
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
        <th>Creator</th>
        <th>Created At</th>
        <th>SD ID</th>
        <th>Date</th>
        <th>Liquidation Item</th>
        <th>Budget Amount</th>
        <th>Actual Amount</th>
        <th>Input Tax Type</th>
        <th>Input Tax</th>
        <th>Supplier</th>
        <th>Reference No.</th>
        <th>Item Purpose</th>
        <th>Attachment</th>
        <th>Alternative Reference Doc Link</th>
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
          <td>{{ $row->code }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $status }}</td>
          <td>{{ $row->budget_amt  }}</td>
          <td>{{ $row->actual_amt ? $row->actual_amt : '-' }}</td>
          <td>{{ $row->requestor }}</td>
          @if ($project)
            <td>{{ $row->project->name ?? '-' }}</td>
          @endif
          <td>{{ $row->purpose ?? '-' }}</td>
          <td>{{ $row->request_date ? date('m/d/Y', strtotime($row->request_date)) : '-' }}</td>
          <td>{{ $row->variance ?? '-' }}</td>
          <td>{{ $row->variance_value ?? '-' }}</td>
          <td>{{ $row->paymentRequest ? $row->paymentRequest->code : '-' }}</td>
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
          <td>{{ $row->creator?->full_name }}</td>
          <td>{{ $row->created_at ? date('m/d/Y H:i A', strtotime($lq->created_at)) : '-' }}</td>
          <td>{{ $lq->code ?? '-' }}</td>
          <td>{{ $lq->date ? date('m/d/Y', strtotime($lq->date)) : '-' }}</td>
          <td>{{ $lq->budget_item ?? '-' }}</td>
          <td>{{ $lq->budget_amt ?? '-' }}</td>
          <td>{{ $lq->actual_amt ? $lq->actual_amt : '-' }}</td>
          <td>{{ $lq->input_tax_type ? inputTaxType($lq->input_tax_type) : '-' }}</td>
          <td>{{ $lq->input_tax ?? '-' }}</td>
          <td>{{ $lq->supplier ?? '-' }}</td>
          <td>{{ $lq->ref_no ?? '-' }}</td>
          <td>{{ $lq->purpose ?? '-' }}</td>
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
        </tr>
      @empty
        <tr>
          <td>{{ $row->code }}</td>
          <td>{{ $row->organization->name }}</td>
          <td>{{ $status }}</td>
          <td>{{ $row->budget_amt  }}</td>
          <td>{{ $row->actual_amt ? $row->actual_amt : '-' }}</td>
          <td>{{ $row->requestor }}</td>
          @if ($project)
            <td>{{ $row->project->name ?? '-' }}</td>
          @endif
          <td>{{ $row->purpose ?? '-' }}</td>
          <td>{{ $row->request_date ? date('m/d/Y', strtotime($row->request_date)) : '-' }}</td>
          <td>{{ $row->variance ?? '-' }}</td>
          <td>{{ $row->variance_value ?? '-' }}</td>
          <td>{{ $row->paymentRequest ? $row->paymentRequest->code : '-' }}</td>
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
          <td>{{ $row->creator?->full_name }}</td>
          <td>{{ $row->created_at ? date('m/d/Y H:i A', strtotime($row->created_at)) : '-' }}</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      @endforelse
      
    @endforeach
    <tr>
      <td colspan="3">Total Budget Amount</td>
      <td><b>{{ $rows->sum('budget_amt') }}</b></td>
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