@extends('_layouts.portal')

@section('title', 'Edit Payment Request')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style type="text/css">
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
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
</style>
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form id="prf-form" action="{{ route('portal.payment-requests.update',$pr->code) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <div class="card card-lg">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="client_logo" src="{{ getPrimeFile($org->logo) }}">
              </div>
            </div>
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
                  {{-- <strong class="trlabel">PRF No. <u>{{ $prf_no }}</u></strong> --}}
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 p-1">
                          <input type="text" class="form-control @error('requestor') is-invalid @enderror" name="requestor" value="{{$pr->requestor ?? old('requestor') }}" size="40" placeholder="Enter requestor name.." required>
                          @error('project')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('request_date') is-invalid @enderror" name="request_date" size="40" required value="{{ $pr->dateFormat($pr->request_date) }}">
                          @error('request_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Type of Request:<br><i>(Check the box)</i></td>
                        <td class="col-8 trstrong p-1" id="rtype_conf">
                          <input class="cb-custom me-1" type="radio" id="caid" name="request_type" value="{{ $pr->type }}" checked>
                          <label for="caid">{{ prTypeStr($pr->type) }}</label>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Mode of Payment:<br><i>(Select One)</i></td>
                        <td class="col-8 trstrong p-1">
                          <table>
                            <tbody>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="cpid" name="mop" value="chv" {{ $pr->mop == 'chv' ? 'checked':'' }} required>
                                  <label for="cpid">Check Payment</label>
                                </td>
                                <td class="ps-3">
                                  <input class="cb-custom me-1" type="radio" id="cvid" name="mop" value="cav" {{ $pr->mop == 'cav' ? 'checked':'' }} required>
                                  <label for="cvid">Cash Voucher</label>
                                </td>
                              </tr>
                              <tr>
                                <td class="ps-0">
                                  <input class="cb-custom me-1" type="radio" id="pcvid" name="mop" value="pcv" {{ $pr->mop == 'pcv' ? 'checked':'' }} required>
                                  <label for="pcvid">Petty Cash Voucher</label>
                                </td>
                                <td class="ps-3">
                                  <input class="cb-custom me-1" type="radio" id="wtid" name="mop" value="wt" {{ $pr->mop == 'wt' ? 'checked':'' }} required>
                                  <label for="wtid">Wire Transfer</label>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                        <td class="col-8 p-1">
                          <input type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{$pr->purpose ?? old('purpose') }}" size="40" placeholder="Enter purpose.." required>
                          @error('purpose')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Date Needed:</td>
                        <td class="col-8 p-1">
                          <input type="date" class="form-control @error('req_payment_date') is-invalid @enderror" name="req_payment_date" size="40" required value="{{ $pr->dateFormat($pr->req_payment_date) }}">
                          @error('req_payment_date')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm">(Who will receive the payment? i.e., Name on Check)</i></td>
                        <td class="col-8 p2">
                          <input id="payee" type="text" class="form-control @error('payee') is-invalid @enderror" name="payee" value="{{ $pr->payee ?? old('payee') }}" size="40" placeholder="Enter payee name.." required>
                          @error('payee')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </td>
                      </tr>
                      {{-- <tr>
                        <td class="col-4 trlabel ps-2">Total Amount Requested:</td>
                        <td class="col-8 p-1">
                          <div class="input-icon">
                            <span class="input-icon-addon" style="width:10px">
                              ₱
                            </span>
                            <input type="number" id="total_amt" name="total_amt" class="form-control" placeholder="Total Amount" value="0.00" step="0.1" required>
                          </div>
                        </td>
                      </tr> --}}
                      <tr style="display: none;" id="expense-portion">
                        <td class="col-4 trlabel ps-2">Expense Description and Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                        <td class="col-8 pritem-repeater m-0 pb-0 pt-1">
                          <div data-repeater-list="pr_item_group">
                            <div class="row">
                              <div class="col-12 mb-1">
                                <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Expense Item</button>
                              </div>
                            </div>
                            @foreach($pr->paymentRequestItems as $item)
                              <div class="row mb-1" data-repeater-item>
                                <div class="col-md-11 col-11">
                                  <div class="input-group">
                                    <input size="4" type="text" value="{{$item->name}}" aria-label="Expense Item" name="expense_item" class="form-control @error('expense_item') is-invalid @enderror" placeholder="Expense Item">
                                    @error('expense_item')
                                      <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                      </span>
                                    @enderror
                                    <div class="input-icon">
                                      <span class="input-icon-addon" style="width:10px">
                                        ₱
                                      </span>
                                      <input type="number" name="expense_item_amt" class="form-control expense_item_amt @error('expense_item_amt') is-invalid @enderror" placeholder="Amount" value="{{$item->amt}}" step="0.1">
                                      @error('expense_item_amt')
                                        <span class="invalid-feedback" role="alert">
                                          <strong>{{ $message }}</strong>
                                        </span>
                                      @enderror
                                    </div>
                                    @if($item->attachment != null)
                                      @php
                                        $arrFile = explode('/', $item->attachment);
                                      @endphp
                                      <small class="text-muted">Existing File: {{ $arrFile[5] }} <br><b>Upload below to replace file.</b></small>
                                    @endif
                                    <input size="1" type="file" value="{{ route('portal.payment-requests.retrieve',$item->uuid) }}" name="expense_item_file" aria-label="Attachment" class="form-control mt-1 @error('expense_item_file') is-invalid @enderror" placeholder="Attachment" required>
                                    @error('expense_item_file')
                                      <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                      </span>
                                    @enderror
                                  </div>
                                </div>
                                <div class="col-md-1 col-1">
                                  <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#pr-item-delete-modal" data-repeater-delete>
                                    <i class="ti ti-trash icon"></i>
                                  </button>
                                </div>
                              </div>
                            @endforeach
                          </div>
                          <div>
                            <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="0.00">
                              <strong>Total:</strong>
                              <strong id="total_amt_breakdown">0.00</strong>
                              <strong id="breakdown_cta"></strong>
                            </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Special Instructions:<br><i class="trnorm">(add bank details, etc.)</i></td>
                        <td class="col-8 p-1">
                          <textarea class="form-control" data-bs-toggle="autosize" name="spec_ins" placeholder="Write special instructions here..…" style="overflow: hidden; overflow-wrap: break-word; resize: none; height: 56px;">{{$pr->instructions}}</textarea>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                        <td class="col-8 p-1">
                          <div class="row">
                            <div class="col-auto">
                              <input type="text" class="form-control @error('project') is-invalid @enderror" name="project" value="{{$pr->project ?? old('project') }}" size="40" placeholder="Enter project name.." required>
                              @error('project')
                                <span class="invalid-feedback" role="alert">
                                  <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col" style="vertical-align: sub;">
                              <strong> /{{ $client->name }}</strong>
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr style="display: none;" id="calf-portion">
                        <td class="col-4 trlabel ps-2">Related CALF Entry:</td>
                        <td class="col-8 p-1">
                          <select name="cash_advance_id" id="calf-select" class="calfselect">
                            <option value="" disabled selected>--Select--</option>
                            {{-- ->where('creator_id', auser()->id) --}}
                            @foreach($client->cashAdvances->where('status','approved') as $ca)
                              <option value="{{ $ca->id }}" {{ empty($pr->cashAdvance->code) ? '' : ($ca->code == $pr->cashAdvance->code ? 'selected' : '') }}>{{ $ca->cash_advance_entry }}</option>
                            @endforeach
                          </select>
                        </td>
                      </tr>
                      <input type="hidden" name="status" value="draft" id="prf_status">
                      <input type="hidden" value="1" id="ca_selected">>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>
          </div>
        </div>
        </form>
      </div>
      
      <div class="col-lg-3">
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="mb-2">
                <label class="form-label">Certified Correct By</label>
                <input type="text" class="form-control" name="approved_by" value="{{ $pr->approved_by }}" placeholder="Certified correct by..">
              </div>
              <div class="d-grid gap-2">
                <button id="prf-submit" class="btn btn-outline-yellow mb-1"><i class="ti ti-send icon"></i> Submit For Review</button>
              </div>
              <div class="d-grid gap-2">
                <hr class="m-0">
                <button id="prf-draft" class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="top">Save As Draft</span></button>
                <button id="prf-reset" class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $(".calfselect").select2({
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
  $("#rtype_conf input:radio").click(() => {
    if(document.getElementById('caid').checked) {
      $('#calf-portion').show();
      // $('#calf-portion').prop('disabled', false);
      $("#calf-portion").find("input, button, submit, textarea, select").removeAttr("disabled");
      $('#expense-portion').hide();
      $("#expense-portion").find("input, button, submit, textarea, select").attr("disabled", "disabled");
      $('#expense-portion').prop('disabled', true);
    } else {
      $('#calf-portion').hide();
      // $('#calf-portion').prop('disabled', true);
      $("#calf-portion").find("input, button, submit, textarea, select").attr("disabled", "disabled");
      $('#expense-portion').show();
      // $('#expense-portion').prop('disabled', false);
      $("#expense-portion").find("input, button, submit, textarea, select").removeAttr("disabled");
    }
  });
  $("#rtype_conf input[value='{{$pr->type}}']").prop("checked", true).trigger("click")
</script>
  <script type="text/javascript">
    if ($(".pritem-repeater").length) {
      $(".pritem-repeater").repeater({
        isFirstItemUndeletable: false,
        show: function () {
          $(this).slideDown();
        },
        hide: function(deleteElement) {      
        Swal.fire({
            title: "Are you sure to delete this item?",
            text: "You will not able to revert this",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, revert it!",
            reverseButtons: true,
            }).then(function(result) {
            if (result.value) {
              deleteElement();
              $( ".expense_item_amt" ).trigger( "change" );
              // $(this).slideUp(deleteElement);
            } else if (result.dismiss === "cancel") {
            }
        });                                                  
        }
      });
    }
  </script>
  <script type="text/javascript">
    var totalText = $('#total_amt_breakdown');
    var totalinp = $('#total_amt_breakdown_inp');
    var repeater = $(".pritem-repeater");
    //Iterate through each repeater Textbox and add change event handler
    repeater.on("change", ".expense_item_amt", function () {
      var total = 0;
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PHP',
      });
      repeater.find(".expense_item_amt").each(function () {
          if (!isNaN(this.value) && this.value.length != 0) {
            total += parseFloat(this.value);
          }
       });
      totalinp.val(parseFloat(total));
      totalText.text(formatter.format(total));
      // compareMsg()
    });
  </script>
  <script type="text/javascript" defer>
    $('#prf-reset').click(function(event) {
      event.preventDefault();
      Swal.fire({
        title: "Are you sure to reset form?",
        text: "You will lose unsaved changes..",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, reset!",
        cancelButtonText: "No, cancel!",
        reverseButtons: true,
        }).then(function(result) {
        if (result.value) {
          toastr.success('Form Reset!', 'Success!', { "progressBar": true });
          $("#prf-form")[0].reset();
        } else if (result.dismiss === "cancel") {
        }
      });
    });
    $('#prf-draft').click(function() {
      caFlag = $('#ca_selected').val();
      if(caFlag){
        $('#prf_status').val('draft');
        $("#prf-form")[0].submit();
      } else {
        var total_amt = parseFloat($('#total_amt_breakdown_inp').val());
        if(total_amt > 0){
          $('#prf_status').val('draft');
          $("#prf-form")[0].submit();
        } else {
          toastr.error('Total expense amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
        }
      }
    });
    $('#prf-submit').click(function() {
      caFlag = $('#ca_selected').val();
      if(caFlag){
        Swal.fire({
          title: "Are you sure to submit form?",
          text: "Selected approver shall be notified..",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            $('#prf_status').val('submitted');
            $("#prf-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
        var total_amt = parseFloat($('#total_amt_breakdown_inp').val());
          if(total_amt > 0){
            Swal.fire({
              title: "Are you sure to submit form?",
              text: "Selected approver shall be notified..",
              icon: "question",
              showCancelButton: true,
              confirmButtonText: "Yes, submit!",
              cancelButtonText: "No, cancel!",
              reverseButtons: true,
              }).then(function(result) {
              if (result.value) {
                $('#prf_status').val('submitted');
                $("#prf-form")[0].submit();
              } else if (result.dismiss === "cancel") {
              }
            });
          } else {
            toastr.error('Total expense amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
          }
      }
    });
  </script>
<script type="text/javascript">
  function compareMsg(){
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    var totalBrkdwnAmt = $('#total_amt_breakdown_inp').val();
    var totalAmt = $('#total_amt').val();
    var totalmsg = $('#breakdown_cta');

    if(totalBrkdwnAmt == totalAmt){
      totalmsg.html('Amount requested and breakdown <strong>matched</strong>.');
    } else {
      if(totalBrkdwnAmt > totalAmt){
        var xdiff1 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-danger">Cash to reimburse: ' + formatter.format(Math.abs(xdiff1)) + '</span>.');
      } else {
        var xdiff2 = parseFloat(totalBrkdwnAmt) - parseFloat(totalAmt);
        totalmsg.html('<span class="text-success">Cash to return: ' + formatter.format(Math.abs(xdiff2)) + '</span>.');
      }
    }
  }
</script>
@endsection