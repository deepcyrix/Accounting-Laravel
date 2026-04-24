<table>
  <thead>
    <tr>
      <th>Code / Reference</th>       <!-- A -->
      <th>Date</th>                   <!-- B -->
      <th>Project</th>                <!-- C -->
      <th>Description</th>            <!-- D -->
      <th>Account Code</th>           <!-- E -->
      <th>Account Name</th>           <!-- F -->
      <th>Customer / Vendor</th>      <!-- G -->
      <th>Debit Amount</th>           <!-- H -->
      <th>Credit Amount</th>          <!-- I -->
      <th>Status</th>                 <!-- J -->
      <th>Source Module</th>          <!-- K -->
    </tr>
  </thead>
  <tbody>
    @forelse($journals as $journal)

      <!-- Journal Entry Summary Row -->
      <tr style="font-weight: bold; background-color: #f5f5f5;">
        <!-- Code -->
        <td>{{ $journal->code }}</td>
        <!-- Date -->
        <td>{{ $journal->journal_date->format('M d, Y') }}</td>
        <!-- Project -->
        <td>{{ $journal->project?->name }}</td>
        <!-- Description -->
        <td>{{ $journal->description }}</td>
        <!-- Account Code[BLANK] -->
        <td></td>
        <!-- Account Name[BLANK] -->
        <td></td>
        <!-- Customer / Vendor[BLANK] -->
        <td></td>
        <!-- Debit Amount -->
        <td>{{ $journal->debit_amount }}</td>
        <!-- Credit Amount -->
        <td>{{ $journal->credit_amount }}</td>
        <!-- Status -->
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
        <!-- Source Module -->
        <td>
          @if ($journal->journable)
            {{ $journal->document_type }}
          @else
            Manual Journal
          @endif
        </td>
      </tr>

      <!-- Journal Entry Line Items -->
      @forelse($journal->lines as $line)
        <tr>
          <!-- Code -->
          <td>{{ $journal->code }}</td>
          <!-- Date[BLANK] -->
          <td></td>
          <!-- Description[BLANK] -->
          <td></td>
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
            @elseif ($line->vendor)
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
          <!-- Status[BLANK] --> 
          <td></td>
          <!-- Source Module[BLANK] -->
          <td></td>
        </tr>
      @empty
        <tr>
          <td colspan="10">
            <em>No line items</em>
          </td>
        </tr>
      @endforelse

      <!-- Spacing row between journals -->
      <tr>
        <td colspan="10"></td>
      </tr>

    @empty
      <tr>
        <td colspan="10">
          <span>No journal entries found.</span>
        </td>
      </tr>
    @endforelse
  </tbody>
</table>
