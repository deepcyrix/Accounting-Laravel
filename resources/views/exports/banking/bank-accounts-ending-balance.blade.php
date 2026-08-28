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
