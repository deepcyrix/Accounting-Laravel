<table>
  <thead>
    <tr>
      <th>Project/Client Name</th>
      <th>Customer</th>
      {{-- <th>Particulars</th> --}}
      <th>Desc/Purpose</th>
      <th>Approximate Due Date</th>
      <th>Outstanding Days</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
  @forelse($otherInflows as $othInflow)
    <tr>
      <td>{{ $othInflow->project?->name }}</td>
      <td>{{ $othInflow->customer?->entry }}</td>
      {{-- <td>
        <ul>
          @foreach($othInflow->items as $ai)
            <li>{{ $ai->inflow_item }}</li>
          @endforeach
        </ul>
      </td> --}}
      <td>{{ $othInflow->description }}</td>
      <td>
        <span class="date">{{ date('M d, Y', strtotime($othInflow->expected_date)) }}</span>
      </td>
      <td>
        @if(isPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d')))
          <div>
            {{ daysPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due
          </div>
        @endif
      </td>
      <td>{{ decimy($othInflow->total_expected_amt) }}</td>
    </tr>
  @empty
    <tr>
      <td colspan="6">No entries to show</td>
    </tr>
  @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5" style="text-align: right">Total</td>
      <td>{{ $otherInflows->sum('total_expected_amt') }}</td>
    </tr>
  </tfoot>
</table>
{{-- <div class="row ps-1 pe-2">
  <tr>
    <td colspan="7">
      <div class="px-3">
        {!! $otherInflows->appends(request()->input())->render() !!}
      </div>
    </td>
  </tr>
  <div class="grand-total-print offset-8 col-4 d-flex">
    <div>Total</div>
    <div class="ms-auto">{{ decimy($otherInflowsQuery->sum('total_expected_amt')) }}</div>
  </div>
</div> --}}