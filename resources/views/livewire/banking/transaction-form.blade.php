  <div class="modal modal-right large fade" id="addBankTrans" tabindex="-1" role="dialog" aria-hidden="true"
    wire:ignore
    data-bs-backdrop="static">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addBankTransLabel">
              Add Bank Transaction
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" class="needs-validation" novalidate id="update-form" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
            @csrf
            @method('PATCH')
            <input type="hidden" name="bank_account_id" id="account_id" value="{{ $bankAcct->id }}">
            <div>
              <input type="hidden" name="txntype" id="txntype">
              <div class="mb-3">
                <label class="form-label">Bank Code</label>
                <h4 class="bank_filter">{{ $bankAcct->bank_filter }}</h4>
              </div>
              <div class="mb-3">
                <label class="form-label required">Transaction Date</label>
                <div class="row mx-1">
                    <input type="date" class="form-control
                    @error('date') is-invalid @enderror"
                    name="transaction_date"
                    id="date"
                    required 
                    value="{{ date('Y-m-d') }}"
                    wire:model.blur='transaction_date'
                    {{-- data-bind='value: date' --}}
                    >
                    @include('_partials.validation', [
                      'invalid' => 'enter date'
                    ])
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label required">Description</label>
                <textarea class="form-control" id="description-field" name="description" rows="2" placeholder="Description" required></textarea>
                @include('_partials.validation', [
                  'invalid' => 'enter description'
                ])
              </div>
              <div class="mb-3">
                <label class="form-label">Reference ID</label>
                <input type="text" class="form-control" id="reference-field" name="reference" placeholder="Reference ID">
              </div>
                <div class="mb-3" id="withdrawal-div" style="display: none;">
                  <label class="form-label text-pink required">Withdrawal</label>
                  <input x-mask:dynamic="$money($input)"
                        step="0.01"
                        class="form-control"
                        placeholder="Withdrawal"
                        id="withdrawal-field"
                        name="withdrawal"
                        maxlength="26"
                        required
                        wire:model.blur="withdrawal"
                      >
                  @include('_partials.validation', [
                    'invalid' => 'enter amount to withdraw'
                  ])
                </div>
                <div class="mb-3" id="deposit-div" style="display: none;">
                  <label class="form-label text-green required">Deposit</label>
                  <input x-mask:dynamic="$money($input)"
                        step="0.01"
                        class="form-control"
                        placeholder="Deposit"
                        id="deposit-field"
                        name="deposit"
                        maxlength="26"
                        required
                        wire:model.blur="deposit"
                      >
                  @include('_partials.validation', [
                    'invalid' => 'enter amount to deposit'
                  ])
                </div>
              <div class="mb-3">
                <label class="form-label required">Running Balance</label>
                <input x-mask:dynamic="$money($input)"
                        step="0.01"
                        class="form-control"
                        placeholder="Balance"
                        id="balance-field"
                        name="balance"
                        maxlength="26"
                        required
                        wire:model.blur="running_balance"
                        readonly
                      >
                @include('_partials.validation', [
                  'invalid' => 'enter balance'
                ])
              </div>
              <div class="mb-3">
                <label class="form-label">Remarks</label>
                <textarea class="form-control" id="remarks-field" name="remarks" rows="2" placeholder="Remarks"></textarea>
              </div>
              {{-- <div class="mb-3">
                <label class="form-label">VAT Input</label>
                <input x-mask:dynamic="$money($input)"
                        step="0.01"
                        class="form-control"
                        placeholder="VAT Input"
                        id="vat-in-dis"
                        name="vat_input"
                        maxlength="26"
                      >
              </div>
              <div class="mb-3">
                <label class="form-label">VAT Output</label>
                <input x-mask:dynamic="$money($input)"
                        step="0.01"
                        class="form-control"
                        placeholder="VAT Output"
                        id="vat-out-dis"
                        name="vat_output"
                        maxlength="26"
                      >
              </div> --}}
              <div class="mb-3">
                <label class="form-label">Conversion Rate</label>
                <input x-mask:dynamic="$money($input)"
                        step="0.01"
                        class="form-control"
                        placeholder="Conversion Rate"
                        id="conversion-rate-field"
                        name="conversion_rate"
                        maxlength="26"
                      >
                @include('_partials.validation', [
                  'invalid' => 'enter conversion rate'
                ])
              </div>
              <hr />
              <div class="mb-3">
                <label class="form-label">Source Document</label>
                <input type="file" class="form-control" name="source_doc" accept="image/png, image/jpeg, .pdf">

                <p class="text-muted text-center my-2">
                  You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
                </p>

                <input 
                  type="text" 
                  id="document_link" 
                  name="document_link" 
                  class="form-control" 
                  placeholder="e.g https://drive.google.com/..." />
                <span class="text-muted text-center">Make sure the document link is accessible.</span>
              </div>
              <div class="mb-3">
                <label class="form-label" id="statement_date_label">Statement Date</label>
                <div class="row mx-1">
                    <input type="date" class="form-control
                    @error('date') is-invalid @enderror"
                    name="statement_date"
                    id="statement_date"
                    
                    {{-- data-bind='value: date' --}}
                    >
                    @include('_partials.validation', [
                      'invalid' => 'enter date'
                    ])
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">Reference</label>
                <input type="text" class="form-control" id="doc-reference-field" name="statement_reference" placeholder="Reference">
              </div>
              <div class="mb-3">
                <label class="form-label" id="statement_description_label">Description</label>
                <textarea class="form-control" id="doc-description-field" name="statement_description" rows="2" placeholder="Description"></textarea>
                @include('_partials.validation', [
                  'invalid' => 'enter description'
                ])
              </div>
              <div class="mb-4">
                <label class="form-label">Remarks</label>
                <textarea class="form-control" id="doc-remarks-field" name="statement_remarks" rows="2" placeholder="Remarks"></textarea>
              </div>
              {{-- !! Note !!: These fields needs to be removed in the bank transaction creation process --}}
              {{-- End of code block that needs to be removed --}}
            </div>
            <div class="modal-footer p-0">
              <button type="button" class="btn btn-light flex-grow-1 me-2"  data-bs-dismiss="modal">
                Cancel
              </button>
              <button type="submit" class="btn btn-primary flex-grow-1">
                Save
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

