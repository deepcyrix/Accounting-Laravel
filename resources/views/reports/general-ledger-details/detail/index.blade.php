<div id="rcff-report-table" class="row mt-3">
  <div class="col-lg-12">
    <div class="d-flex mb-3">

    </div>
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center report-header">
          <div>
            <h3 class="mb-0 fw-bold">General Ledger Detail</h3>
            <div class="report-summary">
              <span>{{ $organization->name }}</span><br>
              <span class="fw-bold">
                {{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card mb-4">

      <div class="card-body">
        <div class="table-responsive">
          @include('reports.general-ledger-details.detail.table')
        </div>
        <!-- Notes -->
        <div class="mt-3">
          <div class="alert alert-info small">
            <i class="ti ti-info-circle"></i>
            This report lists posted journal entry details by general ledger account, with monthly amounts and account subtotals for the selected period.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>