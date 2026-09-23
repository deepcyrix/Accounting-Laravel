<div>
  <div>
    <div class="d-flex align-items-center border-bottom mb-3">
      <h4 class="card-title">Bank Transaction Entry</h4>
      <div class="ms-auto mb-3">
        @if ($state == 'readonly')
          <button id="edit-bank-entry" class="btn btn-sm-new-variation px-2 me-1" type="button"
            {{-- data-bs-toggle="modal" data-bs-target="#addBankTrans" --}}
            onclick="Livewire.dispatch('editModeForm')"
          >
            <i class="ti ti-edit fs-4 me-1 pe-0"></i> Edit
          </button>
          @if($bank_transaction)
            <button id="btn-delete-bankentry" class="btn btn-sm-new-variation btn-danger px-2" type="button"
            @if($bank_transaction?->recon_status == 'reconciled')
            disabled
            @else
            data-bs-toggle="modal"
            data-bs-target="#entity-delete"
            data-url="{{ route(userside(). '.bank-transactions.destroy', $bank_transaction?->id)}}"
            @endif
            >
              <i class="ti ti-trash fs-4 me-1 pe-0"></i> Delete
            </button>
          @endif
        @endif

        @if ($state == 'edit')
          <button id="" class="cancel-edit btn btn-sm-new-variation px-2 me-1" type="button"
          onclick="Livewire.dispatch('readMode')">
            Cancel Edit
          </button>
          <button id="btn-save-bankentry" class="btn btn-sm-new-variation btn-primary px-2 me-1" type="button">
            <i class="ti ti-check fs-4 me-1 pe-0"></i> Save
          </button>
        @endif
      </div>
    </div>
    <form action="{{ route(userSide(). '.bank-transactions.update', encrypt($bank_transaction?->code)) }}" class="needs-validation" novalidate id="update-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      @php
        $type = 'deposit';
        if ($bank_transaction?->deposit > 0)
        {
          $type = 'deposit';
        }
        if ($bank_transaction?->withdrawal > 0)
        {
          $type = 'withdrawal';
        }
      @endphp
      <input type="hidden" name="txntype" id="txntype" value="{{ $type }}">
      <input type="hidden" name="bank_account_id" id="account_id" value="{{ $bankAcct->id }}">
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
            <div class="col">
              <div class="fs-autogen">
                {{ date('M d, Y', strtotime($bank_transaction?->date)) }}
                <a class="copy-button link-secondary cursor-pointer text-decoration-none" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label required">Description</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <textarea wire:model.blur="description" class="form-control editable-field" id="description-field" name="description" rows="2" placeholder="Description" {{ $state == 'readonly' ? 'readonly' : '' }} required>{{ $bank_transaction?->desc }}</textarea>
            @include('_partials.validation', [
              'invalid' => 'enter description'
            ])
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
            <input type="text"
              class="form-control editable-field"
              placeholder="Reference ID"
              {{-- value="{{ $bank_transaction?->reference }}"  --}}
              {{ $state == 'readonly' ? 'readonly' : '' }}
              wire:model.blur="reference"
              >
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row">
        @if ($bank_transaction?->withdrawal > 0)
          <label class="text-pink form-label col-3 col-form-label required">Withdrawal</label>
          <div class="col">
            <div class="input-group input-group-flat">
              <input type="text"
                x-mask:dynamic="$money($input)"
                class="form-control editable-field text-pink fw-bold"
                {{-- value="{{ format2Dec($bank_transaction->withdrawal) }}"  --}}
                placeholder="Withdrawal"
                name="withdrawal"
                maxlength="26"
                {{ $state == 'readonly' ? 'readonly' : '' }}
                @if ($bank_transaction?->recon_status == 'reconciled')
                  readonly
                @endif
                required
                onblur="dispatchUpdateWithdrawal(this.value)"
                wire:model.blur="withdrawal"
                >
              @include('_partials.validation', [
                  'invalid' => 'enter amount to withdraw'
                ])
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        @endif
        @if ($bank_transaction?->deposit > 0)
          <label class="text-green form-label col-3 col-form-label required">Deposit</label>
          <div class="col">
            <div class="input-group input-group-flat">
              <input type="text"
                x-mask:dynamic="$money($input)"
                class="form-control editable-field text-green fw-bold"
                {{-- value="{{ format2Dec($bank_transaction->deposit) }}"  --}}
                placeholder="Deposit"
                name="deposit"
                id="deposit-field"
                maxlength="26"
                {{ $state == 'readonly' ? 'readonly' : '' }}
                @if ($bank_transaction?->recon_status == 'reconciled')
                  readonly
                @endif
                required
                onblur="dispatchUpdateDeposit(this.value)"
                wire:model.blur="deposit"
                >
              @include('_partials.validation', [
                'invalid' => 'enter amount to deposit'
              ])
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        @endif
      </div>
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label required">Running Balance</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text"
              x-mask:dynamic="$money($input)"
              class="form-control editable-field"
              {{-- value="{{ format2Dec($bank_transaction?->balance) }}"  --}}
              placeholder="Running Balance"
              id="balance-field"
              name="balance"
              maxlength="26"
              @if ($bank_transaction?->recon_status == 'reconciled')
                readonly
              @endif
              {{ $state == 'readonly' ? 'readonly' : '' }}
              {{-- onblur="Livewire.dispatch('updateRunningBalance')" --}}
              wire:model.blur="running_balance"
              >
            @include('_partials.validation', [
              'invalid' => 'enter balance'
            ])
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
            <textarea wire:model.blur="remarks" class="form-control editable-field" id="remarks-field" name="remarks" rows="2" placeholder="Remarks" {{ $state == 'readonly' ? 'readonly' : '' }}>{{ $bank_transaction?->remarks }}</textarea>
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
          <div class="fs-autogen">
            @php
              if ($bank_transaction?->data_source == 'manual') {
                $data_source = 'Manual Input';
              }
              else{
                $data_source = 'System Generated';
              }
            @endphp
            {{ $data_source }}
          </div>
        </div>
      </div>
      <div class="form-group mb-3 row d-flex align-items-center">
        <label class="form-label col-3 col-form-label">Recon Status</label>
        <div class="col">
          @if ($bank_transaction?->recon_status == 'unreconciled')
            <div class="fs-autogen text-yellow fw-500">Unreconciled</div>
          @elseif ($bank_transaction?->recon_status == 'reconciled')
            <div class="fs-autogen text-success fw-500">Reconciled</div>
          @endif
        </div>
      </div>
      {{-- <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label">VAT Input</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text"
              x-mask:dynamic="$money($input)"
              step="0.01"
              id="vat-in-dis"
              class="maskedInput form-control editable-field"
              placeholder="VAT Input"
              name="vat_input"
              {{ $state == 'readonly' ? 'readonly' : '' }}
              wire:model.blur="vat_input"
              >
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
            <input type="text" step="0.01" id="vat-out-dis"
              class="maskedInput form-control editable-field"
              placeholder="VAT Output"
              name="vat_output"
              {{ $state == 'readonly' ? 'readonly' : '' }}
              wire:model.blur="vat_output"
            >
            <span class="input-group-text">
              <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                <i class="ti ti-files fs-3"></i>
              </a>
            </span>
          </div>
        </div>
      </div> --}}
      <div class="form-group mb-3 row">
        <label class="form-label col-3 col-form-label">Conversion Rate</label>
        <div class="col">
          <div class="input-group input-group-flat">
            <input type="text"
              class="form-control editable-field"
              name="conversion_rate"
              placeholder="Conversion Rate"
              {{ $state == 'readonly' ? 'readonly' : '' }}
              {{-- value="{{ $bank_transaction?->vat_output !== null ? format2Dec($bank_transaction?->conversion_rate) : '' }}" --}}
              wire:model.blur="conversion_rate"
            >
            @include('_partials.validation', [
                  'invalid' => 'enter conversion rate'
                ])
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
          <div class="fs-autogen">{{ date('M d, Y h:i A', strtotime($bank_transaction?->created_at)) }}</div>
        </div>
      </div>
      <div class="form-group mb-3 row d-flex align-items-center">
        <label class="form-label col-3 col-form-label">Added By</label>
        <div class="col">
          <div class="fs-autogen">{{ $bank_transaction?->creator->full_name }}</div>
        </div>
      </div>
      <hr />
      <div class="sourcedoc-section mb-4">
        @php
          $statement = null;
        @endphp
        @if ($bank_transaction?->bankStatements->count() > 0)
          @php
            $statement = $bank_transaction?->bankStatements->first();
          @endphp
        @endif
        <h4>Source Document</h4>
        {{-- Attachment file entry start --}}
        <div class="row d-flex align-items-center mb-3">
          @if ($statement?->attachments()->count() > 0)
            @if ($file_state == 'retain')
              <!-- Uploaded File -->
              @if ($statement->filepath())
                <div id="view-file-section" class="col-9 ms-3 p-0">
                  <a id="source-doc" href="{{ route('portal.media-files.retrieve', $statement?->attachmentFormFile->uuid) }}" target="_blank" class="card-link card card-sm">
                    <div class="card-body bg-primary-lt p-2">
                      <div class="row align-items-center">
                        <div class="col-auto">
                          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
                        </div>
                        <div class="d-flex col ps-1">
                          <div class="">
                            <div class="fw-bold text-muted fs-4">Bank Statement File</div>
                            <div class="text-primary fs-5">
                              {{-- some_sample_filename.pdf --}}
                              {{ $statement?->attachmentFormFile->name }}
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </a>
                </div>
              @endif

              <!-- Document Link -->
              @if ($statement->document_link)
                <div id="view-file-section" class="col-9 ms-3 p-0">
                  <a id="source-doc" href="{{ $statement->document_link }}" target="_blank" class="card-link card card-sm">
                    <div class="card-body bg-primary-lt p-2">
                      <div class="row align-items-center">
                        <div class="col-auto">
                          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-link icon"></i></span>
                        </div>
                        <div class="d-flex col ps-1">
                          <div class="">
                            <div class="fw-bold text-muted fs-4">Bank Statement Link</div>
                            <div class="text-primary fs-5">
                              {{-- some_sample_filename.pdf --}}
                              {{ $statement?->attachmentFormFile->name }}
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </a>
                </div>
              @endif
            @endif
            @if ($state == 'edit')
              @if ($file_state == 'retain')
                <div class="col-auto" id="btn-remove-file">
                  <a class="btn btn-outline-google btn-icon border-0 cursor-pointer"
                    aria-label="remove-file"
                    title="Replace File"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    onclick="Livewire.dispatch('replaceFile')"
                    >
                    <i class="ti ti-repeat icon"></i>
                  </a>
                </div>
              @endif
              @if ($file_state == 'replace')
                <div id="file-upload-section" class="col-9 ms-2 pe-0">
                  <input type="file" class="form-control" name="source_doc" accept="image/png, image/jpeg, .pdf"/>

                  <p class="text-muted text-center my-2">
                    You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
                  </p>

                  <input
                    type="text"
                    id="document_link"
                    name="document_link"
                    class="form-control"
                    placeholder="e.g https://drive.google.com/..."
                    value="{{ $statement->attachmentFormFile->document_link }}"
                    />
                  <span class="text-muted text-center">Make sure the document link is accessible.</span>
                </div>
              @endif
            @endif
          @endif
          @if ($statement?->attachments()->count() == 0 && $state == 'edit')
            <div id="file-upload-section" class="col-9 ms-2 pe-0">
              <input type="file" class="form-control" name="source_doc" accept="image/png, image/jpeg, .pdf"/>

              <p class="text-muted text-center my-2">
                You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
              </p>

              <input
                type="text"
                id="document_link"
                name="document_link"
                class="form-control"
                placeholder="e.g https://drive.google.com/..."
                />
              <span class="text-muted text-center">Make sure the document link is accessible.</span>
            </div>
          @endif
        </div>
        {{-- Attachment file entry end --}}
        <div class="form-group mb-3 row">
          <label class="form-label col-3 col-form-label" id="statement_date_label">Statement Date</label>
          <div class="col">
            <div class="input-group input-group-flat">
                <input type="date"
                  class="form-control editable-field"
                  placeholder="Statement Date" {{ $state == 'readonly' ? 'readonly' : '' }}
                  name="statement_date"
                  value="{{ $statement?->date !== null ? date('Y-m-d', strtotime($statement?->date)) : '' }}"
                  wire:model.blur="statement_date"
                >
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
              <input type="text"
                class="form-control editable-field"
                placeholder="Reference" {{ $state == 'readonly' ? 'readonly' : '' }}
                name="statement_reference"
                value="{{ $statement?->ref }}"
                wire:model.blur="statement_reference"
              >
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        </div>
        <div class="form-group mb-3 row">
          <label class="form-label col-3 col-form-label"id="statement_description_label">Description</label>
          <div class="col">
            <div class="input-group input-group-flat">
              <textarea wire:model.blur="statement_description" class="form-control editable-field" id="statement-description-field" name="statement_description" rows="2" placeholder="Description" {{ $state == 'readonly' ? 'readonly' : '' }}>{{ $statement?->description }}</textarea>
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
              <textarea wire:model.blur="statement_remarks" class="form-control editable-field" id="statement-remarks-field" name="statement_remarks" rows="2" placeholder="Remarks" {{ $state == 'readonly' ? 'readonly' : '' }}>{{ $statement?->remarks }}</textarea>
              <span class="input-group-text">
                <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
                  <i class="ti ti-files fs-3"></i>
                </a>
              </span>
            </div>
          </div>
        </div>
      </div>
      @if ($state == 'edit')
        <div id="edit-buttons" class="modal-footer mb-3">
          <a class="cancel-edit btn flex-grow-1 ms-auto"
            onclick="Livewire.dispatch('readMode')">
            Cancel Edit
          </a>
          <button id="form-submit-btn" class="btn btn-primary flex-grow-1 me-auto" type="submit">Save</button>
        </div>
      @endif
    </form>
  </div>
</div>

@push('scripts')
  <script type="text/javascript">
    $(document).ready(function() {
      $(document).on('click', '#btn-save-bankentry', function() {
        document.getElementById('form-submit-btn').click();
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
  <script>
    $(document).ready(function() {
      // When the source document changes
      $('input[name="source_doc"]').on('change', function() {
        var sourceDoc = $(this).val();

        if (sourceDoc) {
          $('textarea[name="statement_description"]').attr('required', true);
          $('#statement_description_label').addClass('required');

          $('input[name="statement_date"]').attr('required', true);
          $('#statement_date_label').addClass('required');
        } else {
          $('textarea[name="statement_description"]').removeAttr('required');
          $('#statement_description_label').removeClass('required');

          $('input[name="statement_date"]').removeAttr('required');
          $('#statement_date_label').removeClass('required');
        }
      });
    });
  </script>

  {{-- JS Livewire Related --}}
  <script>
    function dispatchUpdateDeposit(value) {
        Livewire.dispatch('updateDeposit', [value]);
    }

    function dispatchUpdateWithdrawal(value) {
        Livewire.dispatch('updateWithdrawal', [value]);
    }
  </script>
@endpush
