@extends('_layouts.portal')

@section('title', 'Payment Request Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/prime-invoice.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/forms/uploader.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
<style type="text/css">
  /*input{}*/
  input {
    height:40px;
    /*padding: 0;*/
    margin-bottom: 2px;
    /*outline: 0;*/
    border-width: 1px;
    border-color: gray;
  }
  input:focus {
    border-color: #1ea1f1;
    border-width: 1px;
  }
  /*input {height:30px;border:0;outline:0;}
  input:focus {outline:none!important;}*/
  textarea {
    width: 314px;
    height: 100px;
  }
  .trlabel {
    text-align: left;
    font-weight: 800;
    font-size: 16px;
  }
  .trstrong {
    text-align: left;
    font-weight: 500;
    font-size: 15px;
  }
  .trline {
    text-align: left;
    font-weight: 500;
    font-size: 16px;
  }
  .trnorm {
    line-height: -10px;
    font-weight: 400;
  }
  .trhead {
    text-align: center;
    font-weight: 600;
    font-size: 16px;
  }
  .cb-custom{
    width: 18px !important;
    height: 18px !important;
    background-size: 18px !important;
    border-width: 4px !important;
    border-radius: 0px !important;
  }
  #client_logo {
    max-width: 95% !important;
    max-height: 50px;
    float: right;
  }
  .doc-logo {
    float: right;
  }
  @media print {
    .print-logo: {
      margin-right: 2rem !important;
    }
    .pagebreak {
      page-break-before: always;
    } /* page-break-after works, as well */
  }
</style>
@endsection

