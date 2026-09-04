<table>
  <thead>
    <tr>
      <th>Project/Client Name</th>
      <th>Payee</th>
      <th>PRF#</th>
      <th>Desc/Purpose</th>
      <th>Required Payment Date</th>
      <th>Outstanding Days</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
  @forelse($paymentRequests as $pr)
  <tr>
    <td>{{ $pr->project?->name }}</td>
    <td>{{ $pr->payee?->entry }}</td>
    <td>{{ $pr->code }}</td>
    <td>{{ $pr->purpose }}</td>
    <td>
      <span>{{ date('M d, Y', strtotime($pr->req_payment_date)) }}</span>
    </td>
    <td>
      @if(isPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d')))
        <div>
          {{ daysPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due
        </div>
      @endif
    </td>
    <td>{{ $pr->total_amt }}</td>
  </tr>
  @empty
  <tr>
    <td colspan="6">No entries to show</td>
  </tr>
  @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="6" style="text-align: right"><span>Total </span></td>
      <td colspan="1">
        <b>{{ $paymentRequests->sum('total_amt') }}</b>
      </td>
    </tr>
  </tfoot>
</table>
