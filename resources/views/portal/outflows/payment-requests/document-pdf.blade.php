
<style>
  <style>
  #tbl-info td:nth-child(2) {
      word-break: break-word;
  }
  #prf-body td {
      white-space: normal !important;
      word-break: break-word;
      overflow-wrap: break-word;
  }
    #tbl-exp-breakdown {
    width: 100%;
    border-collapse: collapse;
    table-layout: auto;
  }

  #tbl-exp-breakdown th,
  #tbl-exp-breakdown td {
    vertical-align: top;
    border: 1px solid #ccc;
  }

  #tbl-exp-breakdown th:nth-child(2),
  #tbl-exp-breakdown td:nth-child(2),
  #tbl-exp-breakdown th:nth-child(3),
  #tbl-exp-breakdown td:nth-child(3) {
    max-width: 100px;
    white-space: normal;
    word-break: break-word;
    overflow-wrap: break-word;
  }

  #tbl-exp-breakdown th:nth-child(1),
  #tbl-exp-breakdown td:nth-child(1),
  #tbl-exp-breakdown th:nth-child(4),
  #tbl-exp-breakdown td:nth-child(4) {
    white-space: nowrap;
    max-width: 100px;

  }

  #tbl-exp-breakdown td:nth-child(4) {
    text-align: right;
  }
  .table-responsive {
    overflow-x: auto;
  }


</style>

