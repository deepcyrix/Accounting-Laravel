<table>
  <thead>
    <tr>
      <th>Posting Date</th>
      <th>JEID</th>
      <th>Source Document</th>
      <th>Project</th>
      <th>Description</th>
      <th>Debit Amount</th>
      <th>Credit Amount</th>
      <th>Status</th>
      <th>Government Number</th>
      <th>TIN</th>
      <th>Address</th>
      <th>Remarks</th>
      <th>Collection Collected Amount</th>
    </tr>
  </thead>
  <tbody>
    @forelse($journals as $journal)
    <tr>
      <!-- Date -->
      <td>{{ $journal->journal_date->format('F d, Y') }}</td>
      <!-- JEID -->
      <td>{{ $journal->code }}</td>
      <!-- Source Document -->
      <td>
        @if ($journal->journable)
          {{ $journal->journable->code ?? 'N/A' }}
        @else
          -
        @endif
      </td>
      <!-- Project -->
      <td>{{ $journal->project?->name }}</td>
      <!-- Description -->
      <td>{{ $journal->description }}</td>
      <!-- Debit Amount -->
      <td>{{ $journal->debit_amount }}</td>
      <!-- Credit Amount -->
      <td>{{ $journal->credit_amount }}</td>
      <!-- Status -->
      <td>{{ $journal->latestStatus->name ?? 'None' }}</td>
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
      <td>{{ $journal->government_number ?? '-' }}</td>
      <td>{{ $tin }}</td>
      <td>{{ $address }}</td>
      <td>{{ $remarks }}</td>
      <td>{{ $collectedAmount ?? '-' }}</td>
    </tr>
    @empty
    <tr>
      <td colspan="13">No journal entries found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