@section('content')

  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-9 col-md-12">
        <div class="card border-0 mb-3" id="form-printable">
          <div class="card-body py-4">
            <div class="row mb-0">
              <div class="col-12">
                <div class="doc-logo mb-2 me-4">
                  <img class="print-logo" id="client_logo" src="{{ asset('doi/assets/branding/prime-logo.png') }}">
                </div>
              </div>
              <div class="col-12 text-center">
                <h1 style="font-weight:800">PAYMENT REQUEST FORM</h1>
              </div>
              <div class="offset-8 col-4 text-right mb-0">
                <strong class="trlabel">PRF No. <u>230117000001</u></strong>
              </div>
            </div>
            <div class="table-responsive px-4 mx-3">       
              <table class="table table-bordered table-vcenter" style="border-color:black;">
                <tbody>
                  {{-- @if($pr->type == 'ca')
                  <tr>
                    <td class="col-4 trlabel ps-2">Related CALF Entry:</td>
                    <td class="col-8 ps-2">
                      <input type="hidden" name="cash_advance_id" value="{{ $pr->cashAdvance->id }}">
                      <a href="{{ route('portal.cash-advances.show', $pr->cashAdvance->code) }}" target="_blank"><i class="ti ti-external-link me-1"></i>{{ $pr->cashAdvance->code }}</a>
                    </td>
                  </tr>
                  @endif --}}
                  <tr>
                    <td class="col-4 trlabel ps-2">Requested By:</td>
                    <td class="col-8 ps-2">
                      <span>Fritsch</span>
                    </td>
                  </tr>
                  <tr>
                    <td class="col-4 trlabel ps-2">Request Date:</td>
                    <td class="col-8 p-1">
                      <span>Jul 03, 2023</span>
                    </td>
                  </tr>
                  <tr>
                    <td class="col-4 trlabel ps-2">Type of Request:<br><i>(Check the box)</i></td>
                    <td class="col-8 trstrong p-1" id="rtype_conf">
                      <table>
                        <tbody>
                          <tr>
                            <td class="ps-0">
                              <input class="cb-custom me-1" type="radio" id="caid" name="request_type" value="ca" disabled>
                              <label for="caid">Cash Advance (For Liquidation)</label>
                            </td>
                            <td class="ps-1">
                              <input class="cb-custom me-1" type="radio" id="invp" name="request_type" value="ip" checked disabled>
                              <label for="invp">Invoice Payment</label>
                            </td>
                          </tr>
                          <tr>
                            <td class="ps-0">
                              <input class="cb-custom me-1" type="radio" id="pcaid" name="request_type" value="pca" disabled>
                              <label for="pcaid">Project Cash Advance (For Liquidation)</label>
                            </td>
                            <td class="ps-1">
                              <input class="cb-custom me-1" type="radio" id="reid" name="request_type" value="re" disabled>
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
                              <input class="cb-custom me-1" type="radio" id="cpid" name="mop" value="chv" disabled>
                              <label for="cpid">Check Payment</label>
                            </td>
                            <td class="ps-3">
                              <input class="cb-custom me-1" type="radio" id="cvid" name="mop" value="cav" checked disabled>
                              <label for="cpid">Cash Payment</label>
                            </td>
                          </tr>
                          <tr>
                            <td class="ps-0">
                              <input class="cb-custom me-1" type="radio" id="pcvid" name="mop" value="pcv" disabled>
                              <label for="cpid">Petty Cash Voucher</label>
                            </td>
                            <td class="ps-3">
                              <input class="cb-custom me-1" type="radio" id="wtid" name="mop" value="wt" disabled>
                              <label for="wtid">Bank/Wire Transfer</label>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </td>
                  </tr>
                  <tr>
                    <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                    <td class="col-8 ps-2">
                      <span>Qui quam ratione.</span>
                    </td>
                  </tr>
                  <tr>
                    <td class="col-4 trlabel ps-2">Required Payment Date:</td>
                    <td class="col-8 ps-2">
                      <span>Apr 19, 2022</span>
                    </td>
                  </tr>
                  <tr>
                    <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                    <td class="col-8 ps-2">
                      <span>332-721-4502</span>
                    </td>
                  </tr>
                  {{-- @switch($pr->type)
                    @case('ca') --}}
                      <tr>
                        <td class="col-4 trlabel ps-2">Total Amount Requested:</td>
                        <td class="col-8 p-2">
                          <div class="row">
                            <div class="col-5 fw-bold">Budget Item</div>
                            <div class="col-5 fw-bold">Purpose</div>
                            <div class="col-2 fw-bold text-end">Amount</div>
                          </div>
                          <hr class="m-0 mt-0">
                          {{-- @if($pr->cashAdvance)
                          @foreach($pr->cashAdvance->liquidations as $lq) --}}
                          <div class="row">
                            <div class="col-5">Qui ea quis fugit et ut.</div>
                            <div class="col-5">SDSD1001</div>
                            <div class="col-2 text-end">₱67.00</div>
                          </div>
                         {{--  @endforeach
                          @endif --}}
                          <hr class="m-0 mt-0">
                          <div class="row">
                            {{-- <div class="col-6"></div> --}}
                            <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                            <div class="col-3 text-end" style="border-bottom-style: double;">
                              ₱67.00
                            </div>
                          </div>
                        </td>
                      </tr>
                     {{--  @break --}}
                   {{--  @case('pca')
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
                            {{-- <div class="col-6"></div> --}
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
                            -- <div class="col-6"></div> --}
                            <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                            <div class="col-3 text-end" style="border-bottom-style: double;">
                              {{ monefy($pr->total_amt) }}

                            </div>
                          </div>
                        </td>
                      </tr>
                      @break
                  @endswitch --}}
                  <tr>
                    <td class="col-4 trlabel ps-2">With BIR Form 2307?</td>
                    <td class="col-2 trstrong p-1" id="atc_conf">
                      <div class="row">
                        <div class="col-4 mx-0 m-1">
                          {{-- @if($pr->tax_code_id) --}}
                            <input type="radio" class="cb-custom me-1" id="birform_yes" name="with_form" value="1" checked disabled><label for="yes" class="me-1">Yes</label>
                            <input type="radio" class="cb-custom me-1" id="birform_no" name="with_form" value="0" disabled><label for="no" class="me-4">No</label>
                          {{-- @else
                            <input type="radio" class="cb-custom me-1" id="birform_yes" name="with_form" value="1" disabled><label for="yes" class="me-1">Yes</label>
                            <input type="radio" class="cb-custom me-1" id="birform_no" name="with_form" value="0" checked disabled><label for="no" class="me-4">No</label>
                          @endif --}}
                        </div>
                        <div class="col-8 p-0">
                          {{-- @if($pr->tax_code_id) --}}
                            {{-- <label class="form-label col-form-label">ATC: <strong>{{ $pr->taxCode->code }}</strong><br>Tax Rate: <strong>{{ $pr->taxCode->rate }}</strong> </label> --}}
                          {{-- @else
                          @endif --}}
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td class="col-4 trlabel ps-2">Special Instructions:<br><i class="trnorm">(add bank details, etc.)</i></td>
                    <td class="col-8 p-1">
                     Ratione corrupti quo dolores et quidem qui suscipit delectus quis.
                    </td>
                  </tr>
                  <tr>
                    <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                    <td class="col-8 p-1">
                      Rosenbaum /DeepOffice Inc.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div id="doc-attachments" class="pagebreak p-3 m-3">
              <div class="row">
                <h1 class="text-center" style="font-weight:800">PRF ATTACHMENTS</h1>
              </div>
            </div>
            <div id="signatories" class="row my-3">
              <div class="offset-1 col-10 offset-1">
                <div class="row">
                  <div class="col">
                    <label class="form-label">Prepared By:</label>
                    <strong>Full Name</strong>
                  </div>
                  <div class="col">
                    <label class="form-label">Certified Correct By: </label>
                    Full Name
                  </div>
                  <div class="col ps-5">
                    <label class="form-label">Approved By: </label>
                    <strong>Full Name</strong>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-lg-3  col-md-12 no-print">
        
       {{--  @if($pr->status != 'draft') --}}
          {{-- @include('_particles.print-doc') --}}
       {{--  @endif --}}

        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <div class="mt-1">
                  <div class="form-label">Print Options</div>
                  {{-- <label class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="print-wlq" checked>
                    <span class="form-check-label">Print With Liquidation</span>
                  </label> --}}
                </div>
                <button id="printdoc" onclick="docprint();" class="btn btn-primary"><i class="ti ti-printer icon"></i> <span>Print Document</span></button>
              </div>
            </div>
          </div>
        </div>

        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            {{-- @include('portal.outflows._partials.pr-activity', ['pr' => $pr]) --}}
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $('#wtfile').change(function() {
    $('#wtform')[0].submit();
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
  // Select2 Client with Logo
  $(".approverselect").select2({
    templateResult: formatResult,
    templateSelection: formatSelect,
    dropdownAutoWidth: true,
    width: '100%'
  });
  function formatSelect (avatar) {
    if (!avatar.id) {
      return avatar.text;
    }

    var clientlogo = avatar.element.dataset.logo;
    var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
    return $avatar;
  };
  function formatResult (avatar) {
    if (!avatar.id) {
      return avatar.text;
    }
    var clientlogo = avatar.element.dataset.logo;
    var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
    return $avatar;
  };
</script>
<script type="text/javascript">
  $('#btn-doc-print').click(function() {
    docprint();
  });
  function docprint(){
    $("#form-printable").print({
      addGlobalStyles : true,
      stylesheet : null,
      rejectWindow : true,
      noPrintSelector : ".no-print",
      iframe : true,
      append : null,
      prepend : null
    });
  }
</script>
@endsection