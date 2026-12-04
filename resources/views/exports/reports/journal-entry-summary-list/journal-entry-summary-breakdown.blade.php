<table>
  <thead>
    <tr>
      <th>Code / Reference</th>       <!-- A -->
      <th>Posting Date</th>           <!-- B -->
      <th>Project</th>                <!-- C -->
      <th>Description</th>            <!-- D -->
      <th>Account Code</th>           <!-- E -->
      <th>Account Name</th>           <!-- F -->
      <th>Customer</th>               <!-- G -->
      <th>Vendor</th>                 <!-- H -->
      <th>Debit Amount</th>           <!-- I -->
      <th>Credit Amount</th>          <!-- J -->
      <th>Status</th>                 <!-- K -->
      <th>Source Module</th>          <!-- L -->
      <th>Supporting Document</th>    <!-- M -->
      <th>VAT Category</th>           <!-- N -->
      <th>Deductibility</th>          <!-- O -->
      <th>Transaction Month</th>      <!-- P -->
      <th>Tax Month</th>              <!-- Q -->
      <th>VAT Quarter Filed</th>      <!-- R -->
      <th>ITR Quarter</th>            <!-- S -->
      <th>EWT Quarter</th>            <!-- T -->
      <th>Bank Recon ID</th>          <!-- U -->
      @foreach($parentColumns as $rootName)
        <th>{{ $rootName }}</th>
      @endforeach
      <th>Source Link</th>            <!-- P -->
    </tr>
  </thead>
  <tbody>
    @forelse($journals as $journal)

      @php
        $model = null;
        if ($journal->journable) {
          $model = $journal->journable;
        }
      @endphp
      <!-- Journal Entry Line Items -->
      @forelse($journal->lines as $line)
        <!-- No category hierarchies for line item -->
        <tr>
          <!-- Code -->
          <td>{{ $journal->code }}</td>
          <!-- Date[REPEAT] -->
          <td>{{ $journal->journal_date->format('M d, Y') }}</td>
          <!-- Project[REPEAT] -->
          <td>{{ $journal->project?->name }}</td>
          <!-- Description[REPEAT] -->
          <td>{{ $journal->description }}</td>
          <!-- Account Code -->
          <td>
            @if ($line->chartOfAccount)
              {{ $line->chartOfAccount->display_code }}
            @else
              -
            @endif
          </td>
          <!-- Account Name -->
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
          <!-- Customer / Vendor -->
          <td>
            @if ($line->customer)
              {{ $line->customer->entry }}
            @else
              -
            @endif
          </td>
          <!-- Vendor -->
          <td>
            @if ($line->vendor)
              {{ $line->vendor->entry }}
            @else
              -
            @endif
          </td>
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
          <!-- Supporting Document -->
          <td>{{ $journal->supporting_document }}</td>
          <!-- VAT Category -->
          <td>{{ parseCollectibleType($journal?->vat_category ?? '') }}</td>
          <!-- Deductibility -->
          <td>{{ parseCollectibleType($journal?->deductibility ?? '') }}</td>
          <!-- Transaction Month -->
          <td>
            @if ($journal->journal_date)
              {{ $journal->journal_date->format('m') }}_{{ $journal->journal_date->format('M') }}
            @else
              -
            @endif
          </td>
          <!-- Tax Month -->
          <td>
            @if ($journal->tax_date)
              {{ \Carbon\Carbon::parse($journal->tax_date)->format('m') }}_{{ \Carbon\Carbon::parse($journal->tax_date)->format('M') }}
            @else
              -
            @endif
          </td>
          <!-- VAT Quarter Filed -->
          <td>{{ ucfirst($journal->vat_quarter_filed ?? '-') }}</td>
          <!-- ITR Quarter -->
          <td>{{ ucfirst($journal->itr_quarter ?? '-') }}</td>
          <!-- EWT Quarter -->
          <td>{{ ucfirst($journal->ewt_quarter ?? '-') }}</td>
          <!-- Bank Recon ID -->
          <td>
            @if($journal->bank_recons->isNotEmpty())
              {{ $journal->bank_recons->pluck('code')->implode(', ') }}
            @else
              —
            @endif
          </td>
          <!-- Category Level Columns (all empty) -->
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
        </tr>
      @empty
        <tr>
          <td colspan="{{ 12 + $maxCategoryDepth + 1 }}">
            <em>No line items</em>
          </td>
        </tr>
      @endforelse

    @empty
      <tr>
        <td colspan="{{ 12 + $maxCategoryDepth + 1 }}">
          <span>No journal entries found.</span>
        </td>
      </tr>
    @endforelse
  </tbody>
</table>
