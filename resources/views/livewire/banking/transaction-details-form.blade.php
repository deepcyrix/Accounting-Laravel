<div>
  {{-- <div class="tab-pane active show p-3 bg-white" id="tab-tranx"> --}}
    <div class="d-flex align-items-center border-bottom mb-3">
      <h4 class="card-title">Bank Transaction Entry</h4>
      <div class="ms-auto mb-3">
        <button id="edit-bank-entry" class="btn btn-sm-new-variation px-2 me-1" type="button">
          <i class="ti ti-edit fs-4 me-1 pe-0"></i> Edit
        </button>
        <button id="btn-delete-bankentry" class="btn btn-sm-new-variation btn-danger px-2" type="button">
          <i class="ti ti-trash fs-4 me-1 pe-0"></i> Delete
        </button>
        <button id="" class="cancel-edit btn btn-sm-new-variation px-2 me-1 d-none" type="button">Cancel Edit</button>
        <button id="btn-save-bankentry" class="btn btn-sm-new-variation btn-primary px-2 me-1 d-none" type="button">
          <i class="ti ti-check fs-4 me-1 pe-0"></i> Save
        </button>
      </div>
    </div>
    <form>
      <div class="form-group mb-3 row d-flex align-items-center">
        <label class="form-label col-5 col-form-label">Bank Transaction Code</label>
        <div class="col">
          <div class="fs-3 text-primary">
            {{ $bank_transaction?->code }}
            <a class="link-secondary cursor-pointer text-decoration-none ps-2" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
              <i class="ti ti-files fs-3"></i>
            </a>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label required">Transaction Date</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text" id="transaction-date" class="form-control editable-field" value="{{ date('M d, Y', strtotime($bank_transaction?->date)) }}" readonly>
            <span class="input-group-text">
              <a class="copy-button link-secondary cursor-pointer text-decoration-none" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label required">Description</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <textarea class="form-control editable-field" id="description-field" name="description" rows="2" placeholder="Description" readonly>{{ $bank_transaction?->desc }}</textarea>
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label">Reference ID</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text" class="form-control editable-field" placeholder="Reference ID" value="{{ $bank_transaction?->remarks }}" readonly>
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        @if ($bank_transaction->withdrawal > 0)
          <label class="text-pink form-label col-3 col-form-label required">Withdrawal</label>
          <div class="col">
            <div class="input-group input-group-flat">
              <input type="text" class="form-control editable-field text-pink fw-bold" value="{{ format2Dec($bank_transaction->withdrawal) }}" placeholder="Withdrawal" readonly>
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        @endif
        @if ($bank_transaction->deposit > 0)
          <label class="text-green form-label col-3 col-form-label required">Deposit</label>
          <input type="text" class="form-control editable-field text-green fw-bold" value="{{ format2Dec($bank_transaction->deposit) }}" placeholder="Deposit" readonly>
          <span class="input-group-text">
            <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
              <i class="ti ti-files fs-3"></i>
            </a>
          </span>
        @endif
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label required">Running Balance</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text" class="form-control editable-field" value="108,000,000.00" placeholder="Running Balance"readonly> 
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label">Remarks</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <textarea class="form-control editable-field" id="remarks-field" name="remarks" rows="2" placeholder="Remarks" readonly>Sample remarks here Sample remarks here</textarea>
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row d-flex align-items-center">
        <label class="form-label col-3 col-form-label">Data Source</label>
        <div class="col">
          <div class="fs-autogen">Manual Input</div>
        </div>
      </div>
      <div class="form-group mb-3 row d-flex align-items-center">
        <label class="form-label col-3 col-form-label">Recon Status</label>
        <div class="col">
          <div class="fs-autogen text-yellow fw-500">Unreconciled</div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label">VAT Input</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text" step="0.01" id="vat-in-dis" class="maskedInput form-control editable-field" placeholder="VAT Input" data-hidden-input="vat_input" value="1200" readonly>
            <input type="hidden" id="vat_input" name="vat_input"/>
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label">VAT Output</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text" step="0.01" id="vat-out-dis" class="maskedInput form-control editable-field" placeholder="VAT Output" data-hidden-input="vat_output" readonly>
            <input type="hidden" id="vat_output" name="vat_output" />
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label">Conversion Rate</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text" class="form-control editable-field" placeholder="Conversion Rate" readonly>
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row d-flex align-items-center">
        <label class="form-label col-3 col-form-label">Added At</label>
        <div class="col">
          <div class="fs-autogen">Feb 16, 2024 04:17 PM</div>
        </div>
      </div>
      <div class="form-group mb-3 row d-flex align-items-center">
        <label class="form-label col-3 col-form-label">Added By</label>
        <div class="col">
          <div class="fs-autogen">Mira Reyes</div>
        </div>
      </div>
      <hr />
      <div class="sourcedoc-section mb-4">
        <h4>Source Document</h4>
        {{-- Attachment file entry start --}}
        <div class="row d-flex align-items-center mb-3">
          <div id="view-file-section" class="col-9 ms-3 p-0">
            <a id="source-doc" href="#" target="_blank" class="card-link card card-sm">
              <div class="card-body bg-primary-lt p-2">
                <div class="row align-items-center">
                  <div class="col-auto">
                    <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
                  </div>
                  <div class="d-flex col ps-1">
                    <div class="">
                      <div class="fw-bold text-muted fs-4">Bank Statement</div>
                      <div class="text-primary fs-5">some_sample_filename.pdf</div>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-auto d-none" id="btn-remove-file">
            <a class="btn btn-outline-google btn-icon border-0 cursor-pointer" aria-label="remove-file" title="Remove File" data-bs-toggle="tooltip" data-bs-placement="top">
              <i class="ti ti-trash icon"></i>
            </a>
          </div>
          <div id="file-upload-section" class="col-9 ms-2 pe-0 d-none">
            <input type="file" class="form-control" />
          </div>
        </div>
        {{-- Attachment file entry end --}}
        <div class="form-group mb-3 row">
          <label class="form-label col-3 col-form-label">Statement Date</label>
          <div class="col">
            <div class="input-group input-group-flat">
                <input type="text" class="form-control editable-field" placeholder="Statement Date" readonly>
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        </div>
        <div class="form-group mb-3 row">
          <label class="form-label col-3 col-form-label">Reference</label>
          <div class="col">
            <div class="input-group input-group-flat">
              <input type="text" class="form-control editable-field" placeholder="Reference" readonly>
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        </div>
        <div class="form-group mb-3 row">
          <label class="form-label col-3 col-form-label">Description</label>
          <div class="col">
            <div class="input-group input-group-flat">
              <textarea class="form-control editable-field" id="remarks-field" name="remarks" rows="2" placeholder="Remarks" readonly>Sample Description</textarea>
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        </div>
        <div class="form-group mb-3 row">
          <label class="form-label col-3 col-form-label">Remarks</label>
          <div class="col">
            <div class="input-group input-group-flat">
              <textarea class="form-control editable-field" id="remarks-field" name="remarks" rows="2" placeholder="Remarks" readonly>Sample remarks here Sample remarks here</textarea>
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        </div>
      </div>
      <div id="edit-buttons" class="modal-footer mb-3 d-none">
        <a class="cancel-edit btn flex-grow-1 ms-auto">Cancel Edit</a>
        <button id="form-submit-btn" class="btn btn-primary flex-grow-1 me-auto" type="submit">Save</button>
      </div>
    </form>
  {{-- </div> --}}
