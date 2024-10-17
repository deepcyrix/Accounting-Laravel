<div>
  <div id="view-recon-section" class="px-3 m-1">
    <div class="d-flex align-item-center pt-2">
      <h4 class="card-title">Reconciled Transactions</h4>
      <div class="ms-auto">
        <button id="btn-edit-bankrecon" class="btn btn-sm-new-variation btn-outline-primary px-2" type="button">
          <i class="ti ti-edit fs-4 me-1 pe-0"></i> Edit
        </button>
      </div>
    </div>
    <div class="card bg-green-lt mb-3">
      <div class="card-body py-1">
        <div class="d-flex align-items-center">
          <div>
            <div class="text-muted fs-6">Bank Recon ID:</div>
            <div id="id-bank-recon">
              <a class="fs-3 text-teal fw-500">PNB0958J00001</a>
              <span class=""></span>
            </div>
          </div>
          <div class="ms-auto"><a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy"><i class="ti ti-copy icon"></i></a></div>
        </div>
      </div>
    </div>
    <div section="recon-stats" class="d-flex">
      <div class="badge badge-pill bg-green d-inline-flex align-items-center mr-2 mb-2">
        <i class="ti ti-circle-check icon me-2"></i>
        <span>Reconciled</span>
      </div>
      <div class="ms-auto fs-3">
        Amount: <span class="text-green fw-bold">₱ 10,000.00</span>
      </div>
    </div>
    <div class="list-group-item mb-3">
      <div class="row">
        <div class="col text-truncate">
          <span class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" class="text-teal">PR240322000001</a> - ₱10,000.00</span>
          <div class="text-muted text-truncate mt-n1">Project: Truxton Property Management</div>
          <div class="text-muted text-truncate mt-n1">Purpose: Scaffolding</div>
        </div>
      </div>
    </div>
  </div>
  <div id="edit-recon-section" class="d-none">
    <div class="d-flex align-item-center pt-2 px-3 m-1">
      <h4 class="card-title">Edit Reconciliation</h4>
      <div class="ms-auto">
        <button class="btn-cancel-bankrecon btn btn-sm-new-variation btn-outline-red px-2 me-1" type="button">
        <i class="ti ti-x fs-4 me-1 pe-0"></i>Cancel Edit</button>
        <button class="btn-submit-bankrecon btn btn-sm-new-variation btn-primary px-2" type="button">
        <i class="ti ti-check fs-4 me-1 pe-0"></i>Confirm</button>
      </div>
    </div>

    <div class="bankdetails-section bg-yellow-lt p-3 border-bottom">
      <h4 class="fw-500 text-black">Bank Transaction for Reconciliation</h4>
      <div class="list-group-item bg-yellow-lt">
        <div class="row">
          <div class="col text-truncate">
            <div class="d-flex">
              <div class="text-body d-block fw-500 fs-3"><span class="text-yellow">Withdrawal Amount</span> - ₱10,000.00 <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Amount"><i class="ti ti-copy"></i></a></div>
              <div class="ms-auto text-muted">Sep 23 2024</div>
            </div>
            <div class="text-muted text-truncate mt-n1">Reference ID: <span class="badge badge-pill bg-dark-lt fw-normal fs-5">11023</span> <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Reference ID"><i class="ti ti-copy"></i></a></div>
            <div class="text-muted text-truncate mt-n1">Description: Woodworks Repair <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Description"><i class="ti ti-copy"></i></a></div>
            <div class="text-muted text-truncate mt-n1">Remarks: Partial Payment Only <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Remarks"><i class="ti ti-copy"></i></a></div>
          </div>
        </div>
      </div>
    </div>
    <div id="reconciled-section" class="bg-green-lt p-3 border-bottom border-success border-2 border-green">
      <h4 class="fw-500 text-black">Reconciled Entries</h4>
      <div id="no-entry-marker" class="list-group-item bg-teal-lt">
        <div class="row text-center text-muted">
          <div class="fw-bold">No entries reconciled yet. </div>
          <div><u>Match</u> or <u>Select</u> from the items below to reconcile this transaction.</div>
        </div>
      </div>
    </div>
    <div id="possible-exact-section" class="border-bottom border-primary border-1">
      <div class="accordion bg-primary-lt">
        <div class="accordion-item rounded-0">
          <h2 class="accordion-header" id="heading-1">
            <button class="accordion-button " type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true">
              <h4 class="text-black fw-500 mb-0">Possible Exact Matches</h4>
              <div class="col-auto align-self-center ms-2">
                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Select the exact match if available." data-bs-html="true" data-bs-trigger="hover focus">?</span>
              </div>
            </button>
          </h2>
          <div id="collapse-1" class="accordion-collapse collapse show" data-bs-parent="#accordion-example">
            <div class="accordion-body pt-0">
               <div class="search-categories mb-3">
                <form id="search-model" >
                  <span class="input-icon">
                    <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}">
                    <span class="input-icon-addon me-3">
                      <i class="ti ti-search icon"></i>
                    </span>
                  </span>
                </form>
              </div>
              <div class="list-group-item exact-match border-top">
                <div class="row">
                  <div id="recon-check-marker"></div>
                  <div class="col text-truncate">
                    <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">BA240315000052</a> - ₱10,000.00</span>
                    <div class="text-muted text-truncate mt-n1">Project: Scarlett</div>
                    <div class="text-muted text-truncate mt-n1">Purpose: Employee's Bonuses</div>
                  </div>
                  <div class="col-auto align-self-center">
                    <button class="btn btn-sm-new-variation btn-match btn-primary" type="button">
                      Match
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div id="match-multiple-section" class="p-3">
      <div class="d-flex align-items-center mb-3">
        <h4 class="fw-500 mb-0">Match Multiple Transactions</h4>
        <div class="col-auto ms-2">
          <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
          data-bs-content="Multiple transactions can be selected to match the transaction amount."
          data-bs-html="true" data-bs-trigger="hover focus">?</span>
        </div>
        <div class="ms-auto">
          <div class="search-categories">
            <form id="search-model" >
              <span class="input-icon">
                <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}">
                <span class="input-icon-addon me-3">
                  <i class="ti ti-search icon"></i>
                </span>
              </span>
            </form>
          </div>
        </div>
      </div>
      <div class="list-group-item multiple-match border-top">
        <div class="row">
          <div id="recon-check-marker"></div>
          <div class="col text-truncate">
            <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">PR240322000003</a> - ₱2,000.00</span>
            <div class="text-muted text-truncate mt-n1">Project: PR1J</div>
            <div class="text-muted text-truncate mt-n1">Vendor: Scarlet Reyes</div>
            <div class="text-muted text-truncate mt-n1">Purpose: Sample purpose stated here</div>
          </div>
          <div class="col-auto align-self-center">
            <button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button">
              Select
            </button>
          </div>
        </div>
      </div>
      <div class="list-group-item multiple-match border-top">
        <div class="row">
          <div id="recon-check-marker"></div>
          <div class="col text-truncate">
            <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">PR240322000004</a> - ₱3,000.00</span>
            <div class="text-muted text-truncate mt-n1">Project: PR1J</div>
            <div class="text-muted text-truncate mt-n1">Vendor: Scarlet Reyes</div>
            <div class="text-muted text-truncate mt-n1">Purpose: Sample purpose stated here</div>
          </div>
          <div class="col-auto align-self-center">
            <button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button">
              Select
            </button>
          </div>
        </div>
      </div>
      <div class="list-group-item multiple-match border-top">
        <div class="row">
          <div id="recon-check-marker"></div>
          <div class="col text-truncate">
            <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">PR240322000005</a> - ₱5,000.00</span>
            <div class="text-muted text-truncate mt-n1">Project: PR1J</div>
            <div class="text-muted text-truncate mt-n1">Vendor: Scarlet Reyes</div>
            <div class="text-muted text-truncate mt-n1">Purpose: Sample purpose stated here</div>
          </div>
          <div class="col-auto align-self-center">
            <button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button">
              Select
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div id="edit-recon-buttons" class="modal-footer border-top pt-2 d-none">
    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Confirm Recon</button>
    <button type="button" class="btn btn-red btn-cancel-bankrecon">Cancel</button>
    {{-- Use this class if the amount is 0.00 meaning entries completely matched the transaction amount being reconciled --}}
    <div class="ms-auto fs-3">
      Pending: <span class="text-green fw-bold">₱ 0.00</span>
    </div>

    {{-- Used this class if there is still pending amount --}}
    <div class="ms-auto fs-3">
      Pending: <span class="text-orange fw-bold">₱ 10,000.00</span>
    </div>
  </div>
</div>
