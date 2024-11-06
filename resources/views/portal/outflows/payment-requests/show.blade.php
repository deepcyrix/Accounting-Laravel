@extends('_layouts.portal')

@section('title', 'Payment Request Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@endsection

@section('modals')
  @include('_partials.modals.replacepd', ['entity' => 'Media File'])
  @include('_partials.modals.rename')
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          {{-- @include('_partials.steps', ['statuses' => $statuses, 'model' => $pr]) --}}
          @include('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $pr, 'usingStatusFlags' => true])
        </div>
      </div>
      <!-- /statuses -->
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
                    @if($pr->type == 'ca' && !$pr->cashAdvance)
                      <tr class="row">
                        <td class="col-3"><label class="form-label mb-0">Related CALF Entry:</label></td>
                        <td class="col-9">
                          <span class="text-danger">Missing</span>
                          <input type="hidden" name="cash_advance_id" value="{{ $pr->cashAdvance?->id }}">
                          Link New Entry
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
                          <span class="text-danger">Missing</span>
                          <input type="hidden" name="project_cash_advance_id" value="{{ $pr->projectCashAdvance?->id }}">
                          Link New Entry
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
                    <td class="col">{{ $pr->purpose }}</td>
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
                                @forelse($pr->projectCashAdvance->liquidations as $lq)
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
                    <td class="col">{{ $pr->instructions }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Project/Client Name:</label></td>
                    <td class="col">
                      @if($pr->type == 'pca')
                        {{ $pr->projectCashAdvance?->project?->name }}
                      @endif
                      @if($pr->project_id)
                        {{ $pr->project?->name }}
                      @endif
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          @if($pr->paymentRequestItems()->count() > 0)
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
                @php
                  $attachments = $pri->attachments;
                @endphp
                @if(count($attachments) > 0)
                  <h3>PRF No. {{ $pr->code }}.{{ $pri->code }}
                    <small class="no-print">
                      <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="{{ $attachments->first()?->uuid }}"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                      </a>
                      <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename" data-url="{{ route('portal.media-files.rename', $attachments->first()?->uuid) }}" data-filename="{{ $attachments->first()?->name }}"><i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                      </a>
                    </small>
                  </h3>
                  @php
                    $extension = pathinfo($attachments->first()->attachment, PATHINFO_EXTENSION);
                    $isImage = isImage($extension);
                    $isDocument = isDocument($extension);
                  @endphp
                  <form action="{{ route('portal.media-files.replacepd', $attachments->first()->uuid) }}" method="POST" enctype="multipart/form-data" id="replacementpd-form-{{ $attachments->first()->uuid }}" style="display:none;">
                    @csrf
                    <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-{{ $attachments->first()->uuid }}" style="display: none;" required>
                    <input type="hidden" name="modelFolder" value="Outflows">
                    <input type="hidden" name="modelClass" value="{{ class_basename($pri) }}">
                    <input type="hidden" name="modelCode" value="{{ encrypt($pri->code) }}">
                  </form>
                  @if ($isImage)
                    @php
                      $hasImage = true;
                    @endphp
                    <div class="item">
                      <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}" class="imageLink">
                        <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                      </a>
                      <img class="image" src="{{ route('portal.media-files.retrieveImg', $attachments->first()->uuid) }}" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="{{ $attachments->first()->name }}">
                  </div>
                  @elseif ($isDocument)
                    <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}">
                      <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                    </a>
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
                            {{ monefy($pr->cashAdvance?->actual_amt, getDocSymbol($pr->cashAdvance)) }}
                          </div>
                        </td>
                        <td class="col-3 trline">
                          Liquidation Date: <br>{{ date('M d, Y', strtotime($pr->cashAdvance?->validated_date)) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trline ps-2">Validated by:</td>
                        <td class="col-3 p-1">
                          {{ $pr->cashAdvance?->validated_by }}
                        </td>
                        <td class="col-3 trline m-0 pb-0 pt-1">
                          Variance (Short)/Over:<br>
                          {{ $pr->cashAdvance?->variance_value < 0 ? '('. monefy(abs($pr->cashAdvance?->variance_value), getDocSymbol($pr->cashAdvance)).')': monefy($pr->cashAdvance?->variance_value, getDocSymbol($pr->cashAdvance)) }}
                        </td>
                      </tr>
                      @if($pr->cashAdvance->variance_value < 0)
                        <tr>
                          <td class="col-3 trline ps-2">Cash reimbursed:</td>
                          <td class="col-3 p-1">
                            {{ monefy(abs($pr->cashAdvance?->variance_value), getDocSymbol($pr->cashAdvance)) }}
                          </td>
                          <td class="col-3 trline m-0 pb-0 pt-1">Reimbursed by:<br>{{ $pr->cashAdvance?->validated_by }}</td>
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

          {{-- vouchers --}}
          {{-- @if($pr->hasApprovedVoucherFile())
            @php
              $voucherFile = $pr->relatedVoucher();
            @endphp
            {{$voucherFile->ff_uuid}}
          @endif --}}
          
          {{-- attachments --}}
          @if($pr->attachments()->count() > 0)
          <div class="row mb-3">
            <div class="col-1"></div>
            <div class="col-10">
              @foreach($pr->attachments as $prFile)
                @if(isImage(pathinfo($prFile->attachment, PATHINFO_EXTENSION)))
                  @php
                    $hasImage = true;
                  @endphp
                <div class="item">
                  <a href="{{ route('portal.media-files.retrieve', $prFile->uuid) }}" class="imageLink">
                    <i class="ti ti-external-link icon me-1"></i>View {{ $prFile->name }}
                  </a>
                  <img class="image" src="{{ route('portal.media-files.retrieveImg', $prFile->uuid) }}" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="{{ $prFile->name }}">
              </div>
              @endif
              @if(!$loop->last)
                <br class="mb-3 mt-1">
              @endif
              @endforeach
            </div>
            <div class="col-1"></div>
          </div>
          @endif

          <!--DOCUMENT STAMP COMPONENT -->
          @if($pr->approvers)
            @include('_partials.displays.document-stamp', [
              'entity' => $pr
            ])
          @endif

          @include('_partials.signatories.show-page', ['entry' => $pr])
        </div>
      </div>
    </div>
    <div class="col-md-12 col-lg-3">
    <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
      @include('_partials.error-alert')
      @include('_partials.warning-alert')
      @include('_partials.danger-alert')
      @include('_partials.info-alert')
    </div>
      <div class="col-md-6 col-lg-12">
        @if($currentStatus->name == 'Closed')
          @if ($pr->review_notes === "Closed Variance" && $currentStatus->remarks === "Closed Variance")
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  {{ $pr->review_notes }}
                </div>
                <span class="text-warning">
                  <i class="ti ti-alert-triangle me-1"></i>
                  Variance on the Total Amount Requested and the Voucher's Total Amount
                </span>
              </div>
            </div>
          @endif
        @endif
        @if($currentStatus->name == 'Draft')
          @include('_particles.cta-draft', [
            'edit_url' => route('portal.payment-requests.edit', $cipher),
            'submit_url' => route('portal.payment-requests.submit', $cipher),
            'entity' => 'Payment Request',
            'entry' => $pr
          ])
        @endif
        @if($currentStatus->name == 'Approved')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For PRF Closing Requirements</label>
                @switch($pr->mop)
                  @case('cav')
                    @if(!empty($pr->cashVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Cash Voucher exists'])
                      {{-- Check if every related cash voucher has a status of 'closed' --}}
                      @if($pr->cashVouchers->contains(fn($cashVoucher) => $cashVoucher->status != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Cash Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related Cash Voucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Cash Voucher does not exist'])
                    @endif
                    @break
                  @case('chv')
                    @if(!empty($pr->checkVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Check Voucher exists'])
                      {{-- Check if every related cash voucher has a status of 'closed' --}}
                      @if($pr->checkVouchers->contains(fn($checkVoucher) => $checkVoucher->status != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Check Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related Check Voucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Check Voucher does not exist'])
                    @endif
                    @break
                  @case('pcv')
                    @if(!empty($pr->pettyCashVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher exists'])
                      {{-- Check if every related cash voucher has a status of 'closed' --}}
                      @if($pr->pettyCashVouchers->contains(fn($pettyCashVoucher) => $pettyCashVoucher->status != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher does not exist'])
                    @endif
                    @break
                  @case('txv')
                    @if(!empty($pr->telexVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Telex Voucher exists'])
                      {{-- Check if every related cash voucher has a status of 'closed' --}}
                      @if($pr->telexVouchers->contains(fn($telexVoucher) => $telexVoucher->status != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Telex Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related TelexVoucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Telex Voucher does not exist'])
                    @endif
                    @break
                  @case('wt')
                    {{-- @if($pr->hasWtFile())
                      @include('_partials.displays.span-check', ['log' => 'Bank/Wire Transfer file exists'])
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Bank/Wire Transfer file not found'])
                    @endif
                    @break --}}
                    @if(!empty($pr->disbursementVouchers->count()))
                      @include('_partials.displays.span-check', ['log' => 'Related Voucher exists'])
                      {{-- Check if every related voucher has a status of 'closed' --}}
                      @if($pr->disbursementVouchers->contains(fn($disbursementVoucher) => $disbursementVoucher->status != 'approved'))
                        @include('_partials.displays.span-x', ['log' => 'Related Voucher is not closed'])
                      @else
                        @include('_partials.displays.span-check', ['log' => 'Related Voucher is closed'])
                      @endif
                    @else
                      @include('_partials.displays.span-x', ['log' => 'Related Voucher does not exist'])
                    @endif
                    @break
                @endswitch
                @if (!empty($pr->relatedVoucher()->count()))
                  @if ($pr->relatedVoucher()->sum('pivot.amount') != $pr->total_amt)
                    <span class="text-warning">
                      <i class="ti ti-alert-triangle me-1"></i>
                      Variance on the Total Amount Requested and the Voucher's Total Amount
                    </span>
                  @endif
                @endif
            </div>
          </div>
        @endif
        @if($currentStatus->name == 'Approved' && $pr->hasApprovedVoucherFile())
          @if (!empty($pr->relatedVoucher()))
            {{-- @if ($pr->relatedVoucher()->total_amt === $pr->total_amt) --}}
              @include('_partials.forms.approve-entry', [
                'url' => route('portal.payment-requests.close', $cipher)
              ])
            {{-- @endif --}}
          @endif
        @endif
        @if($pr->type == 'ca')
          @if($pr->cashAdvance)
            @include('_particles.related-ca', [
              'side' => 'portal',
              'ca' => $pr->cashAdvance
            ])
          @endif
        @endif
        @if($pr->type == 'pca')
          @if($pr->projectCashAdvance)
            @include('_particles.related-pca', [
              'side' => 'portal',
              'pca' => $pr->projectCashAdvance
            ])
          @else
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="col-12">
                  <div class="fs-3">Related PCA No.:</div>
                  <div class="fs-3">
                    <span>Entry Missing</span>
                  </div>
                </div>
              </div>
            </div>
          @endif
        @endif
        @switch($pr->mop)
          @case('cav')
            @if(!empty($pr->cashVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Cash Voucher',
                // 'url' => route('portal.cash-vouchers.show', encrypt($pr->cashVoucher->code)),
                'vouchers' => $pr->cashVouchers
              ])
              @if ($pr->cashVouchers->sum('pivot.amount') !== floatval($pr->total_amt))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Cash Voucher',
                    'url' => route('portal.cash-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($currentStatus->name == 'Approved')
                @include('_partials.forms.voucher-create', [
                  'entity' => 'Cash Voucher',
                  'url' => route('portal.cash-vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
          @case('chv')
            @if(!empty($pr->checkVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Check Voucher',
                // 'url' => route('portal.check-vouchers.show', encrypt($pr->checkVoucher->code)),
                'vouchers' => $pr->checkVouchers
              ])
              @if ($pr->checkVouchers->sum('pivot.amount') !== floatval($pr->total_amt))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Check Voucher',
                    'url' => route('portal.check-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($currentStatus->name == 'Approved')
                @include('_partials.forms.voucher-create', [
                  'entity' => 'Check Voucher',
                  'url' => route('portal.check-vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
          @case('pcv')
            @if(!empty($pr->pettyCashVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Petty Cash Voucher',
                // 'url' => route('portal.petty-cash-vouchers.show', encrypt($pr->pettyCashVoucher?->code)),
                'vouchers' => $pr->pettyCashVouchers
              ])
              @if ($pr->pettyCashVouchers->sum('pivot.amount') !== floatval($pr->total_amt))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Petty Cash Voucher',
                    'url' => route('portal.petty-cash-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($currentStatus->name == 'Approved')
                @include('_partials.forms.voucher-create', [
                  'entity' => 'Petty Cash Voucher',
                  'url' => route('portal.petty-cash-vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
          @case('txv')
            @if(!empty($pr->telexVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Telex Voucher',
                // 'url' => route('portal.telex-vouchers.show', encrypt($pr->telexVoucher?->code)),
                'vouchers' => $pr->telexVouchers
              ])
              @if ($pr->telexVouchers->sum('pivot.amount') !== floatval($pr->total_amt))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Telex Voucher',
                    'url' => route('portal.telex-vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($currentStatus->name == 'Approved')
                @include('_partials.forms.voucher-create', [
                  'entity' => 'Telex Voucher',
                  'url' => route('portal.telex-vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
          @case('wt')
            {{-- @if($currentStatus->name == 'WT File Uploaded' && $pr->hasWtFile())
              @include('_partials.forms.approve-entry', ['url' => route('portal.payment-requests.close', $cipher)])
            @endif
            @break --}}
            @if(!empty($pr->disbursementVouchers->count()))
              @include('_particles.related-voucher', [
                'entity' => 'Disbursement Voucher',
                // 'url' => route('portal.vouchers.show', encrypt($pr->disbursementVoucher?->code)),
                'vouchers' => $pr->disbursementVouchers
              ])
              @if ($pr->disbursementVouchers->sum('pivot.amount') !== floatval($pr->total_amt))
                @if($currentStatus->name == 'Approved')
                  @include('_partials.forms.voucher-create', [
                    'entity' => 'Disbursement Voucher',
                    'url' => route('portal.vouchers.create'),
                    'cipher' => $cipher
                  ])
                @endif
              @endif
            @else
              @if($currentStatus->name == 'Approved')
                @include('_partials.forms.voucher-create', [
                  'entity' => 'Disbursement Voucher',
                  'url' => route('portal.vouchers.create'),
                  'cipher' => $cipher
                ])
              @endif
            @endif
            @break
        @endswitch

        @if($currentStatus->name == 'For Printing')
          @can('approver payment-requests')
            @include('_partials.forms.file-upload', [
              // 'url' => route('portal.payment-requests.upload', $cipher),
              'entity' => 'Payment Request',
              'approveUrl' => route('portal.payment-requests.approve', $cipher),
            ])
          @endcan
          @cannot('approver payment-requests')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif


        @if($currentStatus->name == 'Document Reviewed' && $pr->tax_code_id && $pr->paymentBreakdown?->ewt_status == 'pending')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <span><strong>Tax Code:</strong> {{ $pr->taxCode?->atc_entry }}</span>
              <span><strong>EWT Amount:</strong> {{ monefy($pr->paymentBreakdown?->ewt_amt, getDocSymbol($pr->paymentBreakdown)) }}</span>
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

        @if($currentStatus->name == 'Closed' && auser()->type == 'deepend')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For Doc Review Requirements</label>
              @if($pr->paymentBreakdown)
                @include('_partials.displays.span-check', ['log' => 'PRF VAT Breakdown exists'])
                @if($pr->paymentBreakdown?->ewt_status == 'pending')
                  @include('_partials.displays.span-check', ['log' => 'PRF Tax Certificate is on-hand'])
                @else
                  @include('_partials.displays.span-x', ['log' => 'PRF Tax Certificate is pending..'])
                @endif
              @else
                @include('_partials.displays.span-x', ['log' => 'PRF VAT Breakdown does not exists'])
              @endif
            </div>
          </div>
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $pr
        ])

        @can('print payment-requests')
        @include('_particles.print-doc', ['tgi' => $hasImage ?? false])
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Payment Request'])
      </div>
    </div>
  </div>
  @if($currentStatus->name == 'Closed')
    @include('portal.outflows.payment-requests.review')
  @endif
  @if($currentStatus->name == 'Document Reviewed')
    @include('portal.outflows.payment-requests.review-details')
  @endif
  @if($currentStatus->name == 'EWT File Uploaded')
  @endif
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
  <script>
    $(document).ready(function() {
      $('#entity-replacepd').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          uuid = link.data('uuid'),
          modal = $(this);

          $('#replacepd-btn').on('click', function () {
            $('#file-inputpd-' + uuid).click();
          });

          $('#file-inputpd-' + uuid).on('change', function () {
              $('#replacementpd-form-' + uuid).submit();
          });
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $('#atmt-rename').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          url = link.data('url'),
          modal = $(this);

          $('#rename-file-field').val(link.data('filename'));
          $('#atmt-rename-form').attr('action', url);
      });
    });
  </script>
@endsection
