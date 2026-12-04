<table>
  <thead>
    <tr>
      <th>Financial Period (As of)</th>
      <th>Account Code</th>
      <th>Account Title</th>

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
    @forelse ($chart_accounts as $account)
      <tr>
        <!-- Financial Period (As of) -->
        <td>
          {{ date('F d, Y', strtotime($reportDate->format('Y-m-d'))) }}
          {{-- {{ date('F d, Y', strtotime($startDate)) }} -
          {{ date('F d, Y', strtotime($endDate)) }} --}}
        </td>
        <!-- Account Code -->
        <td>
          {{ $account->display_code }}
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
        <td>{{ $account->debit_sum }}</td>
        <!-- Credit -->
        <td>{{ $account->credit_sum }}</td>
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
        {{ $chart_accounts->sum('debit_sum') }}
      </td>
      <!-- Credit -->
      <td>
        {{ $chart_accounts->sum('credit_sum') }}
      </td>
      <!-- Ending GL Balance -->
      <td></td>
    </tr>
  </tfoot>
</table>