<table>
  <thead>
    <tr>
      <th>Payee</th>
      <th>PRF#</th>
      <th>Desc/Purpose</th>
      <th>Payment Date</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
    @forelse($paymentRequests as $prf)
      @forelse($prf['transactions'] as $transaction)
        <tr>
          <td>{{ $prf['payee'] }}</td>
          <td>{{ $prf['code'] }}</td>
          <td>{{ $prf['description'] }}</td>
          <td>
            {{ date('M d, Y', strtotime($transaction['date'])) }}
          </td>
          <td class="text-end">
            {{ $transaction['amount'] }}
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5">No entries to show</td>
        </tr>
      @endforelse
    @empty
    <tr>
      <td colspan="5">No entries to show</td>
    </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="4"><span>Total </span></td>
      <td>
        {{ array_sum($disbursements) }}
      </td>
    </tr>
  </tfoot>
</table>