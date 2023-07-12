@extends('_layouts.portal')

@section('title', 'Payment Request Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">

    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $pr])
        </div>
      </div>
      <!-- /statuses -->
      <div id="outflows-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          @include('_particles.org-info', ['organization' => $org])

          <section id="doc-title">
            <h1 class="text-center">PAYMENT REQUEST FORM</h1>
            <div id="doc-id" class="text-center mb-3"><strong>PRF No. <u>{{ $pr->code }}</u></strong></div>
          </section>

          <section id="prf-body" class="outflow-body px-5">
            <div class="table-responsive px-2">
              <table id="tbl-info" class="table-vcenter">
                <tbody>
                  @if($pr->type == 'ca' || $pr->type == 'pca')
                    @if($pr->type == 'ca' && $pr->cashAdvance)
                      <tr class="row">
                        <td class="col-3"><label class="form-label mb-0">Related CALF Entry:</label></td>
                        <td class="col">
                          <input type="hidden" name="cash_advance_id" value="{{ $pr->cashAdvance->id }}">
                          <a id="cash-advance-link" href="{{ route('portal.cash-advances.show', vaultin($pr->cashAdvance->code)) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $pr->cashAdvance->code }}</a>
                        </td>
                      </tr>
                    @elseif($pr->type == 'pca' && $pr->projectCashAdvance)
                      <tr class="row">
                        <td class="col-3"><label class="form-label mb-0">Related PCALF Entry:</label></td>
                        <td class="col">
                          <input type="hidden" name="project_cash_advance_id" value="{{ $pr->projectCashAdvance->id }}">
                          <a id="cash-advance-link" href="{{ route('portal.project-cash-advances.show', vaultin($pr->projectCashAdvance->code)) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $pr->projectCashAdvance->code }}</a>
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
                          <label class="form-check mb-0">
                            <input class="form-check-input" type="radio" id="pcaid" name="request_type" value="pca" {{ $pr->type == 'pca'? 'checked':'disabled' }}>
                            <span for="pcaid" class="form-check-label">Project Cash Advance (For Liquidation)</span>
                          </label>
                        </div>
                        <div class="col-6">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" id="invp" name="request_type" value="ip" {{ $pr->type == 'ip'? 'checked':'disabled' }}>
                            <span for="invp" class="form-check-label">Invoice Payment</span>
                          </label>
                          <label class="form-check mb-0">
                            <input class="form-check-input" type="radio" id="reid" name="request_type" value="re" {{ $pr->type == 're'? 'checked':'disabled' }}>
                            <span for="reid" class="form-check-label">Reimbursement</span>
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
                            <input class="form-check-input" type="radio" id="wtid" name="mop" value="wt" {{ $pr->mop == 'wt'? 'checked':'disabled' }}>
                            <span for="wtid" class="form-check-label">Bank/Wire Transfer</span>
                          </label>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                    <td class="col">{{ $pr->purpose }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Required Payment Date:</label></td>
                    <td class="col">{{ date('M d, Y', strtotime($pr->req_payment_date)) }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Payee Name:</label></td>
                    <td class="col">{{ $pr->payee->entry }}</td>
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
                                  <th>Expense Item</th>
                                  <th>SD ID</th>
                                  <th>Purpose</th>
                                  <th>Amount</th>
                                </tr>
                              </thead>
                              <tbody>
                                @forelse($pr->cashAdvance->liquidations as $lq)
                                <tr>
                                  <td>{{ $lq->budget_item }}</td>
                                  <td>SD{{ $lq->code }}</td>
                                  <td>{{ monefy($lq->purpose) }}</td>
                                  <td class="text-end">{{ monefy($lq->budget_amt) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                                @endforelse
                              </tbody>
                            </table>
                            <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                              <span class="pe-4">Total Amount Requested:</span>
                              <span id="prf-total-amt">{{ monefy($pr->cashAdvance->budget_amt) }}</span>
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
                                  <th>Expense Item</th>
                                  <th>SD ID</th>
                                  <th>Purpose</th>
                                  <th>Amount</th>
                                </tr>
                              </thead>
                              <tbody>
                                @forelse($pr->projectCashAdvance->liquidations as $lq)
                                <tr>
                                  <td>{{ $lq->budget_item }}</td>
                                  <td>SD{{ $lq->code }}</td>
                                  <td>{{ monefy($lq->purpose) }}</td>
                                  <td class="text-end">{{ monefy($lq->budget_amt) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                                @endforelse
                              </tbody>
                            </table>
                            <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                              <span class="pe-4">Total Amount Requested:</span>
                              <span id="prf-total-amt">{{ monefy($pr->projectCashAdvance->budget_amt) }}</span>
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
                                  <th>Expense Item</th>
                                  <th>SD ID</th>
                                  <th>Purpose</th>
                                  <th>Amount</th>
                                </tr>
                              </thead>
                              <tbody>
                                @forelse($pr->paymentRequestItems as $pri)
                                <tr>
                                  <td>{{ $pri->name }}</td>
                                  <td>SD{{ $pri->code }}</td>
                                  <td>{{ $pri->purpose }}</td>
                                  <td class="text-end">{{ monefy($pri->amt) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                                @endforelse
                              </tbody>
                            </table>
                            <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                              <span class="pe-4">Total Amount Requested:</span>
                              <span id="prf-total-amt">{{ monefy($pr->total_amt) }}</span>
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
                          <div>ATC: <strong>{{ $pr->taxCode->code }}</strong></div>
                          <div>Tax Rate: <strong>{{ $pr->taxCode->rate }}</strong></div>
                        </div>
                        @endif
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Special Instructions:</label></td>
                    <td class="col">{{ $pr->instructions }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Project/Client Name:</label></td>
                    <td class="col">{{ $pr->project->name }} /{{ $org->name }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <section id="outflows-footer" class="mt-5 mb-3">
            <div class="row d-flex justify-content-center text-center">
              <div class="signatory-entry col-4">
                <div class="sign-title">Prepared By:</div>
                <div id="prep-by" class="fw-bold mt-4">Cyrix Joshua B. Corpuz</div>
                <div id="position">Associate Consultant</div>
              </div>
              <div class="signatory-entry col-4">
                <div class="sign-title">Reviewed By:</div>
                <div id="prep-by" class="fw-bold mt-4">Mira Jhontana C. Reyes</div>
                <div id="position">Assistant Manager</div>
              </div>
              <div class="signatory-entry col-4">
                <div class="sign-title">Approved By:</div>
                <div id="prep-by" class="fw-bold mt-4">Ricky Dela Cruz</div>
                <div id="position">Manager</div>
              </div>
            </div>
          </section>

          @if($pr->paymentRequestItems()->count() > 0)
            <hr class="mt-0">
            <div class="row mt-3 pagebreak">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">PRF ATTACHMENTS</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row mt-3 mb-3">
              <div class="col-1"></div>
              <div class="col-10">
              @foreach($pr->paymentRequestItems as $pri)
                @if(!is_null($pri->attachments))
                  @php
                    $extension = pathinfo($pri->attachments()->first()->name, PATHINFO_EXTENSION);
                    $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                    $isDocument = in_array($extension, ['pdf', 'doc', 'docx']);
                  @endphp
                  <h3>PRF No. {{ $pr->code }}.SD{{ $pri->code }}</h3>
                  @if ($isImage)
                    <img src="{{ route('portal.media-files.retrieveImg', $pri->attachments()->first()->uuid) }}">
                  @else
                    <a href="{{ route('portal.media-files.retrieve', $pri->attachments()->first()->uuid) }}"
                      target="_blank"><i class="ti ti-external-link icon me-1"></i>View {{$pri->attachments()->first()->name}}</a>
                  @endif
                  @if(!$loop->last)
                  <hr class="mb-3 mt-1">
                  @endif
                @endif
              @endforeach
              </div>
              <div class="col-1"></div>
            </div>
          @endif

          @if($pr->mop == 'wt' && $pr->hasWtFile())
            <div class="row mt-3">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">BANK/WIRE TRANSFER DOCUMENT</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <img src="{{ route('portal.media-files.retrieve', $pr->wt_uuid) }}">
              </div>
              <div class="col-1"></div>
            </div>
          @endif

          @if($pr->type == 'ca' && $pr->cashAdvance)
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                @if($pr->cashAdvance->status != 'liquidated')
                {{-- Cash Advance Validation will appear here on full approval.
                <br>
                Current Related Cash Advance Entry: <b>{{ $pr->cashAdvance->code }}</b> < {{ $pr->cashAdvance->calf_status }} > --}}
                @else
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td colspan="3" class="col-12 trhead" style="background-color: #e0dcdc;"><i>If Cash Advance, Liquidation Report must be submitted to Accounting for validation.</i></td>
                      </tr>
                      <tr>
                        <td class="col-3 trline ps-2">Liquidated Amount:</td>
                        <td class="col-3 p-1">
                          <div class="input-icon">
                            {{ monefy($pr->cashAdvance->actual_amt) }}
                          </div>
                        </td>
                        <td class="col-3 trline">
                          Liquidation Date: <br>{{ date('Y-m-d', strtotime($pr->cashAdvance->validated_date)) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trline ps-2">Validated by:</td>
                        <td class="col-3 p-1">
                          {{ $pr->cashAdvance->validated_by }}
                        </td>
                        <td class="col-3 trline m-0 pb-0 pt-1">
                          Variance (Short)/Over:<br>
                          {{ $pr->cashAdvance->variance_value < 0 ? '('. monefy(abs($pr->cashAdvance->variance_value)).')': monefy($pr->cashAdvance->variance_value) }}
                        </td>
                      </tr>
                      @if($pr->cashAdvance->variance_value < 0)
                        <tr>
                          <td class="col-3 trline ps-2">Cash reimbursed:</td>
                          <td class="col-3 p-1">
                            {{ monefy(abs($pr->cashAdvance->variance_value)) }}
                          </td>
                          <td class="col-3 trline m-0 pb-0 pt-1">Reimbursed by:<br>{{ $pr->cashAdvance->validated_by }}</td>
                        </tr>
                        @else
                        <tr>
                          <td class="col-3 trline ps-2">Cash returned:</td>
                          <td class="col-3 p-1">
                          </td>
                          <td class="col-3 trline m-0 pb-0 pt-1">Received by:</td>
                        </tr>
                        @endif
                    </tbody>
                  </table>
                </div>
                @endif
              </div>
              <div class="col-1"></div>
            </div>
          @endif
        </div>
      </div>
    </div>
    <div class="col-md-12 col-lg-3">
      <div class="col-md-6 col-lg-12">
        @if($pr->currentStatus()->name == 'Draft')
          @include('_particles.cta-draft', [
            'edit_url' => route('portal.payment-requests.edit', $cipher),
            'submit_url' => route('portal.payment-requests.submit', $cipher),
            'entity' => 'Payment Request',
            'entry' => $pr
          ])
        @endif
        @if($pr->currentStatus()->name == 'Approved/Uploaded PDF')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For PRF Closing Requirements</label>
                @switch($pr->mop)
                  @case('cav')
                    @if($pr->cashVoucher)
                      @include('_particles.span-check', ['log' => 'Related Cash Voucher exists'])
                      @if($pr->cashVoucher->status == 'approved')
                        @include('_particles.span-check', ['log' => 'Related Cash Voucher is closed'])
                      @else
                        @include('_particles.span-x', ['log' => 'Related Cash Voucher is not closed'])
                      @endif
                    @else
                      @include('_particles.span-x', ['log' => 'Related Cash Voucher does not exist'])
                    @endif
                    @break
                  @case('chv')
                    @if($pr->checkVoucher)
                      @include('_particles.span-check', ['log' => 'Related Check Voucher exists'])
                      @if($pr->checkVoucher->status != 'approved')
                        @include('_particles.span-x', ['log' => 'Related Check Voucher is not closed'])
                      @else
                        @include('_particles.span-check', ['log' => 'Related Check Voucher is closed'])
                      @endif
                    @else
                      @include('_particles.span-x', ['log' => 'Related Check Voucher does not exist'])
                    @endif
                    @break
                  @case('pcv')
                    @if($pr->pettyCashVoucher)
                      @include('_particles.span-check', ['log' => 'Related Petty Cash Voucher exists'])
                      @if($pr->pettyCashVoucher->status == 'closed')
                        @include('_particles.span-x', ['log' => 'Related Petty Cash Voucher is not closed'])
                      @else
                        @include('_particles.span-check', ['log' => 'Related Petty Cash Voucher is closed'])
                      @endif
                    @else
                      @include('_particles.span-x', ['log' => 'Related Petty Cash Voucher does not exist'])
                    @endif
                    @break
                  @case('txv')
                    @if($pr->telexVoucher)
                      @include('_particles.span-check', ['log' => 'Related Telex Voucher exists'])
                      @if($pr->telexVoucher->status == 'closed')
                        @include('_particles.span-x', ['log' => 'Related Telex Voucher is not closed'])
                      @else
                        @include('_particles.span-check', ['log' => 'Related TelexVoucher is closed'])
                      @endif
                    @else
                      @include('_particles.span-x', ['log' => 'Related Telex Voucher does not exist'])
                    @endif
                    @break
                  @case('wt')
                    @if($pr->hasWtFile())
                      @include('_particles.span-check', ['log' => 'Bank/Wire Transfer file exists'])
                    @else
                      @include('_particles.span-x', ['log' => 'Bank/Wire Transfer file not found'])
                    @endif
                    @break
                @endswitch
            </div>
          </div>
        @endif

        @if($pr->currentStatus()->name == 'Approved/Uploaded PDF' && $pr->hasApprovedVoucherFile())
          @include('_particles.approve-entry', ['url' => route('portal.payment-requests.approve', $cipher)])
        @endif

        @switch($pr->mop)
          @case('cav')
            @if($pr->cashVoucher)
              @include('_particles.related-voucher', [
                'entity' => 'Cash Voucher',
                'url' => route('portal.cash-vouchers.show', vaultin($pr->cashVoucher->code)),
                'voucher' => $pr->cashVoucher
              ])
            @else
              @if($pr->currentStatus()->name == 'Approved/Uploaded PDF')
                @include('_particles.create-voucher', [
                  'entity' => 'Cash Voucher',
                  'url' => route('portal.cash-vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
          @case('chv')
            @if($pr->checkVoucher)
              @include('_particles.related-voucher', [
                'entity' => 'Check Voucher',
                'url' => route('portal.check-vouchers.show', vaultin($pr->checkVoucher->code)),
                'voucher' => $pr->checkVoucher
              ])
            @else
              @if($pr->currentStatus()->name == 'Approved/Uploaded PDF')
                @include('_particles.create-voucher', [
                  'entity' => 'Check Voucher',
                  'url' => route('portal.check-vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
          @case('pcv')
            @if($pr->pettyCashVoucher)
              @include('_particles.related-voucher', [
                'entity' => 'Petty Cash Voucher',
                'url' => route('portal.petty-cash-vouchers.show', vaultin($pr->pettyCashVoucher->code)),
                'voucher' => $pr->pettyCashVoucher
              ])
            @else
              @if($pr->currentStatus()->name == 'Approved/Uploaded PDF')
                @include('_particles.create-voucher', [
                  'entity' => 'Petty Cash Voucher',
                  'url' => route('portal.petty-cash-vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
          @case('txv')
            @if($pr->telexVoucher)
              @include('_particles.related-voucher', [
                'entity' => 'Telex Voucher',
                'url' => route('portal.telex-vouchers.show', vaultin($pr->telexVoucher->code)),
                'voucher' => $pr->telexVoucher
              ])
            @else
              @if($pr->currentStatus()->name == 'Approved/Uploaded PDF')
                @include('_particles.create-voucher', [
                  'entity' => 'Telex Voucher',
                  'url' => route('portal.telex-vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
          @case('wt')
            @if($pr->currentStatus()->name == 'WT File Uploaded' && $pr->hasWtFile())
              @include('_particles.approve-entry', ['url' => route('portal.payment-requests.approve', $cipher)])
            @endif
            @break
        @endswitch

        @if($pr->mop == 'wt' && $pr->currentStatus()->name == 'Approved/Uploaded PDF' && !$pr->hasWtFile())
          @include('_particles.upload-file', [
            'url' => route('portal.payment-requests.uploadwt', $cipher),
            'entity' => 'Bank/Wire Transfer Document'
          ])
        @endif

        @if($pr->currentStatus()->name == 'For Printing')
          @include('_particles.upload-file', [
            'url' => route('portal.payment-requests.upload', $cipher),
            'entity' => 'Payment Request'
          ])
        @endif

        @if($pr->currentStatus()->name == 'Document Reviewed' && $pr->tax_code_id && $pr->paymentBreakdown->ewt_status == 'pending')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <span><strong>Tax Code:</strong> {{ $pr->taxCode->atc_entry }}</span>
              <span><strong>EWT Amount:</strong> {{ monefy($pr->paymentBreakdown->ewt_amt) }}</span>
              <form action="{{ route('portal.payment-requests.release', $cipher) }}" method="POST" enctype="multipart/form-data" id="entityUploadForm">
                @csrf
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label required">Tax Certificate File</div>
                    <input type="file" name="entity_upload_file" id="file-uploader" class="form-control" required />
                    <span>Please upload file less than 5MB.</span>
                  </div>
                </div>
                <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">UPLOAD</button>
              </form>
            </div>
          </div>
        @endif

        @if($pr->currentStatus()->name == 'Closed' && auser()->type == 'deepend')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For Doc Review Requirements</label>
              @if($pr->paymentBreakdown)
                @include('_particles.span-check', ['log' => 'PRF VAT Breakdown exists'])
                @if($pr->paymentBreakdown->ewt_status == 'pending')
                  @include('_particles.span-check', ['log' => 'PRF Tax Certificate is on-hand'])
                @else
                  @include('_particles.span-x', ['log' => 'PRF Tax Certificate is pending..'])
                @endif
              @else
                @include('_particles.span-x', ['log' => 'PRF VAT Breakdown does not exists'])
              @endif
            </div>
          </div>
        @endif

        @if($pr->hasFormFile())
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="d-grid gap-2">
                <span class="text-center">
                  <a href="{{ route('portal.media-files.retrieve', $pr->ff_uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded Form File</a>
                  <hr class="mt-1 mb-1">
                  <div class="form-label">Supporting Files</div>
                  @foreach($pr->attachments as $file)
                    @if($file->type == 'sf')
                      <a href="{{ route('portal.media-files.retrieve', $file->uuid) }}"
                        target="_blank"><i class="ti ti-external-link icon me-1"></i>View {{$file->name}}</a>
                        <br>
                    @endif
                  @endforeach
                </span>
              </div>
            </div>
          </div>
        @endif

        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <div class="mt-1">
                  <div class="form-label">Multiple Upload</div>
                </div>
                <a href="{{ route('portal.media-files.index',
                ['folder'=>'Outflows','model'=> class_basename($pr),
                'id' => vaultin($pr->code)]) }}"
                class="btn btn-outline-primary float-end">Upload</a>
              </div>
            </div>
          </div>
        </div>

        @if($pr->currentStatus()->name != 'Draft')
          @include('_particles.print-doc')
        @endif
        <div class="col-md-12">
          <!--Start of Activity Log -->
          <h4>Document Activity</h4>
          <div class="card" style="max-height: 35rem">
            <div class="card-body card-body-scrollable card-body-scrollable-shadow">
              @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Sales Order'])
            </div>
          </div>
          <!--End of Activity Log -->
        </div>
      </div>
    </div>
  </div>
  @if($pr->currentStatus()->name == 'Closed')
    @include('portal.outflows.payment-requests.review')
  @endif
  @if($pr->currentStatus()->name == 'Document Reviewed')
    @include('portal.outflows.payment-requests.review-details')
  @endif
  @if($pr->currentStatus()->name == 'EWT File Uploaded')
  @endif
</div>
@endsection


@section('vendor-scripts')
  <script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection
