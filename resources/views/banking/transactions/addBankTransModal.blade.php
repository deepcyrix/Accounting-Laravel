@push('modals-push')
  <div class="modal modal-right large fade" id="addBankTrans" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addBankTransLabel">Add Bank Transaction</h5>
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
                    required value="{{ date('Y-m-d') }}"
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
                <input type="text" id="withdrawal-field" step="0.01" class="maskedInput form-control" placeholder="Withdrawal" data-hidden-input="amount_withdrawal" required>
                <input type="hidden" id="amount_withdrawal" name="withdrawal" />
                @include('_partials.validation', [
                  'invalid' => 'enter amount to withdraw'
                ])
              </div>
              <div class="mb-3" id="deposit-div" style="display: none;">
                <label class="form-label text-green required">Deposit</label>
                {{-- <input x-mask:dynamic="$money($input)"
                      step="0.01"
                      class="form-control"
                      placeholder="Deposit"
                      id="deposit-field"
                      name="deposit"
                      required
                    > --}}
                <input type="text" id="deposit-field" step="0.01" class="maskedInput form-control" placeholder="Deposit" data-hidden-input="amount_deposit" required>
                <input type="hidden" id="amount_deposit" name="deposit" />
                @include('_partials.validation', [
                  'invalid' => 'enter amount to deposit'
                ])
              </div>
              <div class="mb-3">
                <label class="form-label required">Running Balance</label>
                <input type="text" step="0.01" id="balance-field" class="maskedInput form-control" placeholder="Balance" data-hidden-input="amount_balance" required>
                <input type="hidden" id="amount_balance" name="balance" />
                @include('_partials.validation', [
                  'invalid' => 'enter balance'
                ])
              </div>
              <div class="mb-3">
                <label class="form-label">Remarks</label>
                <textarea class="form-control" id="remarks-field" name="remarks" rows="2" placeholder="Remarks"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">VAT Input</label>
                <input type="text" step="0.01" id="vat-in-dis" class="maskedInput form-control" placeholder="VAT Input" data-hidden-input="vat_input">
                <input type="hidden" id="vat_input" name="vat_input" />
              </div>
              <div class="mb-3">
                <label class="form-label">VAT Output</label>
                <input type="text" step="0.01" id="vat-out-dis" class="maskedInput form-control" placeholder="VAT Output" data-hidden-input="vat_output">
                <input type="hidden" id="vat_output" name="vat_output" />
              </div>
              <div class="mb-3">
                <label class="form-label">Conversion Rate</label>
                <input type="text" step="0.01" id="conversion-rate-field" class="maskedInput form-control" placeholder="Conversion Rate" data-hidden-input="conversion_rate">
                <input type="hidden" id="conversion_rate" name="conversion_rate" />
                @include('_partials.validation', [
                  'invalid' => 'enter conversion rate'
                ])
              </div>
              <hr />
              <div class="mb-3">
                <label class="form-label">Source Document</label>
                <input type="file" class="form-control" name="source_doc[]" multiple max="5" accept="image/png, image/jpeg, .pdf">
                <p class="text-muted form-text">
                  You can upload up to 5 files.
                </p>
              </div>
              <div class="mb-3">
                <label class="form-label">Statement Date</label>
                <div class="row mx-1">
                    <input type="date" class="form-control
                    @error('date') is-invalid @enderror"
                    name="statement_date"
                    id="statement_date"
                    required value="{{ date('Y-m-d') }}"
                    {{-- data-bind='value: date' --}}
                    >
                    @include('_partials.validation', [
                      'invalid' => 'enter date'
                    ])
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">Reference</label>
                <input type="text" class="form-control" id="doc-reference-field" name="reference" placeholder="Reference">
              </div>
              <div class="mb-3">
                <label class="form-label required">Description</label>
                <textarea class="form-control" id="doc-description-field" name="desc" rows="2" placeholder="Description" required></textarea>
                @include('_partials.validation', [
                  'invalid' => 'enter description'
                ])
              </div>
              <div class="mb-4">
                <label class="form-label">Remarks</label>
                <textarea class="form-control" id="doc-remarks-field" name="remarks" rows="2" placeholder="Remarks"></textarea>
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
      // $('#conversion-rate-field').val('{{ $conversionRate }}').trigger('input');
    });
  </script>
@endpush