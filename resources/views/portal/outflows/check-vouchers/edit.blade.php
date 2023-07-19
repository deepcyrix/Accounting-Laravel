@extends('_layouts.portal')

@section('title', 'Edit Check Voucher')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<style>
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
  table td {
    padding: 0 !important;
    margin: 0 !important;
  }
  table td textarea {
    height: 100%;
    width: 100%;
    border: none;
  }
  table td input {
    height: 100%;
    width: 100%;
    border: none;
  }
  .table-hover>tbody>tr:hover>*{
    --tblr-table-accent-bg: none;
  }
  
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row mb-3">
      <div class="col-9">
        <div class="card">
          <form class="project-repeater" id="cv-form" action="{{ route('portal.check-vouchers.update',vaultin($checkVoucher->code)) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCh')
            <div class="card-body">
              <div class="row d-flex justify-content-between">
                @include('_particles.org-info', ['organization' => $org])
                <div class="col-lg-6 col-sm-12 order-2 order-md-1">
                  <div class="form-group my-auto">
                    <div class="row mb-2">
                      <label class="form-label col-3 my-auto text-uppercase">Payee</label>
                      <div class="col">
                        <select class="form-control payeeselect" name="payee" id="payee-select">
                            <option selected disabled>Select Payee</option>
                            @foreach($payees as $payee)
                              <option id="{{ $payee->code }}" value="{{ $payee->id }}"
                                {{ $checkVoucher->payee_id == $payee->id ? 'selected':''}}>
                                {{ $payee->entry }}
                              </option>
                            @endforeach
                          </select>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 col-sm-12 order-1 order-md-2">
                  <h2 class="text-center text-uppercase">Check Voucher</h2>
                  <div class="form-group row">
                    <label class="form-label col-3">CHV No.</label>
                    <div class="col">
                      <strong><u>{{ $checkVoucher->code }}</u></strong>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="form-label col col-3">Date: </label>
                    <div class="col">
                      <input type="date" name="request_date" class="form-control form-control-sm" 
                      id="datepicker-2" value="{{ $checkVoucher->request_date ?? date('Y-m-d') }}"/>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row cvitem-repeater">
                <table data-repeater-list="cv_item_group" class="table table-bordered table-hover">
                  <div class="text-end mb-1">
                    <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Item</button>
                  </div>
                  <thead>
                    <tr>
                      <th class="col-md-8">Particulars(Describe nature of transaction):</th>
                      <th class="col-md-4">Amount:</th>
                      <th class="col"></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($checkVoucher->checkItems as $item)
                    <tr data-repeater-item>
                      <input type="hidden" aria-label="Particular Item" name="particular_id" value="{{ $item->id }}">
                      <td>
                        <input type="text" aria-label="Particular Item" name="particular_item"
                        class="form-control @error('particular_item') is-invalid @enderror"
                        placeholder="Item" value="{{ $item->name }}">
                        @error('particular_item')
                          <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                          </span>
                        @enderror
                      </td>
                      <td>
                        <div class="input-icon">
                          <span class="input-icon-addon" style="width:10px">
                            &#x20B1;
                          </span>
                          <input type="number" name="particular_amt" class="form-control particular_amt
                          @error('particular_amt') is-invalid @enderror" placeholder="Amount"
                          value="{{ $item->amt }}" step="0.1">
                          @error('particular_amt')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                        </div>
                      </td>
                      <td>
                        <a class="text-danger cv-item-delete" href="javascript:void(0);" data-repeater-delete style="text-decoration : none; vertical-align: middle;">
                          <i class="ti ti-trash icon"></i>
                        </a>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                  <tfoot>
                    <tr>
                      <td class="text-end fw-bold">
                        TOTAL:
                      </td>
                      <td>
                        <input type="hidden" name="total_amt" id="total_amt" value="{{ $checkVoucher->total_amt }}">
                        <span id="total_amt_breakdown">&#x20B1;<strong class="text-success"> {{ $checkVoucher->total_amt }} </strong></span>
                        <input type="hidden" name="status" value="draft" id="cv_status">
                        @if($pr)
                          <input type="hidden" name="prid" value="{{ $prid }}">
                        @endif
                      </td>
                      <th class="col"></th>
                    </tr>
                  </tfoot>
                </table>
              </div>
              {{-- <div class="form-label mb-2">Distribution of Account:</div> --}}
              <div class="row">
                <div class="col-lg-6 col-sm-12">
                </div>
                <div class="col-lg-6 col-sm-12">
                  {{-- <div class="form-group mb-1 row">
                    <label class="form-label col-3">PESOS</label>
                    <div class="col">
                      <textarea class="form-control" data-bs-toggle="autosize"></textarea>
                    </div>
                  </div> --}}
                  <div class="form-group row">
                    <label class="form-label col-3">Bank</label>
                    <div class="col-lg-9 col-sm-12 mb-1" >
                      <select id="bank-select" class="bankselect" name="bank_id" required>
                        <option value="" disabled selected>--Select--</option>
                        @foreach($banks as $bank)
                          <option value="{{ $bank->id }}"
                            {{ $checkVoucher->bank_id == $bank->id ? 'selected':''}}>
                            {{ $bank->name }}
                          </option>
                        @endforeach
                      </select>
                    </div>

                    <label class="form-label col-3">Check No.</label>
                    <div class="col-lg-9 col-sm-12 mb-1">
                      <input type="text" name="check_num" class="form-control" value="{{ $checkVoucher->check_num }}">
                    </div>
                    <label class="form-label col-3">Date</label>
                    <div class="col-lg-9 col-sm-12">
                      <input type="date" name="check_date" class="form-control mb-3" value="{{ $checkVoucher->check_date ?? date('Y-m-d') }}">
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Received Payment By:</label>
                    <input type="text" class="form-control" name="receiver" value="{{ $checkVoucher->receiver }}">
                  </div>
                </div>
              </div>
              {{-- <div class="row">
                <div class="col-lg-4 col-sm-12">
                  <div class="mb-3">
                    <label class="form-label">Prepared By:</label>
                    <input type="text" class="form-control">
                  </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                  <div class="mb-3">
                    <label class="form-label">Certified Correct By: </label>
                    <input type="text" class="form-control">
                  </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                  <div class="mb-3">
                    <label class="form-label">Approved By: </label>
                    <input type="text" class="form-control">
                  </div>
                </div>
              </div> --}}
            </div>
          </form>
        </div>
      </div>
      <div class="col-lg-3">
        @if($pr)
          @include('_particles.related-prf', [
            'side' => 'portal',
            'pr' => $pr
          ])
        @endif
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <button id="cv-submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> Save For Printing</button>
              </div>
              <div class="d-grid gap-2">
                <hr class="m-0">
                <button id="cv-draft" class="btn btn-outline-secondary"><i class="ti ti-vocabulary icon"></i> <span data-bs-toggle="tooltip" title="Save form as rough draft.." data-bs-placement="top">Save As Draft</span></button>
                <button id="cv-reset" class="btn btn-outline-pink"><i class="ti ti-refresh icon"></i> <span>Reset Form</span></button>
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
    if ($(".cvitem-repeater").length) {
      $(".cvitem-repeater").repeater({
        isFirstItemUndeletable: true,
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
              $( ".particular_amt" ).trigger( "change" );
            } else if (result.dismiss === "cancel") {
            }
        });                                                  
        }
      });
    }
  </script>
  <script type="text/javascript">
    $(".bankselect").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
    $(".payeeselect").select2({
      dropdownAutoWidth: true,
      width: '100%',
      tags: true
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
    var totalAmt = $('#total_amt');
    var totalText = $('#total_amt_breakdown');

    var repeater = $(".cvitem-repeater");
    repeater.on("change", ".particular_amt", function () {
      var total = 0;
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PHP',
      });
      repeater.find(".particular_amt").each(function () {
          if (!isNaN(this.value) && this.value.length != 0) {
            total += parseFloat(this.value);
          }
       });
      totalAmt.val(total);
      totalText.html('<strong class="text-success">' + formatter.format(total) + '</strong>');
      // compareMsg();
    });
  </script>
  
  <script type="text/javascript" defer>
    $('#cv-reset').click(function(event) {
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
          $("#cv-form")[0].reset();
        } else if (result.dismiss === "cancel") {
        }
      });
    });

    $('#cv-draft').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        $('#cv_status').val('draft');
          $("#cv-form")[0].submit();
      } else {
        toastr.error('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    });

    $('#cv-submit').click(function() {
      var total_amt = parseFloat($('#total_amt').val());
      if(total_amt > 0){
        Swal.fire({
          title: "Are you sure to submit form?",
          text: "Confirm to proceed..",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, submit!",
          cancelButtonText: "No, cancel!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            $('#cv_status').val('submitted');
            $("#cv-form")[0].submit();
          } else if (result.dismiss === "cancel") {
          }
        });
      } else {
        toastr.error('Total amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
      }
    });
  </script>
@endsection