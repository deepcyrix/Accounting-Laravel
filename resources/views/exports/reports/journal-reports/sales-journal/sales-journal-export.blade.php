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
      <th>VAT Sales</th>
      <th>VAT Zero-Rated</th>
      <th>VAT Exempt</th>
      <th>Non-VAT</th>
      <th>VAT</th>
      <th>Total Sales</th>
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
        $invoice = $journal->journable instanceof \App\Models\Inflows\Invoice
          ? $journal->journable
          : null;
        $nonVatSales = $invoice?->invoiceItems
          ->where('vat_type', 'NVS')
          ->sum('subtotal') ?? 0;
      @endphp
      <td>{{ $journal->government_number ?? '-' }}</td>
      <td>{{ $invoice?->customer?->tin ?? '-' }}</td>
      <td>{{ $journal->journable?->customer?->addresses?->firstWhere('type', 'primary')?->entry_display ?? '-' }}</td>
      <td>{{ $journal->remarks ?? $invoice?->remarks ?? $invoice?->public_notes ?? '-' }}</td>
      <td>{{ (float) ($invoice?->vatable ?? 0) == 0 ? '' : ($invoice?->vatable ?? 0) }}</td>
      <td>{{ (float) ($invoice?->vatz ?? 0) == 0 ? '' : ($invoice?->vatz ?? 0) }}</td>
      <td>{{ (float) ($invoice?->vatx ?? 0) == 0 ? '' : ($invoice?->vatx ?? 0) }}</td>
      <td>{{ (float) $nonVatSales == 0 ? '' : $nonVatSales }}</td>
      <td>{{ $invoice?->vat ?? 0 }}</td>
      <td>{{ ($invoice?->vatable ?? 0) + ($invoice?->vatz ?? 0) + ($invoice?->vatx ?? 0) + $nonVatSales + ($invoice?->vat ?? 0) }}</td>
    </tr>
    @empty
    <tr>
      <td colspan="18">No journal entries found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
