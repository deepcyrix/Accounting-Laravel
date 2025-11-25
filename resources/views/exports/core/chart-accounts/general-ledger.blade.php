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

          <td>{{ $line->debit ? format2Dec($line->debit) : '—' }}</td>
          <td>{{ $line->credit ? format2Dec($line->credit) : '—' }}</td>

          <td>{{ format2Dec($running) }}</td>
        </tr>
        @continue
      @endif

      @php
        $running += ($line->debit - $line->credit);
      @endphp
      <tr>
        <!-- Date -->
        <td>
          {{ date('M d', strtotime($line->journalEntry->journal_date)) }}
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
          {{ $running }}
        </td>
      </tr>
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
        {{ $entries->where('is_opening', false)->sum('debit') }}
      </td>
      <!-- Credit -->
      <td>
        {{ $entries->where('is_opening', false)->sum('credit') }}
      </td>
      <!-- Balance -->
      <td>
        {{ $running }}
      </td>
    </tr>
  </tfoot>
</table>