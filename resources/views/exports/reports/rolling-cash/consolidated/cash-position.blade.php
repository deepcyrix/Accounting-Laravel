<table>
  <thead>
    <tr>
      <th></th>
      <th>Bank Account Purpose</th>
      @php sort($rangeBefore) @endphp
      @foreach($rangeBefore as $date)
        <th>{{ aesDate($date, request()->period) }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @forelse ($bankAccounts as $bankAccount)
      <tr>
        <th>
          {{-- <a target="_blank" href="{{ route(userside(). '.bank-transactions.index', encrypt($bankAccount->id)) }}"> --}}
            {{ $bankAccount->bank_filter }}
            {{-- Sample Bank Account --}}
          {{-- </a> --}}
        </th>
        <th>
          {{ $bankAccount->description }}
        </th>
        @foreach($rangeBefore as $date)
          <td>
            {{ $bankAccount->getPreviousBalanceAttribute($date) }}
          </td>
        @endforeach
      </tr>
    @empty
      <tr>
        <td colspan="7">No entries to show</td>
      </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="2">
        <span>Total</span>
      </td>
      @foreach($rangeBefore as $date)
        @php
          $balanceSum = 0;
          foreach ($bankAccounts as $account) {
            $balanceSum += $account->getPreviousBalanceAttribute($date);
          }
        @endphp
        <td>
          <b>
            {{ $balanceSum }}
          </b>
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>