<table>
  <thead>
    <tr>
        <th>INVID</th>
        <th>Reference Code</th>
        <th>Organization</th>
        <th>Due Date</th>
        <th>Collection Date</th>
        <th>Payment Status</th>
        <th>Mode Of Payment</th>
        <th>Reference No.</th>
        <th>Amount Paid</th>
        <th>Remarks</th>
        <th>File Name</th>
        <th>Proof of Payment File Link</th>
        <th>Other Notes</th>
        <th>Recorded Date</th>
        <th>Recorded By</th>
    </tr>
  </thead>
  <tbody>
    @foreach($rows as $row)
      @foreach($row->histories as $history)
      @php
        $forhistoryDate = \Carbon\Carbon::parse($history->date);
      @endphp
        @forelse ($history->attachments as $attachment)
          <tr>
            {{-- INVID --}}
            <td>{{ $row->code }}</td>
            {{-- Reference Code --}}
            <td>{{ $row->code_optional ?? '-' }}</td>
            {{-- Organization --}}
            <td>{{ $row->organization->name }}</td>
            {{-- Due Date --}}
            <td>{{ date('m/d/Y', strtotime($row->due_date)) }}</td>
            {{-- Collection Date --}}
            <td>{{ date('m/d/Y', strtotime($history->date)) }}</td>
            {{-- Payment Status --}}
            <td>
              @if ($forhistoryDate->lt($row->due_date))
                <!-- Early Payment -->
                Early Payment
              @elseif ($forhistoryDate->eq($row->due_date))
                <!-- On-Time Payment -->
                On-Time Payment
              @else
                <!-- Late Payment -->
                Overdue
              @endif
            </td>
            {{-- Mode Of Payment --}}
            <td>{{ $history->type ? parseCollectibleType($history->type) : ''}}</td>
            {{-- Reference No. --}}
            <td>{{ $history->reference }}</td>
            {{-- Amount Paid --}}
            <td>{{ $history->pivot->amount }}</td>
            {{-- Remarks --}}
            <td>{{ $history->remarks }}</td>
            {{-- File Name --}}
            <td>
              {{ $attachment !== null ? $attachment->name : '' }}
            </td>
            {{-- Proof of Payment File --}}
            <td>
              {{ $attachment !== null ? route('public.media-files.retrieve', $attachment->uuid) : '' }}
            </td>
            {{-- Other Notes --}}
            <td>{{ $history->other_notes }}</td>
            {{-- Recorded Date --}}
            <td>{{ date('m/d/Y', strtotime($history->created_at)) }}</td>
            {{-- Recorded By --}}
            <td>{{ $history->creator->full_name ?? 'System Account' }}</td>
          </tr>
        @empty
          <tr>
            {{-- INVID --}}
            <td>{{ $row->code }}</td>
            {{-- Reference Code --}}
            <td>{{ $row->code_optional ?? '-' }}</td>
            {{-- Organization --}}
            <td>{{ $row->organization->name }}</td>
            {{-- Due Date --}}
            <td>{{ date('m/d/Y', strtotime($row->due_date)) }}</td>
            {{-- Collection Date --}}
            <td>{{ date('m/d/Y', strtotime($history->date)) }}</td>
            {{-- Payment Status --}}
            <td>
              @if ($forhistoryDate->lt($row->due_date))
                <!-- Early Payment -->
                Early Payment
              @elseif ($forhistoryDate->eq($row->due_date))
                <!-- On-Time Payment -->
                On-Time Payment
              @else
                <!-- Late Payment -->
                Overdue
              @endif
            </td>
            {{-- Mode Of Payment --}}
            <td>{{ $history->type ? parseCollectibleType($history->type) : ''}}</td>
            {{-- Reference No. --}}
            <td>{{ $history->reference }}</td>
            {{-- Amount Paid --}}
            <td>{{ $history->pivot->amount }}</td>
            {{-- Remarks --}}
            <td>{{ $history->remarks }}</td>
            {{-- File Name --}}
            <td></td>
            {{-- Proof of Payment File --}}
            <td></td>
            {{-- Other Notes --}}
            <td>{{ $history->other_notes }}</td>
            {{-- Recorded Date --}}
            <td>{{ date('m/d/Y', strtotime($history->created_at)) }}</td>
            {{-- Recorded By --}}
            <td>{{ $history->creator->full_name ?? 'System Account' }}</td>
          </tr>
        @endforelse
      @endforeach
    @endforeach
    <tr>
      <td colspan="7">Total Amount Collected</td>
      @php
        $totalAmount = $rows->flatMap(function ($invoice) {
            return $invoice->histories->pluck('pivot.amount');
        })->sum();
      @endphp
      <td>{{ $totalAmount }}</td>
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