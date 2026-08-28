<div class="card mb-3">
  <div class="table-responsive">
    <table class="table card-table vcenter">
      <thead>
        <tr>
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'code', 'label' => 'ARID#'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'purpose', 'label' => 'Purpose'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'receiver', 'label' => 'Received By'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'received_date', 'label' => 'Received Date'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'amount', 'label' => 'Amount', 'align' => 'end'])
        </tr>
      </thead>
      <tbody>
      @forelse($receipts as $receipt)
      <tr>
        <!-- ARID# -->
        <td>
          <a href="{{ route('portal.acknowledgement-receipts.show', encrypt($receipt->code)) }}" target="_blank">
            {{ $receipt->code }}
          </a>
        </td>
        <!-- Purpose -->
        <td>{{ $receipt->purpose }}</td>
        <!-- Received By -->
        <td>{{ $receipt->receiver }}</td> 
        <!-- Received Date -->
        <td>
          <span class="date">{{ date('M d, Y', strtotime($receipt->received_date)) }}</span>
          @if(isPastDue($receipt->received_date, request()->reportDate ?? date('Y-m-d')))
            <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($receipt->received_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
          @endif
        </td>
        <!-- Amount -->
        <td class="text-end">{{ moneyFormat($receipt->amount) }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="5" class="no-entries-print text-muted text-center">No entries to show</td>
      </tr>
      @endforelse
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        @if ($isPaginated)
          <tr>
            <td colspan="5">
              <div class="px-3">
                {!! $receipts->links(data: ['scrollTo' => false]) !!} 
              </div>
            </td>
          </tr>
        @endif
        <tr>
          <td colspan="3" class="subheader fs-5 text-end"><span class="pe-4">Total</span></td>
          <td colspan="2" class="ar-total ms-auto">
            <b>{{ decimy($total_amount) }}</b>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>