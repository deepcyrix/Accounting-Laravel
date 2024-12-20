<table>
  <thead>
    <tr>
      <th></th>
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
        @foreach($rangeBefore as $date)
          <td class="text-end">
            {{ $bankAccount->getPreviousBalanceAttribute($date) }}
          </td>
        @endforeach
      </tr>
    @empty
      <tr>
        <td colspan="7" class="no-entries-print text-muted text-center">No entries to show</td>
      </tr>
    @endforelse
  </tbody>
  <tfoot class="ar-totals-footer text-end">
    <tr class="">
      <td class="subheader fs-5 text-end">
          <span class="pe-4">Total</span>
      </td>
      @foreach($rangeBefore as $date)
        @php
          $balanceSum = 0;
          foreach ($bankAccounts as $account) {
            $balanceSum += $account->getPreviousBalanceAttribute($date);
          }
        @endphp
        <td class="text-end ar-total">
          {{ $balanceSum }}
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>