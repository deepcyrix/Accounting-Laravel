<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table table-hover align-middle text-nowrap">
      <thead>
        <tr>
          <th class="dtheader">Posting Date</th>
          <th class="dtheader">JEID</th>
          <th class="dtheader">Source Document</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">Description</th>
          <th class="dtheader">Debit Amount</th>
          <th class="dtheader">Credit Amount</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Government Number</th>
          <th class="dtheader">TIN</th>
          <th class="dtheader">Address</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">Collection Collected Amount</th>
        </tr>
      </thead>
      <tbody>
        @forelse($journals as $journal)
        <tr>
          <!-- Posting Date -->
          <td>
            <span>{{ $journal->journal_date->format('F d, Y') }}</span>
          </td>
          <!-- JEID -->
          <td>
            <a href="{{ $journal->route_jeid_link }}" target="_blank">
              {{ $journal->code }}
            </a>
          </td>
          <!-- Source Document -->
          <td>
            @if ($journal->journable)
              <a href="{{ $journal->journable->route_link }}" target="_blank">
                {{ $journal->journable->code ?? 'N/A' }}
              </a>
            @else
              <span class="text-muted">-</span>
            @endif
          </td>
          <!-- Project -->
          <td>{{ $journal->project?->name }}</td>
          <!-- Description -->
          <td class="text-wrap" style="min-width: 250px; max-width: 300px;">
            <span>{!! nl2br($journal->description) !!}</span>
          </td>
          <!-- Debit Amount -->
          <td class="text-center">
            <span class="font-semibold">{{ number_format($journal->debit_amount, 2) }}</span>
          </td>
          <!-- Credit Amount -->
          <td class="text-center">
            <span class="font-semibold">{{ number_format($journal->credit_amount, 2) }}</span>
          </td>
          <!-- Status -->
          <td>
            @switch($journal->latestStatus->name)
              @case('Draft')
                <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('For Review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('For Posting')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Posting</span>
                @break
              @case('Posted')
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Posted</span>
                @break
              @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          @php
            $receipt = $journal->journable instanceof \App\Models\Inflows\AcknowledgementReceipt
              ? $journal->journable
              : null;
            $otherInflow = $journal->journable instanceof \App\Models\Inflows\OtherInflow
              ? $journal->journable
              : null;
            $invoices = $receipt?->histories
              ->flatMap(fn ($history) => $history->invoice)
              ->unique('id') ?? collect();
            $invoiceTins = $invoices->map(fn ($invoice) => $invoice->customer?->tin)
              ->filter()
              ->unique()
              ->implode('; ');
            $tin = $invoiceTins ?: ($receipt?->customer?->tin ?? $otherInflow?->customer?->tin ?? '-');
            $invoiceAddresses = $invoices->map(fn ($invoice) => $invoice->address?->entry_display)
              ->filter()
              ->unique()
              ->implode('; ');
            $customerAddress = ($receipt?->customer ?? $otherInflow?->customer)?->addresses
              ->firstWhere('type', 'primary')
              ?->entry_display;
            $address = $invoiceAddresses ?: ($otherInflow?->address?->entry_display ?? $customerAddress ?? '-');
            $invoiceRemarks = $invoices
              ->map(fn ($invoice) => $invoice->remarks ?? $invoice->public_notes)
              ->filter()
              ->unique()
              ->implode('; ');
            $collectionRemarks = $receipt?->histories
              ->pluck('remarks')
              ->filter()
              ->unique()
              ->implode('; ');
            $remarks = $journal->remarks ?: $invoiceRemarks ?: $collectionRemarks ?: $otherInflow?->notes ?: '-';
            $collectedAmount = $receipt?->amount;
          @endphp
          <!-- Government Number -->
          <td>{{ $journal->government_number ?? '-' }}</td>
          <!-- TIN -->
          <td>{{ $tin }}</td>
          <!-- Address -->
          <td>{{ $address }}</td>
          <!-- Remarks -->
          <td>{{ $remarks }}</td>
          <!-- Collection Collected Amount -->
          <td class="text-end">{{ $collectedAmount !== null ? number_format($collectedAmount, 2) : '-' }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center text-muted py-4">
            <i class="ti ti-inbox icon me-2"></i> No journal entries found.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-3 px-2">
      {!! $journals->appends(request()->input())->render() !!}
    </div>

  </div>
</div>
