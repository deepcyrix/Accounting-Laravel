<table>
  <thead>
    <tr>
      <th>Financial Period</th>
      <th>Account Code</th>
      <th>Account Name</th>

      @for($i = 1; $i <= $maxLevels; $i++)
        <th>Group Level {{ $i }}</th>
      @endfor

      <th>Beginning GL Balance</th>
      <th>Debit</th>
      <th>Credit</th>
      <th>Ending GL Balance</th>

      <!-- Loop Category name -->
      @foreach($selectedCategories as $category)
        <th>{{ $category->name }}</th>
      @endforeach
      <!-- Total Category Breakdown -->
    </tr>
  </thead>
  <tbody>
    @foreach ($query_result as $entry)
      @foreach ($entry['accounts'] as $account)
        <tr>
          <!-- Date Period -->
          <td>{{ $entry['month_label'] }}</td>
          <!-- Account Code -->
          <td>{{ $account->code }}</td>
          <!-- Account Name -->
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
          <td>{{ $account->debit }}</td>
          <!-- Credit -->
          <td>{{ $account->credit }}</td>
          <!-- Ending GL Balance -->
          <td>{{ $account->ending_balance }}</td>

          <!-- Loop Category Amount -->
          @foreach($selectedCategories as $category)
            @php
              $value = $account->category_breakdown[$category->id] ?? 0;
            @endphp
            <td>{{ $value }}</td>
          @endforeach
          <!-- Total Category Breakdown -->
        </tr>
      @endforeach
    @endforeach
    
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
      <td></td>
      <!-- Credit -->
      <td></td>
      <!-- Ending GL Balance -->
      <td></td>
    </tr>
  </tfoot>
</table>