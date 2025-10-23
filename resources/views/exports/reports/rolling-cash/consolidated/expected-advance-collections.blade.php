
<table>
  <thead>
    <tr>
      <th>ARID#</th>
      <th>Purpose</th>
      <th>Received By</th>
      <th>Received Date</th>
      <th>Outstanding Days</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
  @forelse($receipts as $receipt)
  <tr>
    <!-- ARID# -->
    <td>
      {{ $receipt->code }}
    </td>
    <!-- Purpose -->
    <td>{{ $receipt->purpose }}</td>
    <!-- Received By -->
    <td>{{ $receipt->receiver }}</td> 
    <!-- Received Date -->
    <td>
      <span>{{ date('M d, Y', strtotime($receipt->received_date)) }}</span>
    </td>
    <!-- Outstanding Days -->
    <td>
      @if(isPastDue($receipt->received_date, request()->reportDate ?? date('Y-m-d')))
      <div>
        <a>
          {{ daysPastDue($receipt->received_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due
        </a>
      </div>
      @endif
    </td>
    <!-- Amount -->
    <td>{{ $receipt->amount }}</td>
  </tr>
  @empty
  <tr>
    <td colspan="5">No entries to show</td>
  </tr>
  @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5"><span>Total</span></td>
      <td colspan="1">
        <b>{{ $receipts->sum('amount') }}</b>
      </td>
    </tr>
  </tfoot>
</table>