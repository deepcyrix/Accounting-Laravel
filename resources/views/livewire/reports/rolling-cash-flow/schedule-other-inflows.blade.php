<div class="card mb-3">
  <div class="table-responsive">
    <table id="tbl-exp-otherInf" class="table card-table vcenter">
      <thead>
        <tr>
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'project', 'label' => 'Project/Client Name'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'customer', 'label' => 'Customer'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'code', 'label' => 'OT#'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'items', 'label' => 'Particulars'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'description', 'label' => 'Desc/Purpose'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'expected_date', 'label' => 'Approximate Due Date'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'amount', 'label' => 'Amount', 'align' => 'end'])
        </tr>
      </thead>
      <tbody>
      @forelse($otherInflows as $othInflow)
        <tr>
          <td>{{ $othInflow->project?->name }}</td>
          <td>{{ $othInflow->customer?->entry }}</td>
          <td>
            <a href="{{ route('portal.other-inflows.show', encrypt($othInflow->code)) }}" target="_blank">
              {{ $othInflow->code }}
            </a>
          </td>
          <td>
            <ul style="list-style-type: circle;">
              @foreach($othInflow->items as $ai)
                <li>{{ $ai->inflow_item }}</li>
              @endforeach
            </ul>
          </td>
          <td>{{ $othInflow->description }}</td>
          <td>
            <span class="date">{{ date('M d, Y', strtotime($othInflow->expected_date)) }}</span>
            @if(isPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d')))
              <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
            @endif
          </td>
          <td class="text-end">{{ decimy($othInflow->total_expected_amt) }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
        </tr>
      @endforelse
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        @if ($isPaginated)
          <tr>
            <td colspan="7">
              <div class="px-3">
                {!! $otherInflows->links(data: ['scrollTo' => false]) !!} 
              </div>
            </td>
          </tr>
        @endif
        <tr>
          <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
          <td colspan="2" class="ar-total ms-auto">
            <b>{{ decimy($total_expected_amount) }}</b>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>