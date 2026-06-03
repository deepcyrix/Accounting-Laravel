<div id="rcff-report-table" class="row mt-3">
  <div class="col-lg-12">
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center report-header">
          <div>
            <h3 class="mb-0 fw-bold">Annual Trial Balance Report (For Posting)</h3>
            <p class="text-muted mb-2">Account balances for the fiscal year through the selected date including entries pending post and already posted entries</p>
            <div class="report-summary">
              <span>{{ $organization->name }}</span><br>
              <span class="fw-bold">
                As of: {{ date('F d, Y', strtotime($reportDate)) }}
              </span>
            </div>
          </div>
          {{-- <div>
            <button class="btn btn-primary btn-sm">
              <i class="ti ti-file-export"></i> Export
            </button>
            <button class="btn btn-secondary btn-sm">
              <i class="ti ti-printer"></i> Print
            </button>
          </div> --}}
        </div>
      </div>
    </div>
    <div class="card mb-4">

      <div class="card-body">
        <div class="table-responsive">
          @include('reports.trial-balance.annually-for-posting.table')
        </div>
        <!-- Notes -->
        <div class="mt-3">
          <div class="alert alert-info small">
            <i class="ti ti-info-circle"></i>
            The trial balance is used to verify that the total debit balances equal the total credit balances.
            Each account line shows whether it is balanced under double-entry accounting principles.
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
