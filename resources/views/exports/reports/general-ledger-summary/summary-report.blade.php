<table>
  <thead>
    <tr>
      <th>Code</th>
      <th>Account Title</th>
      <th>Debit</th>
      <th>Credit</th>
      <th>Running Balance</th>
    </tr>
  </thead>
  <tbody>
    @if (isset($ledgerEntries) && $ledgerEntries->count() > 0)
      @foreach ($ledgerEntries as $entry)
        <tr>
          <td>
            {{ $entry->display_code }}
          </td>
          <td>{{ $entry->account_name }}</td>
          <td>
            @if ($entry->debit)
              {{ $entry->debit }}
            @else
              -
            @endif
          </td>
          <td>
            @if ($entry->credit)
              {{ $entry->credit }}
            @else
              -
            @endif
          </td>
          <td>
            <span>
              {{ ($entry->debit ?? 0) - ($entry->credit ?? 0) }}
            </span>
          </td>
        </tr>
      @endforeach
      <tr>
        <td colspan="2">TOTALS</td>
        <td>
          {{ $totalDebit }}
        </td>
        <td>
          {{ $totalCredit }}
        </td>
        <td>
          {{ $totalDebit - $totalCredit }}
        </td>
      </tr>
    @else
      <tr>
        <td colspan="5">
          No general ledger entries found.
        </td>
      </tr>
    @endif
  </tbody>
</table>
