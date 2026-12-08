<table>
  <thead>
    <tr>
      <th>Code</th>
      <th>Status</th>
      <th>Tax Date</th>
      <th>Name</th>
      <th>TIN</th>
      <th>Address</th>
      <th>Description</th>
      <th>VAT Category</th>
      <th>Deductibility</th>
      <th>Project Name</th>
      <th>GL Account</th>
      <th>Debit</th>
      <th>Credit</th>
      <th>Supporting Doc</th>
      <th>Posting Date</th>
      <th>Remarks</th>
      <th>VAT Qtr</th>
      <th>ITR Qtr</th>
      <th>EWT Qtr</th>
      <th>Receipt Date</th>
    </tr>
  </thead>
  <tbody>
    @forelse($journals as $journal)
      @forelse($journal->lines as $line)
        <tr>
          <td>{{ $journal->code }}</td>
          <td>{{ $journal->latestStatus->name ?? 'None' }}</td>
          <td>{{ $journal->tax_date ? \Carbon\Carbon::parse($journal->tax_date)->format('M d, Y') : '' }}</td>
          @php
            $party = $line->customer ?: $line->vendor;
            $partyAddr = optional(optional($party)->primaryAddress())->entry_display
              ?: optional(optional($party)->billingAddress())->entry_display
              ?: optional(optional(optional($party)->addresses)->first())->entry_display
              ?: '';
          @endphp
          <td>{{ optional($party)->entry ?? '' }}</td>
          <td>{{ optional($party)->tin ?? '' }}</td>
          <td>{{ $partyAddr }}</td>
          <td>{{ $journal->description }}</td>
          <td>{{ $journal->vat_category ? parseCollectibleType($journal->vat_category) : '' }}</td>
          <td>{{ $journal->deductibility ? parseCollectibleType($journal->deductibility) : '' }}</td>
          <td>{{ $journal->project?->name }}</td>
          <td>
            @if ($line->chartOfAccount)
              {{ $line->chartOfAccount->display_code ? $line->chartOfAccount->display_code . ' - ' : '' }}{{ $line->chartOfAccount->label_name }}
            @endif
          </td>
          <td>{{ $line->debit > 0 ? $line->debit : '' }}</td>
          <td>{{ $line->credit > 0 ? $line->credit : '' }}</td>
          <td>{{ $journal->supporting_document }}</td>
          <td>{{ $journal->journal_date ? $journal->journal_date->format('M d, Y') : '' }}</td>
          <td>{{ $journal->remarks }}</td>
          <td>{{ $journal->vat_quarter_filled ? strtoupper($journal->vat_quarter_filled) : '' }}</td>
          <td>{{ $journal->itr_quarter ? strtoupper($journal->itr_quarter) : '' }}</td>
          <td>{{ $journal->ewt_quarter ? strtoupper($journal->ewt_quarter) : '' }}</td>
          <td>{{ $journal->receipt_date ? \Carbon\Carbon::parse($journal->receipt_date)->format('M d, Y') : '' }}</td>
        </tr>
      @empty
        <tr>
          <td>{{ $journal->code }}</td>
          <td>{{ $journal->latestStatus->name ?? 'None' }}</td>
          <td>{{ $journal->tax_date ? \Carbon\Carbon::parse($journal->tax_date)->format('M d, Y') : '' }}</td>
          <td></td>
          <td></td>
          <td></td>
          <td>{{ $journal->description }}</td>
          <td>{{ $journal->vat_category ? parseCollectibleType($journal->vat_category) : '' }}</td>
          <td>{{ $journal->deductibility ? parseCollectibleType($journal->deductibility) : '' }}</td>
          <td>{{ $journal->project?->name }}</td>
          <td></td>
          <td></td>
          <td></td>
          <td>{{ $journal->supporting_document }}</td>
          <td>{{ $journal->journal_date ? $journal->journal_date->format('M d, Y') : '' }}</td>
          <td>{{ $journal->remarks }}</td>
          <td>{{ $journal->vat_quarter_filled ? strtoupper($journal->vat_quarter_filled) : '' }}</td>
          <td>{{ $journal->itr_quarter ? strtoupper($journal->itr_quarter) : '' }}</td>
          <td>{{ $journal->ewt_quarter ? strtoupper($journal->ewt_quarter) : '' }}</td>
          <td>{{ $journal->receipt_date ? \Carbon\Carbon::parse($journal->receipt_date)->format('M d, Y') : '' }}</td>
        </tr>
      @endforelse
    @empty
      <tr>
        <td colspan="20">No journal entries found.</td>
      </tr>
    @endforelse
  </tbody>
</table>
