@extends('_layouts.portal')

@section('title', 'Payment Request Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/forms/uploader.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
@include('_partials.solarform-style')
{{-- <style>
  .client-logo {
    max-width: 95% !important;
    max-height: 45px;
  }
  @media print {

    #print-logo {
      max-width: 95% !important;
      /*max-height: 50px;*/
      max-height: 32px;
    }
  }
  #company-identity {
    width: 39%;
    float: left;
    height: 74px;
    max-height: 74px;
  }
  #company-name {
    font-weight: 600;
    font-size: 25px;
    transition: font-size 0.2s ease;
  }
  #company-info {
    width:27%;
  }
  #company-address {
    width:34%;
  }
</style> --}}
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0 no-print">
          <div class="col-12 text-center">
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $pr])
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg" id="form-printable">
          <div class="card-body p-3">
            <section id="company-header">
              <div class="row mb-0">
                <div id="company-identity" class="col-xs-6 d-flex align-items-center my-2 pe-5">
                  {{-- !! Note !! If there is logo set up in Invoice Settings, show this --}}
                  <img id="print-logo" class="client-logo" src="{{ asset('doi/images/branding/doi-logo.png') }}">

                  {{-- If there is no image set up in Invoice Settings, set this as default: --}}
                  {{-- <span id="company-name">DeepOffice, Inc.</span> --}}
                </div>
                <div id="company-info" class="col-xs-6 my-2">
                  <div>TIN: <strong>010-088-875</strong></div>
                  <div>https://deepofficegroup.com</div>
                  <div>cfo@deepofficegroup.com</div>
                  <div>+632 683 7565</div>
                </div>
                <div id="company-address" class="col-xs-6 my-2">
                  <div>7th Flr 8 Rockwell, Hidalgo Drive, Rockwell Center</div>
                  <div>Makati, Metro Manila 1210</div>
                  <div>Philippines</div>
                </div>
              </div>
            </section>

            <hr class="mt-2">
            {{-- <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="org_logo" src=" {{ getDynamicFile($org->logo) }} " style='height: 100%; width: 100%; object-fit: contain'>
                <img id="print-logo" class="client-logo p-3" src="{{ asset('doi/images/branding/doi-logo.png') }}">
              </div>
            </div> --}}
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">PAYMENT REQUEST FORM</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-4">
              </div>
              <div class="col-4 text-right">
                  {{-- <input type="hidden" name="prf_no" value="{{ $prf_no }}"> --}}
                  <strong class="trlabel">PRF No. <u>{{ $pr->code }}</u></strong>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      @if($pr->type == 'ca' || $pr->type == 'pca')
                      @if($pr->type == 'ca' && $pr->cashAdvance)
                      <tr>
                        <td class="col-4 trlabel ps-2">Related CALF Entry:</td>
                        <td class="col-8 ps-2">
                          <input type="hidden" name="cash_advance_id" value="{{ $pr->cashAdvance->id }}">
                          <a id="cash-advance-link" href="{{ route('portal.cash-advances.show', vaultin($pr->cashAdvance->code)) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $pr->cashAdvance->code }}</a>
                        </td>
                      </tr>
                      @elseif($pr->type == 'pca' && $pr->projectCashAdvance)
                      <tr>
                        <td class="col-4 trlabel ps-2">Related CALF Entry:</td>
                        <td class="col-8 ps-2">
                          <input type="hidden" name="cash_advance_id" value="{{ $pr->projectCashAdvance->id }}">
                          <a id="cash-advance-link" href="{{ route('portal.cash-advances.show', vaultin($pr->projectCashAdvance->code)) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $pr->projectCashAdvance->code }}</a>
                        </td>
                      </tr>
                      @else
                        <tr>
                          <td class="col-4 trlabel ps-2">Related CALF Entry:</td>
                          <td class="col-8 ps-2">
                            <p class="text-warning">Missing Cash Advance Entry delete or edit this entry.
                              <a href="{{ route('portal.payment-requests.editx', vaultin($pr->code)) }}"> Click Here</a>
                            </p>
                          </td>
                        </tr>
                      @endif
                      @endif
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 ps-2">
                          <span>{{ $pr->requestor }}</span>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          <span>{{ date('M d, Y', strtotime($pr->request_date)) }}</span>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Type of Request:<br><i>(Check the box)</i></td>
                        <td class="col-8 trstrong p-1" id="rtype_conf">
                          <table>
                            <tbody>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="caid" name="request_type" value="ca" {{ $pr->type == 'ca'? 'checked':'' }} disabled>
                                  <label for="caid">Cash Advance (For Liquidation)</label>
                                </td>
                                <td class="ps-1">
                                  <input class="cb-custom me-1" type="radio" id="invp" name="request_type" value="ip" {{ $pr->type == 'ip'? 'checked':'' }} disabled>
                                  <label for="invp">Invoice Payment</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="pcaid" name="request_type" value="pca" {{ $pr->type == 'pca'? 'checked':'' }} disabled>
                                  <label for="pcaid">Project Cash Advance (For Liquidation)</label>
                                </td>
                                <td class="ps-1">
                                  <input class="cb-custom me-1" type="radio" id="reid" name="request_type" value="re" {{ $pr->type == 're'? 'checked':'' }} disabled>
                                  <label for="reid">Reimbursement</label>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Mode of Payment:<br><i>(Select One)</i></td>
                        <td class="col-8 trstrong p-1" id="rtype_conf">
                          <table>
                            <tbody>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="cpid" name="mop" value="chv" {{ $pr->mop == 'chv'? 'checked':'' }} disabled>
                                  <label for="cpid">Check Payment</label>
                                </td>
                                <td class="ps-3">
                                  <input class="cb-custom me-1" type="radio" id="cvid" name="mop" value="cav" {{ $pr->mop == 'cav'? 'checked':'' }} disabled>
                                  <label for="cvid">Cash Payment</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="pcvid" name="mop" value="pcv" {{ $pr->mop == 'pcv'? 'checked':'' }} disabled>
                                  <label for="pcvid">Petty Cash Voucher</label>
                                </td>
                                <td class="ps-3">
                                  <input class="cb-custom me-1" type="radio" id="wtid" name="mop" value="wt" {{ $pr->mop == 'wt'? 'checked':'' }} disabled>
                                  <label for="wtid">Bank/Wire Transfer</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="txvid" name="mop" value="tvx" {{ $pr->mop == 'txv'? 'checked':'' }} disabled>
                                  <label for="txvid">Telex Voucher</label>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                        <td class="col-8 ps-2">
                          <span>{{ $pr->purpose }}</span>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Required Payment Date:</td>
                        <td class="col-8 ps-2">
                          <span>{{ date('M d, Y', strtotime($pr->req_payment_date)) }}</span>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                        <td class="col-8 ps-2">
                          <span>{{ $pr->payee->entry }}</span>
                        </td>
                      </tr>
                      @switch($pr->type)
                        @case('ca')
                          <tr>
                            <td class="col-4 trlabel ps-2">Total Amount Requested:</td>
                            <td class="col-8 p-2">
                              <div class="row">
                                <div class="col-5 fw-bold">Budget Item</div>
                                <div class="col-5 fw-bold">Purpose</div>
                                <div class="col-2 fw-bold text-end">Amount</div>
                              </div>
                              <hr class="m-0 mt-0">
                              @if($pr->cashAdvance)
                              @foreach($pr->cashAdvance->liquidations as $lq)
                              <div class="row">
                                <div class="col-5">{{ $lq->budget_item }}</div>
                                <div class="col-5">SD{{ $lq->purpose }}</div>
                                <div class="col-2 text-end">{{ monefy($lq->budget_amt) }}</div>
                              </div>
                              @endforeach
                              @endif
                              <hr class="m-0 mt-0">
                              <div class="row">
                                {{-- <div class="col-6"></div> --}}
                                <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                                <div class="col-3 text-end" style="border-bottom-style: double;">
                                  @if($pr->cashAdvance)
                                    {{ monefy($pr->cashAdvance->budget_amt) }}
                                  @endif
                                </div>
                              </div>
                            </td>
                          </tr>
                          @break
                        @case('pca')
                          <tr>
                            <td class="col-4 trlabel ps-2">Total Amount Requested:</td>
                            <td class="col-8 p-2">
                              <div class="row">
                                <div class="col-5 fw-bold">Budget Item</div>
                                <div class="col-5 fw-bold">Purpose</div>
                                <div class="col-2 fw-bold text-end">Amount</div>
                              </div>
                              <hr class="m-0 mt-0">
                              @if($pr->projectCashAdvance)
                              @foreach($pr->projectCashAdvance->liquidations as $lq)
                              <div class="row">
                                <div class="col-5">{{ $lq->budget_item }}</div>
                                <div class="col-5">SD{{ $lq->purpose }}</div>
                                <div class="col-2 text-end">{{ monefy($lq->budget_amt) }}</div>
                              </div>
                              @endforeach
                              @endif
                              <hr class="m-0 mt-0">
                              <div class="row">
                                {{-- <div class="col-6"></div> --}}
                                <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                                @if($pr->projectCashAdvance)
                                <div class="col-3 text-end" style="border-bottom-style: double;">
                                  {{ monefy($pr->projectCashAdvance->budget_amt) }}
                                </div>
                                @endif
                              </div>
                            </td>
                          </tr>
                          @break
                        @default
                          <tr>
                            <td class="col-4 trlabel ps-2">Expense Description and Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                            <td class="col-8 m-0 pb-0 pt-0">
                              <div class="row">
                                <div class="col-6 fw-bold">Expense Item</div>
                                <div class="col-3 fw-bold">SD ID</div>
                                <div class="col-3 fw-bold text-end">Amount</div>
                              </div>
                              <hr class="m-0 mt-0">
                              @foreach($pr->paymentRequestItems as $pri)
                              <div class="row">
                                <div class="col-6">{{ $pri->name }}</div>
                                <div class="col-3">SD{{ $pri->code }}</div>
                                <div class="col-3 text-end">{{ monefy($pri->amt) }}</div>
                              </div>
                              @endforeach
                              <hr class="m-0 mt-0">
                              <div class="row">
                                {{-- <div class="col-6"></div> --}}
                                <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                                <div class="col-3 text-end" style="border-bottom-style: double;">
                                  {{ monefy($pr->total_amt) }}

                                </div>
                              </div>
                            </td>
                          </tr>
                          @break
                      @endswitch
                      <tr>
                        <td class="col-4 trlabel ps-2">With BIR Form 2307?</td>
                        <td class="col-2 trstrong p-1" id="atc_conf">
                          <div class="row">
                            <div class="col-4 mx-0 m-1">
                              @if($pr->tax_code_id)
                                <input type="radio" class="cb-custom me-1" id="birform_yes" name="with_form" value="1" checked disabled><label for="yes" class="me-1">Yes</label>
                                <input type="radio" class="cb-custom me-1" id="birform_no" name="with_form" value="0" disabled><label for="no" class="me-4">No</label>
                              @else
                                <input type="radio" class="cb-custom me-1" id="birform_yes" name="with_form" value="1" disabled><label for="yes" class="me-1">Yes</label>
                                <input type="radio" class="cb-custom me-1" id="birform_no" name="with_form" value="0" checked disabled><label for="no" class="me-4">No</label>
                              @endif
                            </div>
                            <div class="col-8 p-0">
                              @if($pr->tax_code_id)
                                <label class="form-label col-form-label">ATC: <strong>{{ $pr->taxCode->code }}</strong><br>Tax Rate: <strong>{{ $pr->taxCode->rate }}</strong> </label>
                              @else
                              @endif
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Special Instructions:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-1">
                          {{ $pr->instructions }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                        <td class="col-8 p-1">
                          {{ $pr->project->name }} /{{ $org->name }}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>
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
                Cash Advance Validation will appear here on full approval.
                <br>
                Current Related Cash Advance Entry: <b>{{ $pr->cashAdvance->code }}</b> < {{ $pr->cashAdvance->calf_status }} >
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
                          Liquidation Date: <br>{{ date('Y-m-d h:i A', strtotime($pr->cashAdvance->validated_date)) }}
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
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <table class="table table-borderless">
                  <tr>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label">Prepared By:</label>
                            <strong>{{ $pr->creator->full_name }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label">Approved By: </label>
                            @if($pr->approved_date)
                            <strong>{{ $pr->approved_by }}</strong>
                            @endif
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </div>
              <div class="col-1"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 no-print">

        @if($pr->currentStatus()->name == 'Draft')
          @include('_particles.cta-draft', [
            'edit_url' => route('portal.payment-requests.edit', $cipher),
            'submit_url' => route('portal.payment-requests.submit', $cipher),
            //'submit_url' => null,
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

        @if($pr->currentStatus()->name == 'Approved/Uploaded PDF')
          @if($pr->creator_id == auser()->id)
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="d-grid gap-2">
                  @if($pr->paymentRequest && $ca->paymentRequest->status == 'approved')
                  <a href="{{ route('portal.cash-advances.liquidize', $cipher) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-layout-grid-add icon"></i> <span>{{ $pr->currentStatus()->name == 'liquidated'? 'Edit':'Attach' }} Liquidation</span>
                  </a>
                  @else
                  @endif
                </div>
              </div>
            </div>
          @endif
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
                class="btn btn-primary">Upload</a>
              </div>
            </div>
          </div>
        </div>

        @if($pr->currentStatus()->name != 'Draft')
          @include('_particles.print-doc')
        @endif

        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Payment Request'])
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
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/knockout-validation/2.0.4/knockout.validation.js"></script>
@endsection

@section('page-scripts')
@include('_partials.format-currency-js')
<script type="text/javascript">
  if($(".expitem-repeater").length) {
    $(".expitem-repeater").repeater();
  }
</script>
<script type="text/javascript">
  $('#wtfile').change(function() {
    $('#wtform')[0].submit();
  });
</script>
<script>
  function updateTotals($repeater, vatTypes, expenseSelector, taxSelector) {
    let totals = {};
    for (let i = 0; i < vatTypes.length; i++) {
      const vatType = vatTypes[i];
      totals[vatType] = {
        expenseTotal: 0,
        taxTotal: 0
      };
    }

    // Loop through all fields and calculate totals
    $repeater.find('.repeater-field').each(function() {
      const $this = $(this);
      const vatType = $this.find('.vatselect').val();
      const expenseAmt = parseFloat($this.find(expenseSelector).val()) || 0;
      const taxAmt = parseFloat($this.find(taxSelector).val()) || 0;

      // Check if the current row matches a selected VAT type
      if (vatTypes.includes(vatType)) {
        totals[vatType].expenseTotal += expenseAmt;
        totals[vatType].taxTotal += taxAmt;
      }
    });

    // Update target fields with new totals
    let purchaseTotals = 0;
    let inputTaxTotals = 0;
    @if($pr->tax_code_id)
      let ewtPercent = {{ floatval(str_replace("%", "", $pr->taxCode->rate)) / 100 }};
      let ewt_amt = 0;
      let lewt_amt = 0;
    @endif
    for (let i = 0; i < vatTypes.length; i++) {
      const vatType = vatTypes[i];
      $(`#${vatType}`).val(totals[vatType].expenseTotal.toFixed(2));
      $(`#${vatType}_span`).text(formatCurrency(totals[vatType].expenseTotal));
      $(`#${vatType}_it`).val(totals[vatType].taxTotal.toFixed(2));
      $(`#${vatType}_it_span`).text(formatCurrency(totals[vatType].taxTotal));
      purchaseTotals += totals[vatType].expenseTotal;
      inputTaxTotals += totals[vatType].taxTotal;
      grandTotal = purchaseTotals + inputTaxTotals;
      $(`#total_purchases`).val(purchaseTotals.toFixed(2));
      $(`#total_purchases_span`).text(formatCurrency(purchaseTotals));
      $(`#total_taxes`).val(inputTaxTotals.toFixed(2));
      $(`#total_taxes_span`).text(formatCurrency(inputTaxTotals));
      $(`#grand_total`).val(grandTotal.toFixed(2));
      $(`#grand_total_span`).text(formatCurrency(grandTotal));
      @if($pr->tax_code_id)
        ewt_amt = purchaseTotals * ewtPercent;
        lewt_amt = grandTotal - ewt_amt;
        $(`#ewt`).val(ewt_amt.toFixed(2));
        $(`#ewt_span`).text(formatCurrency(ewt_amt));
        $(`#lewt`).val(lewt_amt.toFixed(2));
        $(`#lewt_span`).text(formatCurrency(lewt_amt));
      @endif
    }
  }

  $(document).on('change', '.vatselect', function() {
    const $repeater = $(this).closest('.expitem-repeater');
    const vatTypes = ['cgne', 'cge', 'dpg', 'ig', 'srn', 'oth'];
    updateTotals($repeater, vatTypes, '.expense_amt', '.input_tax');
  });
</script>

<script type="text/javascript">
  $(".prselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
  $(".cvselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
{{-- @include('_particles.print-doc-js', ['entity' => 'PRF']) --}}

<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
@endsection
