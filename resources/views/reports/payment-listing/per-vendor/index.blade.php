<div id="rcff-report-table" class="row mt-3">
  <div class="col-lg-12">
    <div class="d-flex mb-3">
      <h3 class="fw-normal">{{ $requestVendor->entry }}'s Payment Listing Report</h3>
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        @include('reports.payment-listing.per-vendor.table')
      </div>
    </div>
  </div>
</div>

@push('scripts')
@endpush