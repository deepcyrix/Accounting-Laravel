<div id="ewt-status-widget" class="d-flex justify-content-center row mb-2">
  <h3>EWT Statuses</h3>
  @foreach($ewtStatuses as $status)
  <div class="col-sm-12 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader">{{ ucfirst($status['status']) }}</div>
            <div class="fw-bold fs-2"><i class="ti ti-cash me-1"></i>{{ monefy($status['total_ewt_amount'], getCurrencySymbol()) }}</div>
          </div>
        </div>
      </div>
    </a>
  </div><br/>
  @endforeach
</div>
