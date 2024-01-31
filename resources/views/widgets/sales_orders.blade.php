<div>
  <div id="sales-invoice-widgets" class="row mb-0">
    <div class="col mb-1">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs bg-blue-lt fs-3"><i class="ti ti-file-description"></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">Sales Orders</div>
              <div class="fw-bold fs-3">{{ monefy($totalAmt) }}</div>
              <div class="text-muted fs-5">{{ $totalCount }} entries</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    <div class="col mb-3">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs bg-muted-lt fs-3"><i class="ti ti-edit"></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">Draft</div>
              <div class="fw-bold fs-3">{{ monefy($draftAmt) }}</div>
              <div class="text-muted fs-5">{{ $draftCount }} entries</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    <div class="col mb-3">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs bg-cyan-lt fs-3"><i class="ti ti-send{{-- user-share --}} "></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">Sent to Client</div>
              <div class="fw-bold fs-3">{{ monefy($sentAmt) }}</div>
              <div class="text-muted fs-5">{{ $sentCount }} entries</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    <div class="col mb-3">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs bg-lime-lt fs-3"><i class="ti ti-user-check"></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">Approved by Client</div>
              <div class="fw-bold fs-3">{{ monefy($approveAmt) }}</div>
              <div class="text-muted fs-5">{{ $approveCount }} entries</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    <div class="col mb-3">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs bg-azure-lt fs-3"><i class="ti ti-files"></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">With Invoice</div>
              <div class="fw-bold fs-3">{{ monefy($withInvoiceAmt) }}</div>
              <div class="text-muted fs-5">{{ $withInvoiceCount }} entries</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    <div class="col mb-3">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-xs bg-green-lt fs-3"><i class="ti ti-checkbox"></i></span>
            </div>
            <div class="col ps-1">
              <div class="subheader">Fulfilled</div>
              <div class="fw-bold fs-3">{{ monefy($fulfilledAmt) }}</div>
              <div class="text-muted fs-5">{{ $fulfilledCount }} entries</div>
            </div>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>
