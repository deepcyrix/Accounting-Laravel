<table>
  <thead>
    <tr>
      <th>Date</th>
      <th>JEID</th>
      <th>Source Document</th>
      <th>Description</th>
      <th>Debit</th>
      <th>Credit</th>
      <th>Running Balance</th>
    </tr>
  </thead>
  <tbody>
    @php
      $running = $openingBalance;
    @endphp
    <!-- This came from JournalEntryLine Model -->
    @forelse ($entries as $line)
      @if (isset($line->is_opening))
        <tr>
          <td>{{ $line->date }}</td>
          <td>Beginning Balance</td>
          <td>—</td>
          <td>{{ $line->description }}</td>

          <td>{{ $line->debit }}</td>
          <td>{{ $line->credit }}</td>

          <td>{{ $running }}</td>
        </tr>
        @continue
      @endif

      @php
        $running += ($line->debit - $line->credit);
      @endphp
      <!-- Handle Auto-Generated Retained Earnings Entries -->
      @if (isset($line->is_auto_generated) && $line->is_auto_generated)
        <tr>
          <!-- Date -->
          <td>
            <span>{{ $line->date }}</span>
          </td>
          <!-- JEID -->
          <td>
            <span>Auto-Generated</span>
          </td>
          <!-- Source Document -->
          <td>
            <span>{{ $line->source ?? 'End of Period' }}</span>
          </td>
          <!-- Description -->
          <td>
            <strong>{{ $line->description }}</strong>
            <br><small>Reference: {{ $line->reference ?? 'N/A' }}</small>
          </td>
          <!-- Debit -->
          <td>
            {{ $line->debit }}
          </td>
          <!-- Credit -->
          <td>
            {{ $line->credit }}
          </td>
          <!-- Running Balance -->
          <td>
            <strong>{{ $running }}</strong>
          </td>
        </tr>
      @else
        <!-- Regular Journal Entry -->
        <tr>
          <!-- Date -->
          <td>
            {{ date('M d Y', strtotime($line->journalEntry->journal_date)) }}
          </td>
          <!-- JEID -->
          <td>
            {{ $line->journalEntry->code }}
          </td>
          <!-- Source Document -->
          <td>
            {{ $line->journalEntry->journable->code }}
          </td>
          <!-- Description -->
          <td>
            {!! nl2br($line->journalEntry->description) !!}
          </td>
          <!-- Debit -->
          <td>
            {{ $line->debit }}
          </td>
          <!-- Credit -->
          <td>
            {{ $line->credit }}
          </td>
          <!-- Running Balance -->
          <td>
            <strong>{{ $running }}</strong>
          </td>
        </tr>
      @endif
    @empty
      <tr>
        <td colspan="10">
          No Entries Found
        </td>
      </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="4">Totals</td>
      <!-- Debit -->
      <td>
        @php
          $openingDebit = $openingBalance > 0 ? $openingBalance : 0;
          $periodDebit = $entries->where('is_opening', false)->sum('debit');
          $totalDebit = $openingDebit + $periodDebit;
        @endphp
        {{ $totalDebit }}
      </td>
      <!-- Credit -->
      <td>
        @php
          $openingCredit = $openingBalance < 0 ? abs($openingBalance) : 0;
          $periodCredit = $entries->where('is_opening', false)->sum('credit');
          $totalCredit = $openingCredit + $periodCredit;
        @endphp
        {{ $totalCredit }}
      </td>
      <!-- Balance -->
      <td>
        {{ $running }}
      </td>
    </tr>
  </tfoot>
</table>