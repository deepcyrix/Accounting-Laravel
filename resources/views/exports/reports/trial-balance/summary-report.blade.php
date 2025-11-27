<table>
  <thead>
    <tr>
      <th>Financial Period</th>
      <th>Account Code</th>
      <th>Account Title</th>

      @for($i = 1; $i <= $maxLevels; $i++)
        <th>Group Level {{ $i }}</th>
      @endfor

      <th>Beginning GL Balance</th>
      <th>Debit</th>
      <th>Credit</th>
      <th>Ending GL Balance</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($chart_accounts as $account)
      <tr>
        <!-- Financial Period -->
        <td>
          {{ date('F d, Y', strtotime($startDate)) }} -
          {{ date('F d, Y', strtotime($endDate)) }}
        </td>
        <!-- Account Code -->
        <td>
          {{ $account->code }}
        </td>
        <!-- Account name -->
        <td>{{ $account->label_name }}</td>

        <!-- Account Levels -->
        @for($i = 0; $i < $maxLevels; $i++)
          <td>
            {{ $account->level_columns[$i] ?? '' }}
          </td>
        @endfor

        <!-- Beginning GL Balance -->
        <td>{{ $account->beginning_balance }}</td>
        <!-- Debit -->
        <td>{{ $account->display_debit }}</td>
        <!-- Credit -->
        <td>{{ $account->display_credit }}</td>
        <!-- Endgin GL Balance -->
        <td>{{ $account->ending_balance }}</td>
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
      <td colspan="3">Total</td>
      <!-- Account Levels -->
      @for($i = 1; $i <= $maxLevels; $i++)
        <td></td>
      @endfor
      <!-- Beginning GL Balance -->
      <td></td>
      <!-- Debit -->
      <td>
        {{ $chart_accounts->sum('display_debit') }}
      </td>
      <!-- Credit -->
      <td>
        {{ $chart_accounts->sum('display_credit') }}
      </td>
      <!-- Ending GL Balance -->
      <td></td>
    </tr>
  </tfoot>
</table>