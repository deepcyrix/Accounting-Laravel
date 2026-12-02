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
      <th>Reference Number</th>
      <th>Expense Type</th>
      <th>SI/OR Number</th>
      <th>Receipt Date</th>
      <th>Total Sales</th>
    </tr>
  </thead>
  <tbody>
    @forelse($journals as $journal)
    @php
      $doc = $journal->journable;
      $referenceNumber = $doc?->reference_number ?? $doc?->ref_no ?? $doc?->code_optional ?? '-';
      $siOrNumber = $doc?->si_or_number ?? $doc?->si_number ?? $doc?->or_number ?? $journal->si_or_number ?? '-';
      $receiptDate = $journal->receipt_date ?? $doc?->invoice_date;
    @endphp
    <tr>
      <!-- Posting Date -->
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
      <!-- Reference Number -->
      <td>{{ $referenceNumber ?: '-' }}</td>
      <!-- Expense Type -->
      <td>{{ $journal->expense_type ?? '-' }}</td>
      <!-- SI/OR Number -->
      <td>{{ $siOrNumber ?: '-' }}</td>
      <!-- Receipt Date -->
      <td>{{ $receiptDate ? \Carbon\Carbon::parse($receiptDate)->format('F d, Y') : '-' }}</td>
      <!-- Total Sales -->
      <td>{{ (float) ($doc?->subtotal_sales ?? $doc?->total_vat_ex ?? $doc?->total_amt ?? 0) }}</td>
    </tr>
    @empty
    <tr>
      <td colspan="13">No journal entries found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
