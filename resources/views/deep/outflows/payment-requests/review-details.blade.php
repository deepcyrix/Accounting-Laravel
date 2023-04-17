@if(auser()->type == 'deepend')
  @switch($pr->type)
    @case('ca')
    CA
    @break
    @case('pca')
      PCA
    @break
    @default
    <div class="row">
      <div class="col-9">
        <div class="card card-lg">
          <div class="card-body p-3">
            <div class="row mb-3" id="review-table">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">DOCUMENT REVIEW</h1>
              </div>
              <div class="col-3">
              </div>
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-12 lqitem-repeater m-0 pb-0 pt-2">
                          <div data-repeater-list="exp_item_group">
                            @foreach($pr->paymentRequestItems as $pri)
                            <div class="row repeater-field" data-repeater-item>
                              <input type="hidden" name="pri_id" value="{{ $pri->id }}">
                              <div class="col-md-12 col-12">
                                <div class="row mb-1">
                                  <div class="col-3">
                                    <div class="form-floating mb-3">
                                      <input type="text" class="form-control expense_code" name="expense_code" value="SD{{ $pri->code }}" autocomplete="off" readonly>
                                      <label for="expense_code">SD Code <x-req /></label>
                                    </div>
                                  </div>
                                  <div class="col-5">
                                    <div class="form-floating mb-3">
                                      <input type="text" class="form-control expense_item" name="expense_item" value="{{ $pri->name }}" autocomplete="off" readonly>
                                      <label for="expense_item">Budget Item <x-req /></label>
                                    </div>
                                  </div>
                                  <div class="col-4">
                                    <div class="form-floating input-icon mb-3">
                                      <span class="input-icon-addon mt-3" style="width:10px;">
                                          ₱
                                        </span>
                                      <input type="number" class="form-control expense_amt" name="expense_amt" value="{{ $pri->amt }}" autocomplete="off" readonly>
                                      <label for="expense_amt">Expense Amount <x-req /></label>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-8">
                                    <div class="form-floating mb-3">
                                      <span><strong>Purpose:</strong> {{ ucfirst($pri->purpose) }}</span>
                                    </div>
                                  </div>
                                  <div class="col-4">
                                    <div class="form-floating mb-3">
                                      <span><strong>VAT Type:</strong> {{ ucfirst($pri->type) }}</span>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              @if(!$loop->last)
                              <hr class="mb-2 mt-0">
                              @endif
                            </div>
                            @endforeach
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-3">
        <div class="card">
          <div class="card-body">
            <div class="invoice-calculations">
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">Total Amount</span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->paymentBreakdown->total) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">VAT Purchases</span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->paymentBreakdown->vatable) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">VAT Zero Rated</span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->paymentBreakdown->vatz) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">VAT Exempt</span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->paymentBreakdown->vatx) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">Subtotal Purchases</span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->paymentBreakdown->subtotal_purchases) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">VAT</span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->paymentBreakdown->vat) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">Not Qualified for VAT</span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->paymentBreakdown->nqv) }}</span>
              </div>
              <hr class="mb-3 mt-3" />
              <div class="d-flex justify-content-between mb-3">
                <span class="w-px-100"><strong>Total Amount Due for Non withholding Tax Agent</strong></span>
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">{{ monefy($pr->total_amt) }}</span>
              </div>
              <div class="d-flex justify-content-end mb-2">
                <div class="d-inline">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>{{ $pr->tax_code_id? $pr->taxCode->atc_entry : '' }}</strong>)</div>
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" id="ewt_span">{{ monefy($pr->paymentBreakdown->ewt) }}</span>
              </div>
              <hr class="mb-3 mt-3" />
              <div class="d-flex justify-content-between">
                <span class="w-px-100"><strong>Total Amount Due For Withholding Tax Agent</strong></span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->paymentBreakdown->total_lewt) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @break
  @endswitch
@endif