@push('modals-push')
  {{-- Alert Mismatch Modal: Modal for alerting users for Mismatch Balances in Reconciliation --}}
    <div class="modal modal-blur fade" id="modal-invalid-date" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-status bg-danger"></div>
          <div class="modal-body text-center py-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
            <h3>Warning: No Balance Found for the Selected Date.</h3>
            <div class="text-muted">
              <p>The system could not find a recorded balance for the selected date. Please review the transactions and ensure they are correctly entered before proceeding.</p>
              {{-- <p><b>Note:</b> The most recent valid date is [Something_variable].</p> --}}
            </div>
          </div>
          <div class="modal-footer">
            <div class="w-100">
              <div class="row">
                <div class="col">
                  <a href="#" class="btn w-100" data-bs-toggle="modal" data-bs-target="#addBankTrans"
                  onclick="Livewire.dispatch('reset_date')">
                    Go Back
                  </a>
                </div>
                <div class="col">
                  <a id="btn-confirmed-cancelrecon" href="#" class="btn btn-danger w-100" data-bs-toggle="modal"
                  data-bs-target="#addBankTrans">
                    Cancel Transaction Form
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  {{-- Alert Mismatch Modal End --}}

  {{-- Alert Mismatch Modal: Modal for alerting users for Mismatch Balances in Reconciliation --}}
    <div class="modal modal-blur fade" id="modal-invalid-date-reconciled" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-status bg-danger"></div>
          <div class="modal-body text-center py-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
            <h3>Warning: No Balance Found for the Selected Date.</h3>
            <div class="text-muted">
              <p>The system could not find a recorded balance for the selected date. Please review the transactions and ensure they are correctly entered before proceeding.</p>
              {{-- <p><b>Note:</b> The most recent valid date is [Something_variable].</p> --}}
            </div>
          </div>
          <div class="modal-footer">
            <div class="w-100">
              <div class="row">
                <div class="col">
                  <a href="#" class="btn w-100" data-bs-toggle="modal" data-bs-target="#addBankTrans"
                  onclick="Livewire.dispatch('reset_date')">
                    Go Back
                  </a>
                </div>
                <div class="col">
                  <a id="btn-confirmed-cancelrecon" href="#" class="btn btn-danger w-100" data-bs-toggle="modal"
                  data-bs-target="#addBankTrans">
                    Cancel Transaction Form
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  {{-- Alert Mismatch Modal End --}}
@endpush


