<table>
  <thead>
    <tr>
      <th>                    <!-- A -->
        Code / Reference 
      </th>
      <th>Date</th>            <!-- B -->
      <th>Description</th>     <!-- C -->
      <th>Debit Amount</th>    <!-- D -->
      <th>Credit Amount</th>   <!-- E -->
      <th>Status</th>          <!-- F -->
      <th>Source Module</th>   <!-- G -->
    </tr>
  </thead>
  <tbody>
    @forelse($journals as $journal)
      <tr>

        <!-- Code / Reference -->
        <td>
          {{ $journal->code }}
        </td>

        <!-- Date -->
        <td>
          {{ $journal->journal_date->format('M d, Y') }}
        </td>

        <!-- Description -->
        <td>
          {{ $journal->description }}
        </td>
        <!-- Total Debit -->
        <td>
          {{ $journal->debit_amount }}
        </td>
        <!-- Total Credit -->
        <td>
          {{ $journal->credit_amount }}
        </td>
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
    @empty
      <tr>
        <td colspan="7">
          <span>No journal entries found.</span>
        </td>
      </tr>
    @endforelse
  </tbody>
</table>

