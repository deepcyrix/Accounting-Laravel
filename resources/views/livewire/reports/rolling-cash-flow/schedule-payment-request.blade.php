<div class="card mb-3">
  <div class="border-bottom p-2 px-3">
    {{-- <div class="d-flex">
      <div class="text-muted">
        Show
        <div class="mx-2 d-inline-block">
          <select name="n-entries" class="form-select form-select-sm" aria-label="Select number of entries to show">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="75">75</option>
          </select>
        </div>
        entries
      </div>
      <div class="ms-auto text-muted">
        Search:
        <div class="ms-2 d-inline-block">
          <input type="text" class="form-control form-control-sm" aria-label="Search report">
        </div>
      </div>
    </div> --}}
  </div>
  <div class="table-responsive">
    <table class="table card-table vcenter">
      <thead>
        <tr>
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'project', 'label' => 'Project/Client Name'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'payee', 'label' => 'Payee'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'code', 'label' => 'PRF#'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'purpose', 'label' => 'Desc/Purpose'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'req_payment_date', 'label' => 'Required Payment Date'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'amount', 'label' => 'Amount', 'align' => 'end'])
        </tr>
      </thead>
      <tbody>
      @forelse($paymentRequests as $pr)
      <tr>
        <td>{{ $pr->project?->name }}</td>
        <td>{{ $pr->payee?->entry }}</td>
        <td>
          <a href="{{ route('portal.payment-requests.show', encrypt($pr->code)) }}" target="_blank">
            {{ $pr->code }}
          </a>
        </td>
        <td>{{ $pr->purpose }}</td>
        <td class="py-0">
          <span class="date">{{ date('M d, Y', strtotime($pr->req_payment_date)) }}</span>
          @if(isPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d')))
          <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d')) }} Days Past Due</a></div>
          @endif
        </td>
        <td class="text-end">{{ decimy($pr->total_amt) }}</td>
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
                {!! $paymentRequests->links(data: ['scrollTo' => false]) !!} 
              </div>
            </td>
          </tr>
        @endif
        <tr>
          <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
          <td colspan="2"class="ar-total ms-auto">
            <b>{{ decimy($total_amount) }}</b>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>