</div>

@push('scripts')
  <script type="text/javascript">
    // Toggling of View & Edit States of Bank Transaction Info
    $(document).ready(function() {
      // Handle the Edit Button click
      $('#edit-bank-entry').on('click', function() {
        // Toggle Transaction Date Input (from readonly to editable)
        $('.editable-field').prop('readonly', false); // Make input editable
        // Hide the Copy Button in Edit Mode
        $('.copy-button').addClass('d-none');
        // Show the Remove File Button (Initially Hidden)
        $('#btn-remove-file').removeClass('d-none');
        // Show the Save/Cancel Buttons
        $('#edit-buttons').removeClass('d-none');
        // Hide the Edit Button itself
        $(this).addClass('d-none');
        // Show the Cancel Edit Button
        $('.cancel-edit').removeClass('d-none');
        // Hide the Delete Button
        $('#btn-delete-bankentry').addClass('d-none');
        // Show the Save Button
        $('#btn-save-bankentry').removeClass('d-none');
      });

      // Handle the Cancel Button click
      $('.cancel-edit').on('click', function() {
        // Revert Transaction Date to Readonly
        $('.editable-field').prop('readonly', true); // Make input readonly again
        // Show the Copy Button in View Mode
        $('.copy-button').removeClass('d-none');
        // Hide the Remove File Button
        $('#btn-remove-file').addClass('d-none');
        // Show the Source Document Section
        $('#view-file-section').removeClass('d-none');
        // Hide the File Upload Section
        $('#file-upload-section').addClass('d-none');
        // Hide the Save/Cancel Buttons
        $('#edit-buttons').addClass('d-none');
        // Show the Edit Button again
        $('#edit-bank-entry').removeClass('d-none');
        // Hide the Cancel Edit Button
        $('.cancel-edit').addClass('d-none');
        // Show the Delete Button
        $('#btn-delete-bankentry').removeClass('d-none');
        // Hide the Save Button
        $('#btn-save-bankentry').addClass('d-none');
      });

      // Handle the Remove File Button click
      $('#btn-remove-file a').on('click', function(e) {
        e.preventDefault();
        // Hide the Source Document Section
        $('#view-file-section').addClass('d-none');
        // Show the File Upload Section
        $('#file-upload-section').removeClass('d-none');
        // Show the Remove File button
        $('#btn-remove-file').addClass('d-none');
      });
    });
  </script>
@endpush
