<form>
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range ?? (now()->startOfYear()->format('m/d/Y') . ' - ' . now()->endOfYear()->format('m/d/Y')) }}" />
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
      <h3 class="fw-normal">Customer CWT 2307 Status Report</h3>
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        @include('reports.cwt-summary.customer.table')
      </div>
    </div>
  </div>
</div>