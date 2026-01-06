<div id="rcff-report-table" class="row mt-3">
  <div class="col-lg-12">
    <div class="d-flex mb-3">
      {{-- <h3 class="fw-normal">Summary Report</h3> --}}
    </div>
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center report-header">
          <div>
            <h3 class="mb-0 fw-bold">General Ledger Summary</h3>
            <div class="report-summary">
              <span>{{ $organization->name }}</span><br>
              <span class="fw-bold">
                As of: {{ date('F d, Y', strtotime($startDate)) }} -
                {{ date('F d, Y', strtotime($endDate)) }}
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
          @include('reports.general-ledger-summaries.summary.table')
        </div>
        <!-- Notes -->
        <div class="mt-3">
          <div class="alert alert-info small">
            <i class="ti ti-info-circle"></i>
            This report displays all accounts with their total debits, credits, and running balances for the selected period to help verify account accuracy and reconcile your records.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>