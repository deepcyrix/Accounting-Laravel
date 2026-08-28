<div class="card mb-3">
  <div class="table-responsive">
    <table class="table card-table vcenter">
      <thead>
        <tr>
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'project', 'label' => 'Project/Client Name'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'payee', 'label' => 'Payee'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'code', 'label' => 'BA#'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'allocation_items', 'label' => 'Particulars'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'purpose', 'label' => 'Desc/Purpose'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'approx_date', 'label' => 'Approximate Date'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'amount', 'label' => 'Amount', 'align' => 'end'])
        </tr>
      </thead>
      <tbody>
      @forelse($budgetAllocations as $ba)
      <tr>
        <td>{{ $ba->project?->name }}</td>
        <td>{{ $ba->payee?->entry }}</td>
        <td>
          <a href="{{ route('portal.budget-allocations.show', encrypt($ba->code)) }}" target="_blank">
            {{ $ba->code }}
          </a>
        </td>
        <td>
          <ul style="list-style-type: circle;">
          @foreach($ba->allocationItems as $ai)
            <li>{{ $ai->allocation_item }}</li>
          @endforeach
          </ul>
        </td>
        <td>{{ $ba->purpose }}</td>
        <td>
          <span class="date">{{ date('M d, Y', strtotime($ba->approx_date)) }}</span>
          @if(isPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d')))
            <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
          @endif
        </td>
        <td class="text-end">{{ decimy($ba->total_amt) }}</td>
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
                {!! $budgetAllocations->links(data: ['scrollTo' => false]) !!} 
              </div>
            </td>
          </tr>
        @endif
        <tr>
          <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total</span></td>
          <td colspan="2" class="ar-total ms-auto">
            <b>{{ decimy($total_amount) }}</b>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>