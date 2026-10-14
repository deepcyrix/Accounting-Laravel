@php
  $pbd = $pr->paymentBreakdown;
  $symbol = getCurrencySymbol();
@endphp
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
                        @foreach($pr->projectCashAdvance->liquidations as $lq)
                        <div class="row repeater-field" data-repeater-item>
                          <input type="hidden" name="pri_id" value="{{ $lq->id }}">
                          <div class="col-md-12 col-12">
                            <div class="row mb-1">
                              <div class="col-3">
                                <div class="form-floating mb-3">
                                  <input type="text" class="form-control expense_code" name="expense_code" value="SD{{ $lq->code }}" autocomplete="off" readonly>
                                  <label for="expense_code">SD Code <x-req /></label>
                                </div>
                              </div>
                              <div class="col-5">
                                <div class="form-floating mb-3">
                                  <input type="text" class="form-control expense_item" name="expense_item" value="{{ $lq->budget_item }}" autocomplete="off" readonly>
                                  <label for="expense_item">Budget Item <x-req /></label>
                                </div>
                              </div>
                              <div class="col-4">
                                <div class="form-floating input-icon mb-3">
                                  <span class="input-icon-addon mt-3" style="width:10px;">
                                      {{ getCurrencySymbol() }}
                                    </span>
                                  <input type="number" class="form-control expense_amt" name="expense_amt" value="{{ $lq->budget_amt }}" autocomplete="off" readonly>
                                  <label for="expense_amt">Expense Amount <x-req /></label>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-4">
                                <div class="form-floating mb-3">
                                  <span><strong>Purpose:</strong> {{ ucfirst($lq->purpose) }}</span>
                                </div>
                              </div>
                              <div class="col-4">
                                <div class="form-floating mb-3">
                                  <span><strong>Input Tax Type:</strong> {{ inputTaxType($lq->input_tax_type) }}</span>
                                </div>
                              </div>
                              <div class="col-4">
                                <div class="form-floating mb-3">
                                  <span><strong>Input Tax:</strong> {{ monefy($lq->input_tax, getCurrencySymbol()) }}</span>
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
          <strong class="mb-1">Purchases on Current Transactions</strong>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Capital Goods Not Exceeding 1M</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->cgne, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Capital Goods Exceeding 1M</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->cge, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Domestic Purchases of Goods</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->dpg, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Importation of Goods</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->ig, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Domestic Purchase of Services</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->dps, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Services Rendered by Non-Residents</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->srn, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Others</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->oth, $symbol) }}</span>
          </div>
          <hr class="mb-3 mt-3" />
          <div class="d-flex justify-content-between mb-3">
            <span class="w-px-100"><strong>Total Purchases</strong></span>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">{{ monefy($pbd->total_purchases, $symbol) }}</span>
          </div>
          <strong class="mb-1">Input Tax on Current Transactions</strong>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Capital Goods Not Exceeding 1M</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->cgne_it, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Capital Goods Exceeding 1M</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->cge_it, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Domestic Purchases of Goods</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->dpg_it, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Importation of Goods</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->ig_it, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Domestic Purchase of Services</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->dps_it, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Services Rendered by Non-Residents</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->srn_it, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Others</span>
            <span class="fw-semibold ms-5 text-end">{{ monefy($pbd->oth_it, $symbol) }}</span>
          </div>
          <hr class="mb-3 mt-3" />
          <div class="d-flex justify-content-between mb-3">
            <span class="w-px-100"><strong>Total Input Tax</strong></span>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">{{ monefy($pbd->total_taxes, $symbol) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span class="w-px-100"><strong>Grand Total Purchases</strong></span>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">{{ monefy($pbd->grand_total, $symbol) }}</span>
          </div>
          @if($pr->tax_code_id)
          <div class="d-flex justify-content-end mb-2">
            <div class="d-inline">Less: Withholding Tax, if applicable (ATC Code: <strong>{{ $pr->taxCode->atc_entry }}</strong>)</div>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">{{ monefy($pbd->ewt_amt, $symbol) }}</span>
          </div>
          <hr class="mb-3 mt-3" />
          <div class="d-flex justify-content-between">
            <span class="w-px-100"><strong>Total Amount Purchase After Withholding Tax</strong></span>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">{{ monefy($pbd->total_lewt_amt, $symbol) }}</span>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
