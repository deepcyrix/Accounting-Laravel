<!-- AI-CONTEXT-NOTE:{"R":"Excel export layout for the Bank Accounts 'Ending Balance Per Month' tab: account rows with 12 end-of-month balance columns, mirroring banking/accounts/table-ending-balance.blade.php.","IDD":[{"?":"Cells call getPreviousBalanceAttribute($month) — identical to the web table so values cannot diverge"}],"A":[{"!!!":"app/Exports/Banking/BankAccountEndingBalanceExport.php","CRITICAL":"provides rows + endOfMonthDates; renaming variables here breaks the export"}],"AB":[{"?":"BankTransaction balances and opening_balance data","What changes to it impact this file":"all cell values"}],"E":[{"!!!":"Compare exported cells against the web Ending Balance Per Month table for the same year — must match exactly"},{"*":"months render as full month names like the web header"}]}
 -->
<table>
  <thead>
  <tr>
      <th>Bank Account</th>
      @foreach($endOfMonthDates as $month)
        <th>{{ date('F', strtotime($month)) }}</th>
      @endforeach
  </tr>
  </thead>
  <tbody>
  @foreach($rows as $row)
      <tr>
        <td>{{ $row->bank_filter }}</td>
        @foreach($endOfMonthDates as $month)
          <td>{{ $row->getPreviousBalanceAttribute($month) }}</td>
        @endforeach
      </tr>
  @endforeach
  </tbody>
</table>
