
<div id="rcff-report-table" class="row mt-3">
  @forelse ($customers as $customer)
    <div class="col-lg-12">
      @livewire('reports.collection-summary.per-customer.table', [
        'customer_id' => $customer->id,
        'organization_id' => $organization->id,
        'isPaginated' => true,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'allCategoryIds' => $allCategoryIds,
        'currentPage' => request()->input('page'),
        'sortBy' => request()->get('sort', 'collection_date'),
        'sortDirection' => request()->get('direction', 'asc')
      ])
    </div>
  @empty
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body text-center py-5">
          <h4 class="mb-2">No Customers Found</h4>
          <p class="text-muted mb-0">
            There are no customers with collection records for the selected date range.
          </p>
        </div>
      </div>
  </div>
  @endforelse
  <div class="px-3">{!! $customers->appends(request()->input())->render() !!}</div>
</div>

@push('scripts')
  <script>
    $(".customer-select").select2({
      width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
      placeholder: "Select Customer..",
    });
  </script>
@endpush

@push('styles')
  <style>
    tfoot.ar-totals-footer td { padding:0.6em !important; }
    tfoot.ar-totals-footer td.ar-total,
    tbody.ar-totals-footer td.ar-total {
      border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
      border-bottom: 4px double var(--tblr-primary);
      margin: 20px;
      padding: 20px;
    }
    table#ar-per-cust th,
    tfoot.ar-totals-footer td.ar-total,
    tbody.ar-totals-footer td.ar-total {
      border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
      border-bottom: 4px double var(--tblr-primary);
      margin: 20px;
      padding: 20px;
    }
    td#grand-total {
      border-left: 2px solid #ededed/*#f3f2f5*//*#8cb3cc*/;
      background: #fbfdff/*#f7fdff*//*#fafafa*//*#fcfcfc*//*#f9fcff*/;
    }
    .grand-total-line {
      border-top: 2px solid #8cb3cc;
      border-bottom: 4px double var(--tblr-primary) !important;
      margin: 20px;
      padding: 20px;
    }
  </style>
@endpush
