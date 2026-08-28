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
    <table id="tbl-expInf" class="table card-table table-vcenter">
      <thead>
        <tr>
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'project', 'label' => 'Project/Client Name'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'customer', 'label' => 'Customer'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'code', 'label' => 'INV#'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'description', 'label' => 'Desc/Purpose'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'category', 'label' => 'Category'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'due_date', 'label' => 'Collection Due Date'])
          @include('livewire.reports.rolling-cash-flow.partials.sortable-header', ['column' => 'amount', 'label' => 'Amount', 'align' => 'end'])
        </tr>
      </thead>
      <tbody>
      @forelse($invoices as $invoice)
        <tr>
          <td >{{ $invoice->project?->name }}</td>
          <td>{{ $invoice->customer?->entry }}</td>
          <td>
            @php
              $category = "$invoice->category-invoices";
            @endphp
            <a href="{{ route("portal.$category.show", encrypt($invoice->code)) }}"
              target="_blank">
              {{ $invoice->code }}
            </a>
          </td>
          <td>{{ $invoice->invoiceItems->first()?->description }}</td>
          <td>{{ kebabToWords($invoice->category) }}</td>
          <td class="py-0">
            <span class="date">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
            @if(isPastDue($invoice->due_date, $rangeFromNow[4] ?? date('Y-m-d')))
              <div class="d-flex">
                <a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">
                  {{ daysPastDue($invoice->due_date, $rangeFromNow[4] ?? date('Y-m-d')) }} Days Past Due
                </a>
              </div>
            @endif
          </td>
          <td class="text-end">{{ decimy($invoice->total - ($invoice->histories->sum('amount')) - $invoice->ewt) }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="no-entries-print text-muted text-center">No entries to show</td>
        </tr>
      @endforelse
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        @if ($isPaginated)
          <tr>
            <td colspan="7">
              <div class="px-3">
                {!! $invoices->links(data: ['scrollTo' => false]) !!} 
              </div>
            </td>
          </tr>
        @endif
        <tr>
          <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
          @php
            // $actual_collected = $invoicesQuery->get()->flatMap(function ($invoice){
            //   return $invoice->histories->pluck('amount');
            // })->sum();
            // $ewt = $invoicesQuery->sum('ewt');
            // $totalInvoice = $invoicesQuery->sum('total') - ($actual_collected + $ewt)
          @endphp
          {{-- <td colspan="2" class="ar-total">{{ decimy($invoicesQuery->sum('total') - $invoicesQuery->sum('ptd')) }}</td> --}}
          <td colspan="2" class="ar-total">
            <b>{{ decimy($total_expected_collections) }}</b>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>