<div id="outflows-doc" class="doc-preview card border-0 mb-3">
  <div id="form-printable" class="card-body">
    @include('_partials.displays.org-info', ['organization' => $organization])


    <section id="doc-title">
      <h1 class="text-center">PAYMENT REQUEST FORM</h1>
      <div id="doc-id" class="text-center mb-3"><strong>PRF No. <u>{{ $pr->code }}</u></strong></div>
    </section>

    <section id="prf-body" class="outflow-body px-5">
      <div class="table-responsive px-2">
        <table id="tbl-info" class="table table-vcenter mb-3">
          <tbody>
            @if ($pr->code_optional)
              <tr class="row">
                <td class="col-3"><label class="form-label mb-0">Reference Code:</label></td>
                <td class="col-9">
                  {{ $pr->code_optional }}
                </td>
              </tr>
            @endif
            @if($pr->type == 'ca' || $pr->type == 'pca')
              @if($pr->type == 'ca' && $pr->cashAdvance)
                <tr class="row">
                  <td class="col-3"><label class="form-label mb-0">Related CALF Entry:</label></td>
                  <td class="col-9">
                    <input type="hidden" name="cash_advance_id" value="{{ $pr->cashAdvance?->id }}">
                    <a id="cash-advance-link" href="{{ route('portal.cash-advances.show', encrypt($pr->cashAdvance?->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $pr->cashAdvance?->code }}</a>
                  </td>
                </tr>
              @endif
              @if ($pr->type == 'ca' && !$pr->cashAdvance)
                <tr class="row">
                  <td class="col-3"><label class="form-label mb-0">Related CALF Entry:</label></td>
                  <td class="col-9">
                    @livewire('outflows.payment-request.link-new-advance', [
                      'type' => 'ca',
                      'paymentRequest' => $pr
                    ])
                  </td>
                </tr>
              @endif
              @if($pr->type == 'pca' && $pr->projectCashAdvance)
                <tr class="row">
                  <td class="col-3"><label class="form-label mb-0">Related PCALF Entry:</label></td>
                  <td class="col">
                    <input type="hidden" name="project_cash_advance_id" value="{{ $pr->projectCashAdvance?->id }}">
                    <a id="cash-advance-link" href="{{ route('portal.project-cash-advances.show', encrypt($pr->projectCashAdvance?->code)) }}"><i class="ti ti-external-link me-1"></i>{{ $pr->projectCashAdvance?->code }}</a>
                  </td>
                </tr>
              @endif
              @if($pr->type == 'pca' && !$pr->projectCashAdvance)
                <tr class="row">
                  <td class="col-3"><label class="form-label mb-0">Related PCALF Entry:</label></td>
                  <td class="col-9">
                    @livewire('outflows.payment-request.link-new-advance', [
                      'type' => 'pca',
                      'paymentRequest' => $pr
                    ])
                  </td>
                </tr>
              @endif
            @endif
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
              <td class="col">{{ $pr->requestor }}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
              <td class="col">{{ date('M d, Y', strtotime($pr->request_date)) }}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Type of Request:</label></td>
              <td class="col">
                <div class="row form-group">
                  <div class="col-auto me-2">
                    <label class="form-check">
                      <input class="form-check-input" type="radio" id="caid" name="request_type" value="ca" {{ $pr->type == 'ca'? 'checked':'disabled' }}>
                      <span for="caid" class="form-check-label">Cash Advance (For Liquidation)</span>
                    </label>
                    <label class="form-check">
                      <input class="form-check-input" type="radio" id="pcaid" name="request_type" value="pca" {{ $pr->type == 'pca'? 'checked':'disabled' }}>
                      <span for="pcaid" class="form-check-label">Project Cash Advance (For Liquidation)</span>
                    </label>
                    <label class="form-check">
                      <input class="form-check-input" type="radio" id="invp" name="request_type" value="ip" {{ $pr->type == 'ip'? 'checked':'disabled' }}>
                      <span for="invp" class="form-check-label">Invoice Payment</span>
                    </label>
                  </div>
                  <div class="col-auto">
                    <label class="form-check mb-2">
                      <input class="form-check-input" type="radio" id="reid" name="request_type" value="re" {{ $pr->type == 're'? 'checked':'disabled' }}>
                      <span for="reid" class="form-check-label">Reimbursement</span>
                    </label>
                    <label class="form-check">
                      <input class="form-check-input" type="radio" id="drp" name="request_type" value="dr" {{ $pr->type == 'dr'? 'checked':'disabled' }}>
                      <span for="drp" class="form-check-label">Disbursement Request</span>
                    </label>
                    <label class="form-check">
                      <input class="form-check-input" type="radio" id="tpid" name="request_type" value="tp" {{ $pr->type == 'tp'? 'checked':'disabled' }}>
                      <span for="tpid" class="form-check-label">Telex Payment</span>
                    </label>
                  </div>
                </div>
              </td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Mode of Payment:</label></td>
              <td class="col">
                <div class="row form-group">
                  <div class="col-auto me-2">
                    <label class="form-check">
                      <input class="form-check-input" type="radio" id="chvid" name="mop" value="chv" {{ $pr->mop == 'chv'? 'checked':'disabled' }}>
                      <span for="chvid" class="form-check-label">Check Payment</span>
                    </label>
                    <label class="form-check">
                      <input class="form-check-input" type="radio" id="cvid" name="mop" value="cav" {{ $pr->mop == 'cav'? 'checked':'disabled' }}>
                      <span for="cvid" class="form-check-label">Cash Payment</span>
                    </label>
                    <label class="form-check mb-0">
                      <input class="form-check-input" type="radio" id="txvid" name="mop" value="txv" {{ $pr->mop == 'txv'? 'checked':'disabled' }}>
                      <span for="txvid" class="form-check-label">Telex Voucher</span>
                    </label>
                  </div>
                  <div class="col">
                    <label class="form-check">
                      <input class="form-check-input" type="radio" id="pcvid" name="mop" value="pcv" {{ $pr->mop == 'pcv'? 'checked':'disabled' }}>
                      <span for="pcvid" class="form-check-label">Petty Cash Voucher</span>
                    </label>
                    <label class="form-check">
                      {{-- <input class="form-check-input" type="radio" id="wtid" name="mop" value="wt" {{ $pr->mop == 'wt'? 'checked':'disabled' }}>
                      <span for="wtid" class="form-check-label">Bank/Wire Transfer</span> --}}
                      <input class="form-check-input" type="radio" id="wtid" name="mop" value="wt" {{ $pr->mop == 'wt'? 'checked':'disabled' }}>
                      <span for="wtid" class="form-check-label">Disbursement Voucher</span>
                    </label>
                  </div>
                </div>
              </td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
              <td class="col">{!! nl2br($pr->purpose) !!}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Required Payment Date:</label></td>
              <td class="col">{{ date('M d, Y', strtotime($pr->req_payment_date)) }}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Payee Name:</label></td>
              <td class="col">{{ $pr->payee?->entry }}</td>
            </tr>
            <tr class="row">
              @switch($pr->type)
                @case('ca')
                  <td class="col-3"><label class="form-label mb-0">Cash Advance Breakdown:</label>
                  </td>
                  <td class="col">
                    <div class="row px-3">
                      <table id="tbl-exp-breakdown" class="w-100">
                        <thead>
                          <tr>
                            <th>SD ID</th>
                            <th>Expense Item</th>
                            <th>Purpose</th>
                            <th>Amount</th>
                          </tr>
                        </thead>
                        <tbody>
                          @isset($pr->cashAdvance)
                            @forelse($pr->cashAdvance->cashAdvanceBudgetItems as $lq)
                            <tr>
                              <td>SD{{ $lq->code }}</td>
                              <td>{{ $lq->budget_item }}</td>
                              <td>{{ $lq->purpose }}</td>
                              <td class="text-end">{{ monefy($lq->budget_amt, getDocSymbol($lq)) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                            @endforelse
                          @endisset
                        </tbody>
                      </table>
                      <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                        <span class="pe-4">Total Amount Requested:</span>
                        <span id="prf-total-amt">{{ monefy($pr->cashAdvance?->budget_amt, getDocSymbol($pr->cashAdvance)) }}</span>
                      </div>
                    </div>
                  </td>
                  @break
                @case('pca')
                  <td class="col-3"><label class="form-label mb-0">Project Cash Advance Breakdown:</label>
                  </td>
                  <td class="col">
                    <div class="row px-3">
                      <table id="tbl-exp-breakdown" class="w-100">
                        <thead>
                          <tr>
                            <th>SD ID</th>
                            <th>Expense Item</th>
                            <th>Purpose</th>
                            <th>Amount</th>
                          </tr>
                        </thead>
                        <tbody>
                          @if($pr->projectCashAdvance)
                          @forelse($pr->projectCashAdvance->projectBudgetItems as $lq)
                          <tr>
                            <td>SD{{ $lq->code }}</td>
                            <td>{{ $lq->budget_item }}</td>
                            <td>{{ $lq->purpose }}</td>
                            <td class="text-end">{{ monefy($lq->budget_amt, getDocSymbol($lq)) }}</td>
                          </tr>
                          @empty
                          <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                          @endforelse
                          @else
                          <tr><td colspan="4" class="text-center">Missing related Project Cash Advance</td></tr>
                          @endif
                        </tbody>
                      </table>
                      <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                        <span class="pe-4">Total Amount Requested:</span>
                        <span id="prf-total-amt">{{ monefy($pr->projectCashAdvance?->budget_amt, getDocSymbol($pr->projectCashAdvance)) }}</span>
                      </div>
                    </div>
                  </td>
                  @break
                @default
                  <td class="col-3"><label class="form-label mb-0">Expense Description and Breakdown:
                    (as applicable)</label>
                  </td>
                  <td class="col">
                    <div class="row px-3">
                      <table id="tbl-exp-breakdown" class="w-100">
                        <thead>
                          <tr>
                            <th>SD ID</th>
                            <th>Expense Item</th>
                            <th>Purpose</th>
                            <th>Amount</th>
                          </tr>
                        </thead>
                        <tbody>
                          @forelse($pr->paymentRequestItems as $pri)
                          <tr>
                            <td>SD{{ $pri->code }}</td>
                            <td>{{ $pri->name }}</td>
                            <td>{{ $pri->purpose }}</td>
                            <td class="text-end">{{ monefy($pri->amt, getDocSymbol($pri)) }}</td>
                          </tr>
                          @empty
                          <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                          @endforelse
                        </tbody>
                      </table>
                      <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                        <span class="pe-4">Total Amount Requested:</span>
                        <span id="prf-total-amt">{{ monefy($pr->total_amt, getDocSymbol($pr)) }}</span>
                      </div>
                    </div>
                  </td>
                  @break
              @endswitch
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">With BIR Form 2307?</label></td>
              <td class="col">
                <div class="row form-group">
                  <div class="col-auto me-4">
                    @if($pr->tax_code_id)
                    <label class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" id="birform_yes" name="with_form" value="1" checked>
                      <span class="form-check-label">Yes</span>
                    </label>
                    <label class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" id="birform_no" name="with_form" disabled>
                      <span class="form-check-label">No</span>
                    </label>
                    @else
                    <label class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" id="birform_yes" name="with_form" disabled>
                      <span class="form-check-label">Yes</span>
                    </label>
                    <label class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" id="birform_no" name="with_form" value="1" checked>
                      <span class="form-check-label">No</span>
                    </label>
                    @endif
                  </div>
                  @if($pr->tax_code_id)
                  <div class="col">
                    <div>ATC: <strong>{{ $pr->taxCode?->code }}</strong></div>
                    <div>Tax Rate: <strong>{{ $pr->taxCode?->rate }}</strong></div>
                  </div>
                  @endif
                </div>
              </td>
            </tr>

            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Special Instructions:</label></td>
              <td class="col">{!! nl2br($pr->instructions) !!}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Project/Client Name:</label></td>
              <td class="col">
                {{-- @if($pr->type == 'pca')
                  {{ $pr->projectCashAdvance?->project?->name }}
                @endif --}}
                @if($pr->project_id)
                  {{ $pr->project?->name }}
                @endif
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!--DOCUMENT STAMP COMPONENT -->
    @if (isset($viewType))
      @if ($viewType === 'pdf')
        @if(isset($include_document_stamp) && $include_document_stamp && $pr->approvers)
          @include('_partials.displays.document-stamp', [
            'entity' => $pr,
            'withReviewer' => true
          ])
        @endif
      @endif
    @else
      @if($pr->approvers)
        @include('_partials.displays.document-stamp', [
          'entity' => $pr,
          'withReviewer' => true
        ])
      @endif
    @endif

    @include('_partials.signatories.show-page', ['entry' => $pr])
  </div>
</div>
