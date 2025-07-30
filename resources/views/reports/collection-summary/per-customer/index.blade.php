
<div id="rcff-report-table" class="row mt-3">
  <div class="col-lg-12">
    <div class="d-flex mb-3">
    @if($requestCustomer)
      <h3 class="fw-normal">{{ $requestCustomer->entry }}'s Payment Listing Report</h3>
    @else
      <h3 class="text-warning">No Customer found</h3>
    @endif
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        @include('reports.collection-summary.per-customer.table')
      </div>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    $(".customer-select").select2({
      width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
      placeholder: "Select Customer..",
    });
  </script>
@endpush