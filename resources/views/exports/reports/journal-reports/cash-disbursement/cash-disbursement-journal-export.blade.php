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
      <th>VAT Sales</th>
      <th>VAT Zero-Rated</th>
      <th>VAT Exempt</th>
      <th>Non VAT</th>
      <th>VAT</th>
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
      <!-- VAT Sales -->
      <td>{{ (float) ($doc?->vatable ?? 0) == 0 ? '' : (float) ($doc?->vatable ?? 0) }}</td>
      <!-- VAT Zero-Rated -->
      <td>{{ (float) ($doc?->vatz ?? 0) == 0 ? '' : (float) ($doc?->vatz ?? 0) }}</td>
      <!-- VAT Exempt -->
      <td>{{ (float) ($doc?->vatx ?? 0) == 0 ? '' : (float) ($doc?->vatx ?? 0) }}</td>
      <!-- Non VAT -->
      <td>{{ (float) ($doc?->non_vat ?? 0) == 0 ? '' : (float) ($doc?->non_vat ?? 0) }}</td>
      <!-- VAT -->
      <td>{{ (float) ($doc?->vat ?? 0) }}</td>
      <!-- Total Sales -->
      <td>{{ (float) ($doc?->vatable ?? 0) + (float) ($doc?->vatz ?? 0) + (float) ($doc?->vatx ?? 0) + (float) ($doc?->non_vat ?? 0) + (float) ($doc?->vat ?? 0) }}</td>
    </tr>
    @empty
    <tr>
      <td colspan="18">No journal entries found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
