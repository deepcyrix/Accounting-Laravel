<table>
  <thead>
    <tr>
      {{-- <th>Customer</th> --}}
      <th>Code</th>
      <th>Particulars</th>
      <th>Desc/Purpose</th>
      <th>Approximate Due Date</th>
      <th>Outstanding Days</th>
      <th>Amount</th>
    </tr>
  </thead>
  <tbody>
  @forelse($otherInflows as $othInflow)
    <tr>
      {{-- <td>{{ $othInflow->customer?->entry }}</td> --}}
      <td>
        {{ $othInflow->code }}
      </td>
      <td>
        <ul>
          @foreach($othInflow->items as $ai)
            <li>{{ $ai->inflow_item }}</li>
          @endforeach
        </ul>
      </td>
      <td>{{ $othInflow->description }}</td>
      <td>
        <span>{{ date('M d, Y', strtotime($othInflow->expected_date)) }}</span>
        
      </td>
      <td>
        @if(isPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d')))
          <div> {{ daysPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</div>
        @endif
      </td>
      <td>{{ $othInflow->total_expected_amt }}</td>
    </tr>
    @empty
    <tr>
      <td colspan="4">No entries to show</td>
    </tr>
  @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5" style="text-align: right"><span>Total </span></td>
      <td colspan="2" >{{ $otherInflows->sum('total_expected_amt') }}</td>
    </tr>
  </tfoot>
</table>