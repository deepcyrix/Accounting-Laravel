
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
                      name="date"
                      id="date"
                      required value="{{ date('Y-m-d') }}"
                      data-bind='value: date'>
                      @include('_partials.validation', [
                        'invalid' => 'enter date'
                      ])
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label required">Description</label>
                  <textarea class="form-control" id="description-field" name="desc" rows="2" placeholder="Description" required></textarea>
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
                  <input type="text" id="withdrawal-field" step="0.01" data-bind='value: withdrawal' class="maskedInput form-control" placeholder="Withdrawal" data-hidden-input="amount_withdrawal" required>
                  <input type="hidden" id="amount_withdrawal" name="withdrawal" />
                  @include('_partials.validation', [
                    'invalid' => 'enter amount to withdraw'
                  ])
                </div>
                <div class="mb-3" id="deposit-div" style="display: none;">
                  <label class="form-label text-green required">Deposit</label>
                  <input type="text" id="deposit-field" step="0.01" data-bind='value: deposit' class="maskedInput form-control" placeholder="Deposit" data-hidden-input="amount_deposit" required>
                  <input type="hidden" id="amount_deposit" name="deposit" />
                  @include('_partials.validation', [
                    'invalid' => 'enter amount to deposit'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label required">Running Balance</label>
                  <input type="text" step="0.01" id="balance-field" class="maskedInput form-control" placeholder="Balance" data-hidden-input="amount_balance" required>
                  <input type="hidden" id="amount_balance" name="balance" data-bind='value: balance' />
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
                @if($acct->isForeign())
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
                </div>
                <div class="mb-3">
                  <label class="form-label">Statement Date</label>
                  <div class="row mx-1">
                      <input type="date" class="form-control
                      @error('date') is-invalid @enderror"
                      name="date"
                      id="date"
                      required value="{{ date('Y-m-d') }}"
                      data-bind='value: date'>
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
                <!--div class="mb-3">
                  <label class="form-label">Related Document Type</label>
                  <select class="form-select" id="related-select" name="transaction_type">
                    <option value="">Choose...</option>
                    <option value="Invoice">Invoice</option>
                    <option value="OtherInflow">OtherInflow</option>
                    <option value="PaymentRequest">Payment Request</option>
                    <option value="BudgetAllocation">Budget Allocation</option>
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select related module type'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Related Document No.</label>
                  <select class="form-select select-code" id="related-code" name="transaction_code">
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select related module no.'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Related Document Type</label>
                  <select class="form-select" id="related-select" name="transaction_type">
                    <option value="">Choose...</option>
                    <option value="Invoice">Invoice</option>
                    <option value="OtherInflow">OtherInflow</option>
                    <option value="PaymentRequest">Payment Request</option>
                    <option value="BudgetAllocation">Budget Allocation</option>
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select related module type'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Related Document No.</label>
                  <select class="form-select select-code" id="related-code" name="transaction_code">
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select related module no.'
                  ])
                </div-->
                {{-- End of code block that needs to be removed --}}
                @endif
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