@push('scripts')
  <script>
    function toggleWithdrawal(){
      $('#withdrawal-div').show();
      $('#deposit-div').hide();
      $('#addBankTransLabel').text('Add Withdrawal Transaction');
      $('#txntype').val('withdrawal');
      $("#withdrawal-field").prop('required',true);
      $("#deposit-field").prop('required',false);
    }
    function toggleDeposit(){
      $('#withdrawal-div').hide();
      $('#deposit-div').show();
      $('#addBankTransLabel').text('Add Deposit Transaction');
      $('#txntype').val('deposit');
      $("#withdrawal-field").prop('required',false);
      $("#deposit-field").prop('required',true);
    }
  </script>
  <script>
    $(document).on('click', '.store-record', function () {
      var url = route('portal.bank-transactions.store');
      $('input[name="_method"]').val('POST'); //Remove PATCH method
      $('#update-form').attr('action',url);
      $('#date').attr('readonly',false);

      //Clears out the whole inputs in the form
      $(':input','#update-form')
        .not(':button, :submit, :reset, :hidden')
        .val('')
        .prop('checked', false)
        .prop('selected', false);

      $("#description-field").val('');
      $("#remarks-field").val('');
      $("#reference-field").val('');

      $('#deposit-field').val('').trigger('input');
      $('#withdrawal-field').val('').trigger('input');
      $('#amount_withdrawal').val('');
      $('#balance-field').val(null);
      $('#vat-in-dis').val(null).trigger('input');
      $('#vat-out-dis').val(null).trigger('input');
      $('#amount_deposit').val('');
      $('#amount_balance').val('');
      $('#related-select').val('').trigger('change');
      $('#related-code').val('').trigger('change');
      Livewire.dispatch('reset');
      // $('#conversion-rate-field').val('').trigger('input');
    });
  </script>

  <script>
    $(document).ready(function() {
      // When the source document changes
      $('input[name="source_doc"]').on('change', function() {
          var sourceDoc = $(this).val();
          var documentLink = $('input[name="document_link"]').val();

          if (sourceDoc || documentLink) {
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

      $('input[name="document_link"]').on('change', function() {
        var sourceDoc = $('input[name="source_doc"]').val();
        var documentLink = $(this).val();

        if (sourceDoc || documentLink) {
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

  <script>
    document.addEventListener('livewire:init', function () {
        Livewire.on('input_event', function() {
            let inputField = document.getElementById('balance-field');
            // Set a timeout to ensure the value is fully populated
            setTimeout(() => {
                inputField.dispatchEvent(new Event('input', {
                    bubbles: true,
                    cancelable: true,
                }));
            }, 400);
        });
        Livewire.on('invalid_date', function(){
          $('#addBankTrans').modal('hide');
          $('#modal-invalid-date').modal('show');
        });
        Livewire.on('invalid_date_reconciled', function(){
          $('#addBankTrans').modal('hide');
          $('#modal-invalid-date-reconciled').modal('show');
        });
    });
  </script>
@endpush
