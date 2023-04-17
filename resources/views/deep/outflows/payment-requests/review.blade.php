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
            <form id="exp-form" action="{{ route('deep.payment-requests.review', $cipher) }}" method="POST" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="cipher" value="{{ $cipher }}">
              <div class="row mb-3" id="review-table">
                <div class="col-3">
                </div>
                <div class="col-6 text-center">
                  <h1 style="font-weight:800">FOR REVIEW</h1>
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
                                        <input type="text" class="form-control expense_purpose" name="expense_purpose" value="{{ $pri->purpose }}" autocomplete="off" readonly>
                                        <label for="expense_purpose">Purpose <x-req /></label>
                                      </div>
                                    </div>
                                    <div class="col-4">
                                      <div class="form-floating mb-3">
                                        <select class="form-control vatselect" name="expense_vat_type" required>
                                          <option value="" disabled selected>Select Type</option>
                                          <option value="vatable">VAT Purchases</option>
                                          <option value="vatz">VAT Zero Rated</option>
                                          <option value="vatx">VAT Exempt</option>
                                          <option value="nqv">Non-VAT</option>
                                        </select>
                                        <label for="expense_type">Expense VAT <x-req /></label>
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
            </form>
          </div>
        </div>
      </div>
      <div class="col-3">
        <div class="card">
          <div class="card-body">
            <div class="invoice-calculations">
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">Total Amount</span>
                <span class="fw-semibold ms-5 text-end">{{ monefy($pr->total_amt) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" name="vatable" id="vatable">
                <span class="w-px-100">VAT Purchases</span>
                <span class="fw-semibold ms-5 text-end" id="vatable_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" name="vatz" id="vatz">
                <span class="w-px-100">VAT Zero Rated</span>
                <span class="fw-semibold ms-5 text-end" id="vatz_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" name="vatx" id="vatx">
                <span class="w-px-100">VAT Exempt</span>
                <span class="fw-semibold ms-5 text-end" id="vatx_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" name="subpurchases" id="subpurchases">
                <span class="w-px-100">Subtotal Purchases</span>
                <span class="fw-semibold ms-5 text-end" id="subpurchases_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" name="vat" id="vat">
                <span class="w-px-100">VAT</span>
                <span class="fw-semibold ms-5 text-end" id="vat_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" name="nqv" id="nqv">
                <span class="w-px-100">Not Qualified for VAT</span>
                <span class="fw-semibold ms-5 text-end" id="nqv_span">{{ monefy(0) }}</span>
              </div>
              <hr class="mb-3 mt-3" />
              <div class="d-flex justify-content-between mb-3">
                <input form="exp-form" type="hidden" name="total" value="{{ $pr->total_amt }}">
                <span class="w-px-100"><strong>Total Amount Due for Non withholding Tax Agent</strong></span>
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">{{ monefy($pr->total_amt) }}</span>
              </div>
              <input form="exp-form" type="hidden" data-bind="value: percentTotal()">
              <div class="d-flex justify-content-end mb-2">
                <div class="d-inline">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>{{ $pr->tax_code_id? $pr->taxCode->atc_entry : '' }}</strong>)</div>
                <input form="exp-form" type="hidden" name="ewt" id="ewt">
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" id="ewt_span">{{ monefy(0) }}</span>
              </div>
              <hr class="mb-3 mt-3" />
              <div class="d-flex justify-content-between">
                <input form="exp-form" type="hidden" name="lewt_amt" id="lewt" required>
                <span class="w-px-100"><strong>Total Amount Due For Withholding Tax Agent</strong></span>
                <span class="fw-semibold ms-5 text-end" id="lewt_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-grid mt-2">
                <button form="exp-form" type="submit" class="btn btn-outline-primary">Submit</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @break
  @endswitch
@endif