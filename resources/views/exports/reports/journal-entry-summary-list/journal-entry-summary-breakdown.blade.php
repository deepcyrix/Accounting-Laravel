<table>
  <thead>
    <tr>
      <th>Code / Reference</th>       <!-- A -->
      <th>Date</th>                   <!-- B -->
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
      @foreach($parentColumns as $rootName)
        <th>{{ $rootName }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @forelse($journals as $journal)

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
              {{ $line->chartOfAccount->code }}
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
          <!-- Category Level Columns (all empty) -->
          @foreach($parentColumns as $rootId => $rootName)
            <td>{{ $journal->categoryColumns[$rootId] ?? '-' }}</td>
          @endforeach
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
