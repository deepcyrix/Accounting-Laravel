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
      <div class="col-8">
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
                          <td class="col-12 expitem-repeater m-0 pb-0 pt-2">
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
                                    <div class="col-4">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control expense_purpose" name="expense_purpose" value="{{ $pri->purpose }}" autocomplete="off" readonly>
                                        <label for="expense_purpose">Purpose <x-req /></label>
                                      </div>
                                    </div>
                                    <div class="col-4">
                                      <div class="form-floating mb-3">
                                        <select class="form-control vatselect" name="input_tax_type" required>
                                          <option value="" disabled selected>Select Type</option>
                                          <option value="cgne">Capital Goods not exceeding 1M</option>
                                          <option value="cge">Capital Goods exceeding 1M</option>
                                          <option value="dpg">Domestic Purchases of Goods</option>
                                          <option value="ig">Importation of Goods</option>
                                          <option value="dps">Domestic Purchase of Services</option>
                                          <option value="srn">Services Rendered by Non-Residents</option>
                                          <option value="oth">Others</option>
                                        </select>
                                        <label for="input_tax_type">Tax Input Type <x-req /></label>
                                      </div>
                                    </div>
                                    <div class="col-4">
                                      <div class="form-floating input-icon mb-3">
                                        <span class="input-icon-addon mt-3" style="width:10px;">
                                            ₱
                                          </span>
                                        <input type="number" class="form-control input_tax" name="input_tax" autocomplete="off" value="0.00">
                                        <label for="input_tax">Input Tax</label>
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
      <div class="col-4">
        <div class="card">
          <div class="card-body">
            <div class="invoice-calculations">
              <strong class="mb-1">Purchases on Current Transactions</strong>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="cgne" id="cgne" required>
                <span class="w-px-100">Capital Goods Not Exceeding 1M</span>
                <span class="fw-semibold ms-5 text-end" id="cgne_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="cge" id="cge" required>
                <span class="w-px-100">Capital Goods Exceeding 1M</span>
                <span class="fw-semibold ms-5 text-end" id="cge_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="dpg" id="dpg" required>
                <span class="w-px-100">Domestic Purchases of Goods</span>
                <span class="fw-semibold ms-5 text-end" id="dpg_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="ig" id="ig" required>
                <span class="w-px-100">Importation of Goods</span>
                <span class="fw-semibold ms-5 text-end" id="ig_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="dps" id="dps" required>
                <span class="w-px-100">Domestic Purchase of Services</span>
                <span class="fw-semibold ms-5 text-end" id="dps_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="srn" id="srn" required>
                <span class="w-px-100">Services Rendered by Non-Residents</span>
                <span class="fw-semibold ms-5 text-end" id="srn_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="oth" id="oth" required>
                <span class="w-px-100">Others</span>
                <span class="fw-semibold ms-5 text-end" id="oth_span">{{ monefy(0) }}</span>
              </div>
              <hr class="mb-3 mt-3" />
              <div class="d-flex justify-content-between mb-3">
                <input form="exp-form" type="hidden" value="0" name="total_purchases" id="total_purchases" required>
                <span class="w-px-100"><strong>Total Purchases</strong></span>
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" id="total_purchases_span">{{ monefy(0) }}</span>
              </div>
              <strong class="mb-1">Input Tax on Current Transactions</strong>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="cgne_it" id="cgne_it" required>
                <span class="w-px-100">Capital Goods Not Exceeding 1M</span>
                <span class="fw-semibold ms-5 text-end" id="cgne_it_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="cge_it" id="cge_it" required>
                <span class="w-px-100">Capital Goods Exceeding 1M</span>
                <span class="fw-semibold ms-5 text-end" id="cge_it_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="dpg_it" id="dpg_it" required>
                <span class="w-px-100">Domestic Purchases of Goods</span>
                <span class="fw-semibold ms-5 text-end" id="dpg_it_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="ig_it" id="ig_it" required>
                <span class="w-px-100">Importation of Goods</span>
                <span class="fw-semibold ms-5 text-end" id="ig_it_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="dps_it" id="dps_it" required>
                <span class="w-px-100">Domestic Purchase of Services</span>
                <span class="fw-semibold ms-5 text-end" id="dps_it_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="srn_it" id="srn_it" required>
                <span class="w-px-100">Services Rendered by Non-Residents</span>
                <span class="fw-semibold ms-5 text-end" id="srn_it_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <input form="exp-form" type="hidden" value="0" name="oth_it" id="oth_it" required>
                <span class="w-px-100">Others</span>
                <span class="fw-semibold ms-5 text-end" id="oth_it_span">{{ monefy(0) }}</span>
              </div>
              <hr class="mb-3 mt-3" />
              <div class="d-flex justify-content-between mb-3">
                <input form="exp-form" type="hidden" value="0" name="total_taxes" id="total_taxes" required>
                <span class="w-px-100"><strong>Total Input Tax</strong></span>
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" id="total_taxes_span">{{ monefy(0) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <input form="exp-form" type="hidden" value="0" name="grand_total" id="grand_total" required>
                <span class="w-px-100"><strong>Grand Total Purchases</strong></span>
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" id="grand_total_span">{{ monefy(0) }}</span>
              </div>
              @if($pr->tax_code_id)
              <div class="d-flex justify-content-end mb-2">
                <div class="d-inline">Less: Withholding Tax, if applicable (ATC Code: <strong>{{ $pr->taxCode->atc_entry }}</strong>)</div>
                <input form="exp-form" type="hidden" value="0" name="ewt" id="ewt">
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" id="ewt_span">{{ monefy(0) }}</span>
              </div>
              <hr class="mb-3 mt-3" />
              <div class="d-flex justify-content-between">
                <input form="exp-form" type="hidden" value="0" name="lewt_amt" id="lewt">
                <span class="w-px-100"><strong>Total Amount Purchase After Withholding Tax</strong></span>
                <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" id="lewt_span">{{ monefy(0) }}</span>
              </div>
              @endif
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