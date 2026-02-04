<table>
  <thead>
    <tr>
        <th>PCVID</th>
        <th>Organization</th>
        <th>Status</th>
        <th>Date</th>
        <th>PRID</th>
        <th>Payee</th>
        <th>Payor</th>
        <th>Total Amount</th>
        <th>PCV Item Name</th>
        <th>PCV Item Amount</th>
        <th>PCV Item Attachment</th>
        <th>PCV Doc Link</th>
        <th>Approved By</th>
        <th>Approved On</th>
        <th>Approval ID</th>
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
          <td>{{ $row->organization->name }}</td>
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
          <td>{{ $row->paymentRequest ? $row->paymentRequest->code : null }}</td>
          <td>{{ $row->payee?->entry }}</td>
          <td>{{ $row->payor }}</td>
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
            @if ($cvi->attachments()->first()->uuid)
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