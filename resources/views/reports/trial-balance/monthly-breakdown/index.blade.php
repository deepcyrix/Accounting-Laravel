<div id="rcff-report-table" class="row mt-3">
  <div class="col-lg-12">
    <div class="d-flex mb-3">
      <h3 class="fw-normal">Monthly Breakdown Report</h3>
    </div>
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center report-header">
          <div>
            <h3 class="mb-0 fw-bold">Trial Balance Report</h3>
            <div class="report-summary">
              <span>{{ $organization->name }}</span><br>
              <span class="fw-bold">
                {{-- As of: {{ date('F d, Y', strtotime($startDate)) }} -
                {{ date('F d, Y', strtotime($endDate)) }} --}}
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
          @include('reports.trial-balance.monthly-breakdown.table')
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