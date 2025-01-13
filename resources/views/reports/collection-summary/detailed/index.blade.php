<form>
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-inv" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select Invoices to View:</span>
        </span>
        <select class="form-select" name="select_invoices" id="select_invoices">
          <option value=""
          {{ request()->select_invoices == '' ? 'selected' : '' }}>
            All
          </option>
          <option value="sales"
          {{ request()->select_invoices == 'sales' ? 'selected' : '' }}>
            Sales Invoice
          </option>
          <option value="service"
          {{ request()->select_invoices == 'service' ? 'selected' : '' }}>
            Service Invoice
          </option>
          <option value="progress-billing"
          {{ request()->select_invoices == 'progress-billing' ? 'selected' : '' }}>
            Progress Billing Invoice
          </option>
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          @php
            $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
            $selectedPeriod = request()->input('period');
          @endphp
          @foreach($periods as $periodx)
            <option {{ $selectedPeriod == $periodx ? 'selected' : '' }}>{{ $periodx }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range }}" />
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>

<div id="rcff-report-table" class="row">
  <div class="col-lg-12">
    <div class="d-flex mb-3">
      <h3 class="fw-normal">Collection Summary Report</h3>
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        @include('reports.collection-summary.detailed.table')
      </div>
    </div>
  </div>
</div>