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
    </tr>
    @empty
    <tr>
      <td colspan="7">No journal entries found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
