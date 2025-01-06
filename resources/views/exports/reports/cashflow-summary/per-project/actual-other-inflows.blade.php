<table>
  <thead>
    <tr>
      <th>Customer</th>
      <th>Particulars</th>
      <th>Desc/Purpose</th>
      <th>Received Date</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
    @forelse($preloadOtherInflows as $inflow)
    <tr>
      <td>{{ $inflow->customer?->entry }}</td>
      <td>
        @foreach($inflow->items as $item)
        {{ $item->inflow_item }}
        @endforeach
      </td>
      <td>{{ $inflow->description }}</td>
      <td>{{ date('M d, Y', strtotime($inflow->received_date)) }}</td>
      <td>
        {{ $inflow->bankTransactions->sum('pivot.allocated_amount') }}
      </td>
    </tr>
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
        {{-- {{ numReport($preloadOtherInflows->sum('total_expected_amt')) }} --}}
        @php
          $sumOtherInflowAmount = $preloadOtherInflows->sum(function ($inflow) {
            return $inflow->bankTransactions->sum('pivot.allocated_amount');
          });
        @endphp
        {{ $sumOtherInflowAmount }}
      </td>
    </tr>
  </tfoot>
</table>