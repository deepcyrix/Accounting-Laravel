<table>
  <thead>
    <tr>
      <th>Code / Reference</th>       <!-- A -->
      <th>Posting Date</th>           <!-- B -->
      <th>Project</th>                <!-- C -->
      <th>Description</th>            <!-- D -->
      <th>Account Code</th>           <!-- E -->
      <th>Account Name</th>           <!-- F -->
      <th>Name</th>                    <!-- G -->
      <th>TIN</th>                     <!-- H -->
      <th>Address</th>                 <!-- I -->
      <th>Debit Amount</th>           <!-- I -->
      <th>Credit Amount</th>          <!-- J -->
      <th>Status</th>                 <!-- K -->
      <th>Source Module</th>          <!-- L -->
      <th>VAT Category</th>           <!-- M -->
      <th>Deductibility</th>          <!-- N -->
      <th>Transaction Month</th>      <!-- O -->
      <th>Tax Month</th>              <!-- P -->
      <th>VAT Quarter Filed</th>      <!-- Q -->
      <th>ITR Quarter</th>            <!-- R -->
      <th>EWT Quarter</th>            <!-- S -->
      <th>Bank Recon ID</th>          <!-- T -->
      @foreach($parentColumns as $rootName)
        <th>{{ $rootName }}</th>
      @endforeach
      <th>Source Link</th>
      <th>Supporting Documents [docs]</th>
      <th>Supporting Documents [links]</th>
    </tr>
  </thead>
  <tbody>
    @forelse($journals as $journal)
      @php
        $model = $journal->journable ?? null;
      @endphp
      @forelse($journal->lines as $line)
        <tr>
          <td>{{ $journal->code }}</td>
          <td>{{ $journal->journal_date ? $journal->journal_date->format('M d, Y') : '' }}</td>
          <td>{{ $journal->project?->name }}</td>
          <td>{{ $journal->description }}</td>
          <td>
            @if ($line->chartOfAccount)
              {{ $line->chartOfAccount->display_code }}
            @else
              -
            @endif
          </td>
          <td>
            @if ($line->chartOfAccount)
              @if ($line->chartOfAccount->trashed())
                {{ $line->chartOfAccount->label_name }} (Deleted)
              @else
                {{ $line->chartOfAccount->label_name }}
              @endif
            @else
              -
            @endif
          </td>
          <!-- Counterparty -->
          @php
            $party = $line->customer ?: $line->vendor;
            $partyAddr = optional(optional($party)->primaryAddress())->entry_display
              ?: optional(optional($party)->billingAddress())->entry_display
              ?: optional(optional(optional($party)->addresses)->first())->entry_display
              ?: '-';
          @endphp
          <td>{{ optional($party)->entry ?? '-' }}</td>
          <td>{{ optional($party)->tin ?: '-' }}</td>
          <td>{{ $partyAddr }}</td>
          <!-- Debit Amount -->
          <td>
            @if ($line->debit > 0)
              {{ $line->debit }}
            @else
              -
            @endif
          </td>
          <!-- Credit Amount -->
          <td>
            @if ($line->credit > 0)
              {{ $line->credit }}
            @else
              -
            @endif
          </td>
          <!-- Status[REPEAT] -->
          <td>
            @if ($journal->latestStatus)
              @switch($journal->latestStatus->name)
                @case('Draft')
                  Draft
                  @break
                @case('For Review')
                  For Review
                  @break
                @case('For Posting')
                  For Posting
                  @break
                @case('Posted')
                  Posted
                  @break
                @default
                  {{ $journal->latestStatus->name }}
              @endswitch
            @else
              No Status
            @endif
          </td>
          <!-- Source Module[REPEAT] -->
          <td>
            @if ($journal->journable)
              {{ $journal->document_type }}
            @else
              Manual Journal
            @endif
          </td>
          <!-- VAT Category -->
          <td>{{ parseCollectibleType($journal?->vat_category ?? '') }}</td>
          <td>{{ parseCollectibleType($journal?->deductibility ?? '') }}</td>
          <td>{{ $journal->journal_date ? $journal->journal_date->format('m') . '_' . $journal->journal_date->format('M') : '-' }}</td>
          <td>{{ $journal->tax_date ? \Carbon\Carbon::parse($journal->tax_date)->format('m') . '_' . \Carbon\Carbon::parse($journal->tax_date)->format('M') : '-' }}</td>
          <td>{{ $journal->vat_quarter_filed ? strtoupper($journal->vat_quarter_filed) : '-' }}</td>
          <td>{{ $journal->itr_quarter ? strtoupper($journal->itr_quarter) : '-' }}</td>
          <td>{{ $journal->ewt_quarter ? strtoupper($journal->ewt_quarter) : '-' }}</td>
          <td>{{ method_exists($journal, 'bankRecons') ? ($journal->bankRecons->pluck('code')->implode(', ') ?: '—') : '—' }}</td>
          @foreach($parentColumns as $rootId => $rootName)
            <td>{{ $journal->categoryColumns[$rootId] ?? '-' }}</td>
          @endforeach
          <!-- Source Link -->
          <td>
            @if ($model)
              {{ $model->route_link }}
            @else
              -
            @endif
          </td>
          <!-- Supporting Documents [docs] -->
          <td>
            {!! collect($journal->supporting_document_docs)->map(fn ($url) => e($url))->implode('<br>') ?: '-' !!}
          </td>
          <!-- Supporting Documents [links] -->
          <td>
            {!! collect($journal->supporting_document_links)->map(fn ($url) => e($url))->implode('<br>') ?: '-' !!}
          </td>
        </tr>
      @empty
        <tr>
          <td>{{ $journal->code }}</td>
          <td>{{ $journal->journal_date ? $journal->journal_date->format('M d, Y') : '' }}</td>
          <td>{{ $journal->project?->name }}</td>
          <td>{{ $journal->description }}</td>
          <td>-</td>
          <td>-</td>
          <td>-</td>
          <td>-</td>
          <td>-</td>
          <td>-</td>
          <td>-</td>
          <td>{{ $journal->latestStatus?->name ?? 'No Status' }}</td>
          <td>{{ $journal->journable ? $journal->document_type : 'Manual Journal' }}</td>
          <td>{{ parseCollectibleType($journal?->vat_category ?? '') }}</td>
          <td>{{ parseCollectibleType($journal?->deductibility ?? '') }}</td>
          <td>{{ $journal->journal_date ? $journal->journal_date->format('m') . '_' . $journal->journal_date->format('M') : '-' }}</td>
          <td>{{ $journal->tax_date ? \Carbon\Carbon::parse($journal->tax_date)->format('m') . '_' . \Carbon\Carbon::parse($journal->tax_date)->format('M') : '-' }}</td>
          <td>{{ $journal->vat_quarter_filed ? strtoupper($journal->vat_quarter_filed) : '-' }}</td>
          <td>{{ $journal->itr_quarter ? strtoupper($journal->itr_quarter) : '-' }}</td>
          <td>{{ $journal->ewt_quarter ? strtoupper($journal->ewt_quarter) : '-' }}</td>
          <td>{{ method_exists($journal, 'bankRecons') ? ($journal->bankRecons->pluck('code')->implode(', ') ?: '—') : '—' }}</td>
          @foreach($parentColumns as $rootId => $rootName)
            <td>{{ $journal->categoryColumns[$rootId] ?? '-' }}</td>
          @endforeach
          <td>{{ $model?->route_link ?? '-' }}</td>
          <td>{!! collect($journal->supporting_document_docs)->map(fn ($url) => e($url))->implode('<br>') ?: '-' !!}</td>
          <td>{!! collect($journal->supporting_document_links)->map(fn ($url) => e($url))->implode('<br>') ?: '-' !!}</td>
        </tr>
      @endforelse
    @empty
      <tr>
        <td colspan="{{ 24 + count($parentColumns) }}">No journal entries found.</td>
      </tr>
    @endforelse
  </tbody>
</table>
